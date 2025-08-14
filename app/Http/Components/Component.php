<?php

namespace App\Http\Components;
use App\Project;

trait Component {
    public $validation = 1;
    public $success = false;
    public $message = "";
    public $data = [];
    public $errors = [];
    public $html = [];

    public function validationError() {
        $data = [
            'validation' => $this->validation,
            'errors' => $this->errors,
            'message' => $this->message,
        ];
        return $data;
    }

    public function output() {
        $data = [
            'success' => $this->success,
            'data' => $this->data,
        ];

        if (count($this->message)) {
            $data['message'] = $this->message;
        }
        if (count($this->html)) {
            $data['html'] = $this->html;
        }

        return $data;
    }

    public function success() {
        $this->success = true;
    }

    public function setAlert($message) {
        session(['alert' => $message]);
    }

    public function setAlertPermission() {
        session(['alert' => "Currently You don't have permission to visit that page"]);
    }

    public function getAlert() {
        return (session()->has('alert') ? session()->pull('alert') : null);
    }

    public function setAlertCSSClass($type = "") {
        session(['alertType' => (($type == "success") ? "alert-success" : "alert-danger")]);
    }

    public function getAlertCSSClass() {
        return (session()->has('alertType') ? session()->pull('alertType') : "alert-danger");
    }

    public function getMessageJson($sender, $receiver, $message) {
        return "{ \"messages\":[ { \"from\":\"$sender\", \"to\":\"$receiver\", \"text\":\"$message\" } ] }";
    }

}
