<?php

namespace App\Http\Controllers;

use Validator;
use App\Certificate;
use App\Project;
use App\Verification;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function verificationForm(Request $request)
    {
        $project_id = session()->get('project_id');
        if($project_id) {
            $verifier_name = "";
        	$verifier_address = "";
        	if ($request->session()->has('verification_verifier_name') ) {
        		$verifier_name = $request->session()->get('verification_verifier_name');
        		$verifier_address = $request->session()->get('verification_verifier_address');;
        	}
            return view('verification')->with('name',$verifier_name)->with('address',$verifier_address)->withNav('verify');
        }
        return redirect()->route('verify');
    }

    public function verificationStore(Request $request)
    {
    	$verifier_user;
        $verifier_address;
        $verifier_ip = $request->ip();

    	$validator_data = [
            'name'  			=> 'required|max:255',
            'address'  			=> 'required|max:255',
            'certificate_no'  	=> 'required|max:17',
        ];

        $validator = Validator::make($request->all(), $validator_data);
        if ($validator->fails()) {
            $this->errors = $validator->messages();
            return $this->validationError();
        }

        $verifier_user = $request->input('name');
        if (!$request->session()->has('verification_verifier_name')) {
        	$request->session()->put('verification_verifier_name', $verifier_user);
    	}
    	else{
    		if($request->session()->get('verification_verifier_name') != $verifier_user){
        		$request->session()->put('verification_verifier_name', $verifier_user);
    		}
    	}

    	$verifier_address = $request->input('address');
    	if (!$request->session()->has('verification_verifier_address')) {
        	$request->session()->put('verification_verifier_address', $verifier_address);
    	}
    	else{
    		if($request->session()->get('verification_verifier_address') != $verifier_address){
        		$request->session()->put('verification_verifier_address', $verifier_address);
    		}
    	}

        $certificate_no = $request->input('certificate_no');
        $certificate = Certificate::whereId($certificate_no)->orWhere('number','LIKE', '%'.$certificate_no)->first();
        $project_url = "";
        if(!$certificate) {
            $message = trans('form.no_such_certificate_found');
            $this->message = $message;
            $this->setAlert($this->message);
            $this->setAlertCSSClass("danger");
            $data = [
                'message' => $message,
            ];

        }
        else{

            $project_id = session()->get('project_id');

        	$verification = new Verification;
        	$verification->name = $request->session()->get('verification_verifier_name');
        	$verification->address = $request->session()->get('verification_verifier_address');
        	$verification->certificate_no = $request->input('certificate_no');
        	$verification->project_id = $project_id;
            $verification->ip_address = $verifier_ip;
        	$verification->save();

            $this->success();

            $certificate_name = ($certificate->lang=='bangla') ? $certificate->name_bangla : $certificate->name;
            $certificate_father_name = ($certificate->lang=='bangla') ? $certificate->father_name_bangla : $certificate->father_name;
            $certificate_mother_name = ($certificate->lang=='bangla') ? $certificate->mother_name_bangla : $certificate->mother_name;
            $message = "Search result for Tracking Id: ".$certificate->number." found";

            $project_url = $certificate->project->url;
            $data = [
                'info' => $certificate,
                'project_url' => $project_url,
            ];

            $this->message = $message;
            $this->setAlert($this->message);
            $this->setAlertCSSClass("success");

        }
        $this->data = isset($data) ? $data : [];
        return $this->output();
    }
}
