<?php

namespace App\Helpers;

use App\Models\User;

class MailwizzHelper
{

    public static function addSubscriber($id)
    {
        $user = User::find($id);
        $fname = $lname = '';
        if (!empty($user->first_name) && !is_null($user->first_name)) {
            $explode = explode(' ', $user->first_name);
            if (isset($explode[0])) {
                $fname = $explode[0];
            }
            if (isset($explode[1])) {
                $lname = $explode[1];
            }
        }
        if (!empty($user->last_name) && !is_null($user->last_name)) {
            $lname = $user->last_name;
        }
        $post = array(
            'EMAIL' => $user->email,
            'FNAME' => $fname,
            'LNAME' => $lname,
            'details[status]' => 'confirmed'
        );

        $response = MailwizzHelper::execute(
            env('MW_API_URI') . '/lists/' . env('MW_CUSTUMERS_LIST_ID') . '/subscribers',
            'POST',
            $post
        );
        return $response;
    }

    public static function deleteSubscriber($id)
    {
        $user = User::find($id);
        if (!empty($user)) {
            $subscriber_id = $user['subscriber_id'];
            $response = MailwizzHelper::execute(
                env('MW_API_URI') . '/lists/' . env('MW_CUSTUMERS_LIST_ID') . '/subscribers/' . $subscriber_id,
                'DELETE'
            );
            return $response;
        }
        return array();
    }

    private static function execute($endpoint, $method, $post = array())
    {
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
            CURLOPT_HTTPHEADER => array(
                'X-MW-PUBLIC-KEY: ' . env('MW_API_KEY')
            ),
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        return $response;
    }
}
