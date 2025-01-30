<?php

namespace App\Helpers;

class JSMHelper {

  public $uri = null;
  public $token = null;

  public function __construct($uri, $token) {
    $this->uri = $uri;
    $this->token = $token;
  }

  public function getIssue($key) {
    $endpoint = $this->uri . '/rest/api/2/issue/' . $key;
    return $this->execute($endpoint, 'GET');
  }

  public function getIssuesFilterByReporter($pageId, $data, $reporterId) {
    $endpoint = $this->uri . '/rest/api/2/search';
    $max = 20;
    $startAt = $max * ($pageId - 1);
    $jql = "project=CSM&reporter=$reporterId";
    if (!empty($data['status'])) {
      $jql .= "&status='" . $data['status'] . "'";
    }
    if (!empty($data['summary'])) {
      $jql .= "&summary~'" . $data['summary'] . "'";
    }
    $post = '{
      "jql":"' . $jql . '",
      "startAt":' . $startAt . ',
      "maxResults":' . $max . '
    }';
    return $this->execute($endpoint, 'POST', $post);
  }

  public function getReporter($email) {
    $endpoint = $this->uri . '/rest/api/2/user/search?query=' . $email;
    return $this->execute($endpoint, 'GET');
  }
  public function createReporter($data) {
    $endpoint = $this->uri . '/rest/servicedeskapi/customer';
    return $this->execute($endpoint, 'POST', json_encode($data));
  }
  public function createIssue($data) {
    $endpoint = $this->uri . "/rest/api/2/issue";
    $request = '{
        "fields": {
          "project":
          {
              "key": "CSM"
          },
          "summary": "' . $data['summary'] . '",
          "issuetype": {
              "name": "Support"
          },
          "reporter": {
              "accountId":"' . $data['reporterId'] . '"
              },
          "customfield_10010": "' . $data['request_type'] . '"
      }
    }';
    $request = json_decode($request, true);
    $request['fields']['description'] = isset($data['description']) ? $data['description'] : '';
    $request = json_encode($request);
    return $this->execute($endpoint, 'POST', $request);
  }

  public function uploadAttachment($issueKey, $filepath) {
    $endpoint = $this->uri . "/rest/api/2/issue/{$issueKey}/attachments";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, array('file' => new \CURLFILE($filepath)));
    $headers = array();
    $headers[] = 'Authorization: Basic ' . $this->token;
    $headers[] = 'X-Atlassian-Token: no-check';
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    $result = curl_exec($ch);
    $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return json_decode($result, true);
  }

  private function execute($endpoint, $method, $post = '') {
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => $endpoint,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => $method,
      CURLOPT_POSTFIELDS => $post,
      CURLOPT_USERPWD => 'rkoch@puriapp.com:' . $this->token,
      CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json',
        // 'Authorization: Basic ' . $this->token
      ),
    ));
    $response = curl_exec($curl);
    curl_close($curl);
    return json_decode($response, true);
  }

  public function api_response($data, $success = true, $message = null, $status = 200, $type = null) {
    if (is_object($data)) {
      $data = $data->toArray();
    }

    $payload = [
      'status' => $success,
      'message' => $message,
      'data' => $data,
      'type' => $type
    ];

    return response()->json($payload, $status);
  }
}
