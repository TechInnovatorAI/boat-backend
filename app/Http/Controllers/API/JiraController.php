<?php

namespace App\Http\Controllers\API;

use Illuminate\Routing\Controller;
use App\Models\AppConfiguration;
use App\Helpers\JSMHelper;
use Illuminate\Support\Facades\Storage;
use App\Jobs\UploadAttachmentsJiraIssue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JiraController extends Controller
{

    public function __construct(Request $request)
    {
//        $method = \Route::current()->getActionMethod($request);
//        if ($method == 'createIssueUnauthorised')
//            return true;
//        $this->middleware(function ($request, $next) {
//            $currentUser = auth('api')->user();

//            if ($currentUser && $currentUser->user_status === 0) {
//                $apiMessage = 'User is deleted';
//
//                $payload = [
//                    'status' => false,
//                    'message' => $apiMessage,
//                    'data' => [],
//                    'type' => 'userDeleted'
//                ];

//                return response()->json($payload, 403);
//            }

//            if (!auth('api')->check()) {
//                $apiMessage = 'User is not logged in';
//
//                $payload = [
//                    'status' => false,
//                    'message' => $apiMessage,
//                    'data' => [],
//                    'type' => 'invalidCredential'
//                ];

//                return response()->json($payload, 401);
//            }

//            $appStatus = AppConfiguration::where('key', 'app_status')->get()->first();

//            if (!$appStatus['value']) {
//                $apiMessage = 'App in maintenance mode';

//                $payload = [
//                    'status' => false,
//                    'message' => $apiMessage,
//                    'data' => [],
//                    'type' => 'maintenanceMode'
//                ];

//                return response()->json($payload, 503);
//            }

//            return $next($request);
//        });
    }

    public function getIssue($key)
    {
        try {
            $jsm = new JSMHelper(
                env("JSM_URL"),
                env("JSM_TOKEN"),
            );
            $data = $jsm->getIssue($key);
            if (isset($data['id'])) {
                $apiMessage = trans('Get isssue.');
                return $jsm->api_response($data, true, $apiMessage, 200);
            }
            $apiMessage = trans('Something is wrong');
            return $jsm->api_response($data, true, $apiMessage, 500);
        } catch (\Throwable $e) {
            $apiMessage = trans('Internal error occurred. Please contact administrator.');
            return $jsm->api_response([], false, $apiMessage, 500);
        }
    }

    public function createIssue(Request $request)
    {
        try {

            $data = $request->all();
            $validator = Validator::make($data, [
                'summary' => 'required',
                'request_type' => 'required'
            ]);

            $jsm = new JSMHelper(
                env("JSM_URL"),
                env("JSM_TOKEN"),
            );
            if ($validator->fails()) {
                return $jsm->api_response([], false, $validator->errors(), 422, 'error');
            }


            $email = auth('api')->user()->email;

            $reporter = $jsm->getReporter($email);
            if (empty($reporter)) {
                $displayName = auth('api')->user()->first_name . " " . auth('api')->user()->last_name;
                if (empty(auth('api')->user()->first_name) || empty(auth('api')->user()->last_name)) {
                    $displayName = auth('api')->user()->display_name;
                    if (empty($displayName)) {
                        $displayName = auth('api')->user()->user_login;
                    }
                }
                $rep = array(
                    'displayName' => $displayName,
                    'email' => $email
                );
                $reporter = $jsm->createReporter($rep);
                $data['reporterId'] = $reporter['accountId'];
            } else {
                $data['reporterId'] = $reporter[0]['accountId'];
            }
            $attachments = array();
            if (isset($data['attachments'])) {
                $attachments = $data['attachments'];
                unset($data['attachments']);
            }
            $response = $jsm->createIssue($data);
            if (isset($response['id'])) {
                if (!Storage::disk('local')->has('jira_attachments')) {
                    Storage::makeDirectory('jira_attachments');
                }
                foreach ($attachments as $key => $attachment) {
                    $fname = pathinfo(str_replace(" ", "-", trim($attachment->getClientOriginalName())), PATHINFO_FILENAME) . "-" . time() . "." . $attachment->getClientOriginalExtension();
                    Storage::put("jira_attachments/$fname", $attachment->get());
                    $attachment = storage_path("app/jira_attachments/$fname");
                    $job = new UploadAttachmentsJiraIssue();
                    $job->issueKey = $response['key'];
                    $job->attachment = $attachment;
                    dispatch($job);
                }
                $apiMessage = trans('Ticket Created');
                return $jsm->api_response($response, true, $apiMessage, 200);
            }
            $apiMessage = trans('Something is wrong');

            return $jsm->api_response($response, false, $apiMessage, 500);
        } catch (\Throwable $e) {
            $apiMessage = trans('Internal error occurred. Please contact administrator.');
            return $jsm->api_response([], false, $apiMessage, 500);
        }
    }

    public function getIssues(Request $request, $pageId)
    {
        $email = auth('api')->user()->email;
        try {
            $request = $request->all();
            $jsm = new JSMHelper(
                env("JSM_URL"),
                env("JSM_TOKEN"),
            );
            $reporter = $jsm->getReporter($email);
            $response = array();
            $data = array();
            if (isset($reporter[0]['accountId'])) {
                $reporterId = $reporter[0]['accountId'];
                $response = $jsm->getIssuesFilterByReporter($pageId, $request, $reporterId);
                $data['pages'] = 1;
                if (isset($response['total']) && $response['maxResults']) {
                    $pages = ($response['total'] / $response['maxResults']);
                    $pagecount = (int)$pages;
                    $explode = explode(".", $pages);
                    if (isset($explode[1]) && $explode[1]) {
                        $pagecount = $pagecount + 1;
                    }

                    $data['pages'] = (int)$pagecount;
                }
                if (isset($response['issues'])) {
                    foreach ($response['issues'] as $key => $issue) {
                        $data['list'][$key]['id'] = $issue['id'];
                        $data['list'][$key]['key'] = $issue['key'];
                        $data['list'][$key]['summary'] = isset($issue['fields']['summary']) ? $issue['fields']['summary'] : '';
                        $data['list'][$key]['assignee'] = isset($issue['fields']['assignee']['displayName']) ? $issue['fields']['assignee']['displayName'] : "";
                        $data['list'][$key]['status'] = isset($issue['fields']['customfield_10010']['currentStatus']['status']) ? $issue['fields']['customfield_10010']['currentStatus']['status'] : "";
                        $data['list'][$key]['reporter'] = isset($issue['fields']['reporter']['displayName']) ? $issue['fields']['reporter']['displayName'] : "";
                        $data['list'][$key]['issuetype'] = isset($issue['fields']['issuetype']['name']) ? $issue['fields']['issuetype']['name'] : "";
                        $data['list'][$key]['requestType']['displayName'] = isset($issue['fields']['customfield_10010']['requestType']['name']) ? $issue['fields']['customfield_10010']['requestType']['name'] : "";
                        $data['list'][$key]['requestType']['icon'] = isset($issue['fields']['customfield_10010']['requestType']['icon']['_links']['iconUrls']['48x48']) ? $issue['fields']['customfield_10010']['requestType']['icon']['_links']['iconUrls']['48x48'] : "";
                    }
                }
            }
            $apiMessage = trans('Issue list');
            return $jsm->api_response($data, true, $apiMessage, 200);
        } catch (\Throwable $th) {
            $apiMessage = trans('Internal error occurred. Please contact administrator.');
            return $jsm->api_response([], false, $apiMessage, 500);
        }
    }

    public function createIssueUnauthorised(Request $request)
    {
        try {

            $data = $request->all();
            $validator = Validator::make($data, [
                'displayName' => 'required',
                'email' => 'required',
                'summary' => 'required',
                'request_type' => 'required'
            ]);

            $jsm = new JSMHelper(
                env("JSM_URL"),
                env("JSM_TOKEN"),
            );
            if ($validator->fails()) {
                return $jsm->api_response([], false, $validator->errors(), 422, 'error');
            }

            $email = $data['email'];

            $reporter = $jsm->getReporter($email);
            if (empty($reporter)) {
                $displayName = $data['displayName'];
                $rep = array(
                    'displayName' => $displayName,
                    'email' => $email
                );
                $reporter = $jsm->createReporter($rep);
                $data['reporterId'] = $reporter['accountId'];
            } else {
                $data['reporterId'] = $reporter[0]['accountId'];
            }
            $attachments = array();
            if (isset($data['attachments'])) {
                $attachments = $data['attachments'];
                unset($data['attachments']);
            }
            $response = $jsm->createIssue($data);
            if (isset($response['id'])) {
                if (!Storage::disk('local')->has('jira_attachments')) {
                    Storage::makeDirectory('jira_attachments');
                }
                foreach ($attachments as $key => $attachment) {
                    $fname = pathinfo(str_replace(" ", "-", trim($attachment->getClientOriginalName())), PATHINFO_FILENAME) . "-" . time() . "." . $attachment->getClientOriginalExtension();
                    Storage::put("jira_attachments/$fname", $attachment->get());
                    $attachment = storage_path("app/jira_attachments/$fname");
                    $job = new UploadAttachmentsJiraIssue();
                    $job->issueKey = $response['key'];
                    $job->attachment = $attachment;
                    dispatch($job);
                }
                $apiMessage = trans('Ticket Created');
                return $jsm->api_response($response, true, $apiMessage, 200);
            }
            $apiMessage = trans('Something is wrong');

            return $jsm->api_response($response, false, $apiMessage, 500);
        } catch (\Throwable $e) {
            $apiMessage = trans('Internal error occurred. Please contact administrator.');
            return $jsm->api_response([], false, $apiMessage, 500);
        }
    }
}
