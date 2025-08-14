<?php

namespace App\Http\Controllers;

use Validator;
use Illuminate\Http\Request;
use App\Certificate;
use App\District;
use App\PostOffice;
use App\Office;
use App\Project;
use App\Union;
use App\Subdistrict;
use App\Tribal;
use App\Http\Components\InfobipAPI;
use App\Http\Services\CertificateService;
use App\Http\Services\EmailService;
use App\Http\Services\InfobipApiService;
use App\Http\Services\OldCertificateService;

class CertificateCorrectionController extends Controller
{
    protected $certificateService;
    protected $infobipApiService;
    protected $oldCertificateService;
    public function __construct(CertificateService $certificateService, InfobipApiService $infobipApiService, OldCertificateService $oldCertificateService)
    {
        $this->certificateService = $certificateService;
        $this->infobipApiService = $infobipApiService;
        $this->oldCertificateService = $oldCertificateService;
    }

    public function validateForm(Request $request){
        $validator_data = $this->certificateService->formValidationConstraints($request);
        if($validator_data){
            $validator = Validator::make($request->all(), $validator_data);
            /* My code */
            $validator->sometimes('nid', 'required', function($request){
                return $request->nid_file;
            });
            /* My code */
            if ($validator->fails()) {
                $this->errors = $validator->messages();
                return $this->validationError();
            }
            $this->success();
            $this->message = "";
            $data['redirect_to'] = "success";
        }

        $this->data = isset($data) ? $data : [];
        return $this->output();
    }

    /* For Editting submitted certificate */
    public function certificateEditRequest(){
        $project_id = session()->get('project_id');
        if($project_id) {
            return view('certificate.edit-request')->withNav('certificate')->withSubnav('correction');
        }
        return redirect()->route('certificate_edit_request');
    }

    public function edit(Request $request){
        $validator_data = [
            'tracking_id' => 'required|max:10',
        ];
        if($request->select_option == 'nid') {
            $validator_data['nid'] = 'required|max:17';
        }elseif($request->select_option == 'birth_reg_no'){
            $validator_data['birth_reg_no'] = 'required|max:17';
        }

        $validator = Validator::make($request->all(), $validator_data);
        if ($validator->fails()) {
            $this->errors = $validator->messages();
            return $this->validationError();
        }

        $nid = $request->input('nid') ? $this->numberEnglishConversion($request->input('nid')) : "";
        $birth_reg_no = $request->input('birth_reg_no') ? $this->numberEnglishConversion($request->input('birth_reg_no')) : "";
        $tracking_id = $request->input('tracking_id');

        $certificate = null;
        if($request->select_option == 'nid' && $nid != ""){
            $certificate = Certificate::whereTrackingId($tracking_id)->where('national_id', $nid)->first();
        }elseif($request->select_option == 'birth_reg_no' && $birth_reg_no != ""){
            $certificate = Certificate::whereTrackingId($tracking_id)->where('birth_certificate_no', $birth_reg_no)->first();
        }

        if($certificate) {
          if($certificate->status == 'generate-certificate'){
            $this->success();
            $message = "";
            $this->message = $message;
            $data['redirect_to'] = route('certificate_edit_page');

            $request->session()->forget('request_edit_certificate_params');
            $request->session()->put('request_edit_certificate_params', [
                'lang'                      => \App::getLocale(),
                'certificate'               => $certificate,
            ]);
          }
          else{
            $lang = \App::getLocale();
            $certificate_name = ($lang=="bn") ? $certificate->name_bangla : $certificate->name;
            $certificate_status = $this->getCertificateStatus($certificate->status,$lang);
            $message = trans('form.check.mention').$certificate_name.",<br>".trans('form.check.status').$certificate_status.trans('form.check.cant_edit');
            $this->message = $message;
          }
        }//end if : check $certificate is null
        $this->data = isset($data) ? $data : [];
        return $this->output();
    }//end : edit(...){...}

    public function editPageLoad(Request $request){
        if($request->session()->has('request_edit_certificate_params')){
            $params = $request->session()->get('request_edit_certificate_params');
            $certificate = $params['certificate'];
        }else{
            return redirect()->route('home');
        }

        $new_params = $this->certificateService->getFormParams($certificate);
        if($new_params){
            $params = array_merge($new_params,$params);
            $params = array_merge($params,array(
                'route'  => route('certificate_update'),
                'title'  => 'correction.page_title',
            ));
            return view('certificate.form',$params)->withNav('certificate')->withSubnav('correction');
        }
        return redirect()->route('certificate_edit_page');
    }

    /* Update the existing certificate */
    public function update(Request $request){
        $validator_data = $this->certificateService->formValidationConstraints($request);
        if($validator_data){
            $validator = Validator::make($request->all(), $validator_data);
            /* My code */
            $validator->sometimes('nid', 'required', function($request){
                return $request->nid_file;
            });
            /* My code */
            if ($validator->fails()) {
                $this->errors = $validator->messages();
                $this->message = trans('form.validation_message');
                return $this->validationError();
            }
        }

        $tracking_id = $request->tracking_id;
        $certificate = Certificate::whereTrackingId($tracking_id)->where('status','generate-certificate')->orderBy('created_at','desc')->first();

        if ($certificate) {
            /* Save 'picture' */
            $picture = ($request->hasFile('picture')) ? $this->uploadFiles($request->file('picture'),'images') : $certificate->picture;
            /* Save 'birth_file' */
            $birth_ctf = ($request->hasFile('birth_file')) ? $this->uploadFiles($request->file('birth_file'),'files/birth_file') : $certificate->birth_certificate_file;
            /* Save 'nid_file' */
            $nid_file = ($request->hasFile('nid_file')) ? $this->uploadFiles($request->file('nid_file'),'files/nid_file') : $certificate->national_id_file;
            /* Save 'chairman_mayor' */
            $cm_ctf = ($request->hasFile('chairman_mayor')) ? $this->uploadFiles($request->file('chairman_mayor'),'files/cm_certificate') : $certificate->chairman_certificate_file;

            /* mobile, $birth_certificate_no, national_id conversion from Bangla to English */
            $mobile = $this->numberEnglishConversion($request->input('mobile'));
            $birth_certificate_no = ($request->input('birth_reg_no'))?$this->numberEnglishConversion($request->input('birth_reg_no')):$certificate->birth_certificate_no;
            $national_id = ($request->input('nid'))? $this->numberEnglishConversion($request->input('nid')) : $certificate->national_id;

            $district_id = $certificate->district_id;

            $new_certificate = new Certificate;
            $new_certificate->project_id = $certificate->project_id;
            $new_certificate->district_id = $district_id;
            $new_certificate->subdistrict_id = $request->input('upazila');
            $new_certificate->post_office_id = $request->input('post');
            $new_certificate->ward_id = $request->input('ward');
            $new_certificate->union_id = $request->input('union');
            $new_certificate->lang = $request->input('preferred_lang');
            $new_certificate->type = $request->input('type');
            $new_certificate->tribal_id = $request->input('tribal');
            $new_certificate->marital_status = $request->input('marital_status');
            $new_certificate->name = $request->input('name');
            $new_certificate->name_bangla = $request->input('name_bangla');
            $new_certificate->gender = $request->input('gender');
            $new_certificate->mobile = $mobile;
            $new_certificate->email = $request->input('email');
            $new_certificate->father_name = $request->input('father');
            $new_certificate->father_name_bangla = $request->input('father_bangla');
            $new_certificate->mother_name = $request->input('mother');
            $new_certificate->mother_name_bangla = $request->input('mother_bangla');
            $new_certificate->husband_name = $request->input('husband');
            $new_certificate->husband_name_bangla = $request->input('husband_bangla');
            $new_certificate->gaurdian_choice = $request->input('print_status');
            $new_certificate->village = $request->input('village');
            $new_certificate->village_bangla = $request->input('village_bangla');
            $new_certificate->picture = $picture;
            $new_certificate->date_of_birth = date('Y-m-d', strtotime(str_replace('/', '-', $request->input('birth_date'))));
            $new_certificate->birth_certificate_no = $birth_certificate_no;
            $new_certificate->birth_certificate_file = $birth_ctf;
            $new_certificate->national_id = $national_id;
            $new_certificate->national_id_file = $nid_file;
            $new_certificate->chairman_certificate_file = $cm_ctf;
            $new_certificate->office_id = $request->input('delivery_point');
            $new_certificate->status = strtolower("verification-on-going");
            $new_certificate->is_edited = strtolower("yes");
            $new_certificate->number = $certificate->number;
            $new_certificate->tracking_id = $tracking_id;
            $new_certificate->user_ip = $request->ip();

            $certificate->tracking_id = null;

            if($certificate->save() && $new_certificate->save()) {
                $sender = District::find($district_id)->name;
                $receiver = "88" . $certificate->mobile;
                $message = "Thank you for applying. you can check your certificate progress via tracking id ".$new_certificate->tracking_id;

                $this->infobipApiService->sendSMS($sender, $receiver, $message);

                if($request->input('email')){
                    $email_service = new EmailService;
                    $email_service->sendEmailWithTrackingID($certificate->id);
                }
                $request->session()->forget('request_edit_certificate_params');

                $this->success();
                $default = "";//trans('form.correction.correction_certificate_default');
                $this->message = "";//trans('form.correction.correction_certificate_message');
                $data['redirect_to'] = route('edit_success');
                $this->setAlert($this->message);
                $this->setAlertCSSClass("success");
            }//check $certificate if null
        }//end else : end of OldCertificateService:store(...){...}

        $this->data = isset($data) ? $data : [];
        return $this->output();
    }//end of function update(){...}

    public function editSuccess(Request $request){
        $message = $this->getAlert();
        $message = !empty($message) ? $message : "";
        $title = "e_success";
        return view('success',compact('message','title'));
    }
}
