<?php

namespace App\Http\Controllers;

use Validator;
use Illuminate\Http\Request;
use App\Certificate;
use App\LostCertificate;
use App\District;
use App\Postcode;
use App\PostOffice;
use App\Office;
use App\Project;
use App\Union;
use App\Subdistrict;
use App\Tribal;
use Mail;
use App\Mail\EmailTrackingId;
use App\Mail\EmailForgetTrackingId;
use App\Http\Components\InfobipAPI;
use App\Http\Services\OldCertificateService;


class CertificateLostController extends Controller
{

    public function lostForm()
    {
        $project_id = session()->get('project_id');
        if($project_id) {
            return view('certificate.lost')->withNav('certificate')->withSubnav('lost');
        }
        return redirect()->route('lost');
    }

    public function lostStore(Request $request)
    {
        $validator_data = [
            'gd_file'  => 'required|mimes:pdf,jpeg,png',
        ];

        if($request->input('lostcertificate_checkby')=='certificate_no'){
            $validator_data['certificate_number'] = 'required|unique:lost_certificates,certificate_no';
        }else{
            $validator_data['birth_reg_no'] = 'required|unique:lost_certificates,birth_certificate_no';
        }

        $validator = Validator::make($request->all(), $validator_data);
        if ($validator->fails()) {
            $this->errors = $validator->messages();
            return $this->validationError();
        }

        $certificate = Certificate::find($request->input('certificate_number'));
        if(!$certificate){
            $this->message = trans('form.lost_certificate_nothing_found');
            $this->setAlert($this->message);
            $this->setAlertCSSClass("danger");
        }else {
            $lost_certificate = new LostCertificate;
            $project_id = session()->get('project_id');
            $district_id = session()->get('district_id');

            /* Save 'general diary' */
            $gd_file = $this->saveInStorage($request->file('gd_file'),'files/gd_files');

            $lost_certificate->project_id =  $project_id;
            $lost_certificate->district_id =  $district_id;
            $lost_certificate->certificate_no = $request->input('certificate_number');
            $lost_certificate->general_diary_file = $gd_file;
            $lost_certificate->birth_certificate_no = $request->input('birth_reg_no');
            $lost_certificate->national_id = $request->input('nid');
            $lost_certificate->status = "verification-on-going";

            if ($lost_certificate->save()) {

                $this->success();
                $message = trans('form.lost_certificate_default');
                $this->message = $message;
                $data['redirect_to'] = route('success');
                $this->setAlert($this->message);
                $this->setAlertCSSClass("success");

                $request->session()->put('lost_certificate', [
                    'gd_file'     => $request->input('gd_file'),
                ]);
            }
        }
        $this->data = isset($data) ? $data : [];
        return $this->output();
    }
}
