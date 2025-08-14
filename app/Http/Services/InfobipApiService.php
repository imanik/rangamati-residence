<?php

namespace App\Http\Services;

use App\Http\Components\InfobipAPI;

class InfobipApiService{
    public function sendSMS($sender, $receiver, $message){
        $message_json = $this->getMessageJson($sender, $receiver, $message);
        $api_sms = new InfobipAPI;
        $sent_response = $api_sms->sendSMSMessage($message_json);
    }

    public function getMessageJson($sender, $receiver, $message) {
        return "{ \"messages\":[ { \"from\":\"$sender\", \"to\":\"$receiver\", \"text\":\"$message\" } ] }";
    }
}
