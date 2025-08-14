<?php

namespace App\Http\Controllers;

use Validator;
use Illuminate\Http\Request;
use App\Certificate;
use Mail;
use App\Mail\EmailTrackingId;
use App\Http\Components\InfobipAPI;


class CheckController extends Controller
{
    public function checkForm()
        {
            $project_id = session()->get('project_id');
            if($project_id) {
                return view('certificate.check')->withNav('certificate')->withSubnav('check');
            }
            return redirect()->route('check');
        }


    public function checkStore(Request $request)
    {
        $validator_data = [
            'check_id'  => 'required|max:255',
        ];

        $validator = Validator::make($request->all(), $validator_data);
        if ($validator->fails()) {
            $this->errors = $validator->messages();
            return $this->validationError();
        }
        $check_id = $request->input('check_id');
        $certificate = Certificate::whereMobile($this->numberEnglishConversion($check_id))->orWhere('tracking_id', $check_id)->first();

        if(!$certificate) {
            $this->message = trans('form.check_certificate_nothing_found');
            $this->setAlert($this->message);
            $this->setAlertCSSClass("danger");
        }else{
            $lang = \App::getLocale();
            $certificate_name = ($lang=="bn") ? $certificate->name_bangla : $certificate->name;
            $this->success();
            if($certificate->status=='generate-certificate'){
                $project_path = rtrim(getenv('ADMIN_URL'), '/');
                $downloadable_path = $project_path.'/'.$certificate->certificate_path;
                $message = trans('form.check.mention') .$certificate_name. ",<br>"
                .trans('form.download.download_btn')
                ." <a class=' btn btn-xs btn-primary' href='".$downloadable_path."_bn.pdf 'target='_blank'>"
                .trans('form.download.bn_download')."</a> &nbsp; <a class=' btn btn-xs btn-primary' href='"
                .$downloadable_path."_en.pdf 'target='_blank'>"
                .trans('form.download.en_download')."</a>";
            }else{
                $certificate_status = $this->getCertificateStatus($certificate->status,$lang);
                $message = trans('form.check.mention').$certificate_name.",<br>".trans('form.check.status').$certificate_status.".";
            }
            $this->message = $message;
            $this->setAlert($this->message);
            $this->setAlertCSSClass("success");

        }
        $this->data = isset($data) ? $data : [];
        return $this->output();
    }


}
