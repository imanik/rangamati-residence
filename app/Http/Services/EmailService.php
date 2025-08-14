<?php

namespace App\Http\Services;

use Mail;
use App\Http\Components\InfobipAPI;
use App\Http\Services\CertificateService;
use App\Mail\EmailTrackingId;
use App\Mail\EmailForgetTrackingId;

class EmailService{
    protected $certificateService;

    public function sendEmailWithTrackingID($certificate_id){
        $id = (int)$certificate_id;
        $certificateService = new CertificateService();
        $certificate = $certificateService->getCertificate($certificate_id);
        if($certificate and $certificate->email){
            $to_email = $certificate->email;
            Mail::to($to_email)->send(new EmailTrackingId($id));
        }
    }

    public function sendEmailWithForgetTrackingID($certificate_id){
        $id = (int)$certificate_id;
        $certificateService = new CertificateService();
        $certificate = $certificateService->getCertificate($certificate_id);
        if($certificate and $certificate->email){
            $to_email = $certificate->email;
            Mail::to($to_email)->send(new EmailForgetTrackingId($id));
        }
    }
}
