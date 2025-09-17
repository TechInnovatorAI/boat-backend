<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\AppConfiguration;
use App\Models\LanguageText;
use App\Models\ActionLog;

class AppController extends Controller
{
    public function getAppConfig()
    {
        $data = AppConfiguration::get();

        $apiMessage = trans('App configuration data');

        return parent::api_response($data, true, $apiMessage);
    }

    public function getAppConfiguration()
    {
        $data['app_status'] = AppConfiguration::where('key', 'app_status')->get()->first();
        $data['maintenance_mode_title'] = AppConfiguration::where('key', 'maintenance_mode_title')->get()->first();
        $data['maintenance_mode_description'] = AppConfiguration::where('key', 'maintenance_mode_description')->get()->first();
        // $data['password_rules'] = AppConfiguration::where('key', 'password_rules')->get()->first();

        $passwordRules = AppConfiguration::where('key', 'password_rules')->get('value')->first();

        $passwordRulesLanguage = LanguageText::leftJoin('languages', 'language_texts.language_id', '=', 'languages.id')
            ->where('type', 'PasswordRuleMessage')
            ->with('language')
            ->get();

        $rulesList = [];
        foreach (json_decode($passwordRules->value, true) as $key => $value) {
            $ruleItem = [];

            $ruleItem[$key] = $value;
            $keyNo = substr($key, -1);

            foreach ($passwordRulesLanguage as $key2 => $value2) {


                if ($value2['model_id'] == $keyNo)
                    $ruleItem[$key . '_error_message_' . $value2['language']['name']] = $value2['text'];
            }

            $rulesList[] = $ruleItem;
        }

        $data['password_rules'] = $rulesList;

        return view('admin.appStatus.index', $data);
    }

    public function setAppStatus(Request $request)
    {
        $appStatus = AppConfiguration::where('key', 'app_status')->get()->first();
        $appStatus->value = $request["appStatus"];
        $appStatus->save();

        $statusValue = $request["appStatus"] ? 'Active' : 'Maintenance mode';

        ActionLog::create([
            'user_id' => auth()->user()->id,
            'entityType' => 'appStatus',
            'actionType' => 'update',
            'value' => $statusValue,
            'details' => 'App CatalogStatus updated to ' . $statusValue,
        ]);

        return response($appStatus, 200, []);
    }

    public function setMaintenanceModeDetails(Request $request)
    {
        $maintenanceModeTitle = AppConfiguration::where('key', 'maintenance_mode_title')->get()->first();
        $maintenanceModeTitle->value = $request["maintenanceModeTitle"];
        $maintenanceModeTitle->save();

        $maintenanceModeDescription = AppConfiguration::where('key', 'maintenance_mode_description')->get()->first();
        $maintenanceModeDescription->value = $request["maintenanceModeDescription"];
        $maintenanceModeDescription->save();

        $data['title'] = $maintenanceModeTitle;
        $data['description'] = $maintenanceModeDescription;

        return response($data, 200, []);
    }
}
