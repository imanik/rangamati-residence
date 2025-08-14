<?php

namespace App\Http\Controllers;

use Validator;
use Illuminate\Http\Request;
use App\Certificate;

class LocationController extends Controller
{

    public function locationForm()
    {
        $project_id = session()->get('project_id');
        if($project_id) {
            return view('location')->withNav('certificate')->withSubnav('location');
        }
        return redirect()->route('location');
    }

    public function locationStore(Request $request)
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
            $this->success();
            $certificate_name = ($certificate->lang=='bangla') ? $certificate->name_bangla : $certificate->name;
            $message = "";
            if($certificate->status=="sent-to-udc" || $certificate->status=="ready-to-collect"){
                $collection_date = date('d M, Y', strtotime($certificate->updated_at. ' + 2 days'));
                $message = trans('form.check.mention') .$certificate_name. ",<br>". trans('form.check.location') .$certificate->office->name_bangla.".<br> ".trans('form.check.date').$collection_date.".";
            }else{
                $message = trans('form.check.mention') .$certificate_name. ",<br>". trans('form.check.location') . $certificate->office->name_bangla ."।";
            }

            $this->message = $message;
            $this->setAlert($this->message);
            $this->setAlertCSSClass("success");
        }
        $this->data = isset($data) ? $data : [];
        return $this->output();
    }
}
