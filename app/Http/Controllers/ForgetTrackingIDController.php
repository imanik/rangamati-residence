<?php

namespace App\Http\Controllers;

use Validator;
use App\Certificate;
use App\Project;
use Illuminate\Http\Request;
use App\Http\Services\EmailService;
use App\Http\Services\InfobipApiService;

class ForgetTrackingIDController extends Controller
{
    protected $infobipApiService;
    protected $emailService;

    public function __construct(InfobipApiService $infobipApiService, EmailService $emailService)
    {
        $this->infobipApiService = $infobipApiService;
        $this->emailService = $emailService;
    }

    public function forget_trackingForm(Request $request)
    {
        $project_id = session()->get('project_id');
        if($project_id) {
            return view('forget-tracking')->withNav('certificate')->withSubnav('forget_tracking');
        }
        return redirect()->route('forget_tracking');
    }


    public function forget_trackingStore(Request $request)
    {
        $certificate = new Certificate;
        $validator_data = [
            'mobile' => 'required|max:11|min:11',
        ];

        if($request->select_option == 'nid') {
            $validator_data['nid'] = 'required';
        }else{
            $validator_data['birth_id'] = 'required';
        }

        $validator = Validator::make($request->all(), $validator_data);
        if ($validator->fails()) {
            $this->errors = $validator->messages();
            return $this->validationError();
        }

        $nid = $request->input('nid');
        $birth_id = $request->input('birth_id');
        $mobile = $request->input('mobile');
        $email = $request->input('email');

        $certificate = null;
        if($request->select_option == 'nid') {
            if($email){
                $certificate = Certificate::whereEmail($email)->whereMobile($this->numberEnglishConversion($mobile))->whereNationalId($this->numberEnglishConversion($nid))->orderBy('created_at','desc')->first();
            }else{
                $certificate = Certificate::whereMobile($this->numberEnglishConversion($mobile))->whereNationalId($this->numberEnglishConversion($nid))->orderBy('created_at','desc')->first();
            }
        }else {
            if($email){
                $certificate = Certificate::whereEmail($email)->whereMobile($this->numberEnglishConversion($mobile))->whereBirthCertificateNo($this->numberEnglishConversion($birth_id))->orderBy('created_at','desc')->first();
            }else{
                $certificate = Certificate::whereMobile($this->numberEnglishConversion($mobile))->whereBirthCertificateNo($this->numberEnglishConversion($birth_id))->orderBy('created_at','desc')->first();
            }
        }

        $project = null;
        $service_key = getenv('APP_SERVICE_KEY');
        if($service_key){
            $project = Project::whereServiceKey($service_key)->first();
        }

        if($certificate && $project){
            $sender = isset($project->name) ? $project->name : "";
            $receiver = "88" . $mobile;
            //$message = "Your tracking id has been sent to your email address. please check your email. $certificate->tracking_id ";
            $message = "Your Tracking Id is ".$certificate->tracking_id;

            $this->infobipApiService->sendSMS($sender, $receiver, $message);
            $this->emailService->sendEmailWithForgetTrackingID($certificate->id);

            $this->success();
            $default = trans('form.apply_certificate_default');
            $this->message = trans('form.forget_tracking_id_message');
            $this->setAlert($this->message);
            $this->setAlertCSSClass("success");
            $data['redirect_to'] = route('forget_success');
        }
        $this->data = isset($data) ? $data : [];
        return $this->output();

    }

    public function forgetSuccess(Request $request){
        $message = $this->getAlert();
        $message = !empty($message) ? $message : "";
        $title = "t_success";
        return view('success',compact('message','title'));
    }

}
