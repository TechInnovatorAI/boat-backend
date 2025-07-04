<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\AppConfiguration;
use App\Models\LanguageText;

/**
 * @OA\Info(
 *    title="PURI Swagger",
 *    description="PURI Swagger Application API",
 *    version="1.0.0",
 * )
 */
class AppController extends Controller
{
    public function api_response($data, $success = true, $message = null, $status = 200, $type = null)
    {
        if (is_object($data)) {
            $data = $data->toArray();
        } else if (empty($data)) {
            $data = (object)$data;
        }

        $payload = [
            'status' => $success,
            'message' => $message,
            'data' => $data,
            'type' => $type
        ];

        return response()->json($payload, $status);
    }

    /**
     * @OA\Get(
     *     path="/api/app-configuration",
     *     tags={"AppConfiguration"},
     *     summary="Get app configuration",
     *     description="Get app configuration",
     *     operationId="getAppConfig",
     *         security={{"token": {}}},
     *     @OA\Response(
     *       response=200,
     *       description="App configuration data",
     *     )
     * )
     */
    public function getAppConfig(Request $request)
    {
        $userLanguage = $request->header('language-code');
        //$userLanguage = 'en'; // i.e. 2-digit ISO
        
        $data = AppConfiguration::get()->toArray();

        $passRulesString = '';

        foreach ($data as $key => $value) {
            if ($value['key'] === 'password_rules') {
                $passRulesString = $value['value'];
            } else {
                $newData[$value['key']] = $value['value'];
            }
        }

        $rules = [];

        $passwordRulesLanguage = LanguageText::leftJoin('languages', 'language_texts.language_id', '=', 'languages.id')
            ->where([['type', 'PasswordRuleMessage'], ['languages.short_name', $userLanguage]])
            ->get();

        $passwordsMessages = [];
        if ($passwordRulesLanguage) {
            foreach ($passwordRulesLanguage as $key => $value) {
                $passwordsMessages[$value['model_id']] = $value['text'];
            }
        }

        foreach (json_decode($passRulesString, true) as $key => $value) {
            $ruleItem = [];
            $genericKey = substr($key, 0, -1);
            $keyNo = substr($key, -1);

            $ruleItem[$genericKey] = $value;
            if (isset($passwordsMessages[$keyNo])) {
                $ruleItem[$genericKey . '_error_message'] = $passwordsMessages[$keyNo];
            } else {
                $ruleItem[$genericKey . '_error_message'] = 'No error message found';
            }

            $rules[] = $ruleItem;
        }

        $newData['passwords_rules'] = $rules;

        $apiMessage = trans('App configuration data');

        return $this->api_response($newData, true, $apiMessage);
    }
}
