<?php

namespace App\Http\Controllers;

use Validator;
use Illuminate\Http\Request;
use App\Certificate;
use App\District;
use App\Tribal;
use App\Http\Components\InfobipAPI;
use App\Http\Services\CertificateService;
use App\Http\Services\InfobipApiService;
use App\Http\Services\EmailService;

class CertificateController extends Controller
{
    protected $certificateService;
    protected $infobipApiService;
    public function __construct(CertificateService $certificateService, InfobipApiService $infobipApiService)
    {
        $this->certificateService = $certificateService;
        $this->infobipApiService = $infobipApiService;
    }

    public function applyForm()
    {
        $params = $this->certificateService->getFormParams();
        if($params){
            $params = array_merge($params,array(
                'route'  => route('apply_store'),
                'title'  => 'page_title',
            ));
            return view('certificate.form', $params)->withNav('certificate')->withSubnav('apply');
        }
        return redirect()->route('apply');
    }

    public function validateForm(Request $request){
        $validator_data = $this->certificateService->formValidationConstraints($request);

        if($validator_data){
            $validator = Validator::make($request->all(), $validator_data);
            /* My code */
            // $validator->sometimes('nid_file', 'required|mimes:pdf,jpeg,png|max:2048', function($request){
            //     return count($request->nid) > 0;
            // });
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
            $data['redirect_to'] = "";
        }
        $this->data = isset($data) ? $data : [];
        $this->message =  trans('form.validation_message');

        return $this->output();
    }

    public function applyStore(Request $request)
    {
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
                $this->message =  trans('form.validation_message');
                return $this->validationError();
            }
        }

        $certificate = new Certificate;

        $project_id = session()->get('project_id');
        $district_id = session()->get('district_id');

        /* Save 'picture' */
        $picture = ($request->hasFile('picture')) ? $this->uploadFiles($request->file('picture'),'images') : "";
        /* Save 'birth_file' */
        $birth_ctf = ($request->hasFile('birth_file')) ? $this->uploadFiles($request->file('birth_file'),'files/birth_file') : "";
        /* Save 'nid_file' */
        $nid_file = ($request->hasFile('nid_file')) ? $this->uploadFiles($request->file('nid_file'),'files/nid_file') : "";
        /* Save 'chairman_mayor' */
        $cm_ctf = ($request->hasFile('chairman_mayor')) ? $this->uploadFiles($request->file('chairman_mayor'),'files/cm_certificate') : "";
        /* Tracking Number generate */
        $tracking_id = $this->random_str(6);
        /* Bangla to English conversion */
        $mobile = $this->numberEnglishConversion($request->input('mobile'));
        $birth_certificate_no = $this->numberEnglishConversion($request->input('birth_reg_no'));
        $national_id = ($request->input('nid'))? $this->numberEnglishConversion($request->input('nid')) : "";

        $certificate->project_id = $project_id;
        $certificate->district_id = $district_id;
        $certificate->subdistrict_id = $request->input('upazila');
        $certificate->post_office_id = $request->input('post');
        $certificate->ward_id = $request->input('ward');
        $certificate->union_id = $request->input('union');
        $certificate->lang = $request->input('preferred_lang');
        $certificate->type = $request->input('type');
        $certificate->tribal_id = $request->input('tribal');
        $certificate->marital_status = $request->input('marital_status');
        $certificate->name = $request->input('name');
        $certificate->name_bangla = $request->input('name_bangla');
        $certificate->gender = $request->input('gender');
        $certificate->mobile = $mobile;
        $certificate->email = $request->input('email');
        $certificate->father_name = $request->input('father');
        $certificate->father_name_bangla = $request->input('father_bangla');
        $certificate->mother_name = $request->input('mother');
        $certificate->mother_name_bangla = $request->input('mother_bangla');
        $certificate->husband_name = $request->input('husband');
        $certificate->husband_name_bangla = $request->input('husband_bangla');
        $certificate->gaurdian_choice = $request->input('print_status');
        $certificate->village = $request->input('village');
        $certificate->village_bangla = $request->input('village_bangla');
        $certificate->picture = $picture;
        $certificate->date_of_birth = date('Y-m-d', strtotime(str_replace('/', '-', $request->input('birth_date'))));
        $certificate->birth_certificate_no = $birth_certificate_no;
        $certificate->birth_certificate_file = $birth_ctf;
        $certificate->national_id = $national_id;
        $certificate->national_id_file = $nid_file;
        $certificate->chairman_certificate_file = $cm_ctf;
        $certificate->office_id = $request->input('delivery_point');
        $certificate->status = strtolower("verification-on-going");
        $certificate->tracking_id = $tracking_id;
        $certificate->user_ip = $request->ip();

        if ($certificate->save()) {
            $sender = District::find($district_id)->name;
            $receiver = "88" . $certificate->mobile;
            $phone_message = "Thank you for applying. you can check your certificate progress via tracking id $tracking_id";

            $this->infobipApiService->sendSMS($sender, $receiver, $phone_message);

            if($request->input('email')) {
                $email_service = new EmailService;
                $email_service->sendEmailWithTrackingID($certificate->id);
            }

            $this->success();
            $default = trans('form.apply_certificate_default');
            $this->message = trans('form.apply_certificate_message');
            $data['redirect_to'] = route('apply_success');
            $this->setAlert($this->message);
            $this->setAlertCSSClass("success");
        }
        $this->data = isset($data) ? $data : [];
        return $this->output();
    }

    public function applySuccess(Request $request){
        $message = $this->getAlert();
        $message = !empty($message) ? $message : "";
        $title = "e_success";
        return view('success',compact('message','title'));
    }

}
