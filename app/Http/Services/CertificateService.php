<?php

namespace App\Http\Services;

use App\Project;
use App\District;
use App\Subdistrict;
use App\Tribal;
use App\Certificate;
use App\PostOffice;
use App\Office;
use App\Union;

class CertificateService{

    public function getCertificate($certificate_id){
        $certificate = Certificate::find($certificate_id);
        return $certificate;
    }
    public function validateBirthCertificateNumber($birth_certificate_number, $tracking_id){
        $validator_data['birth_reg_no']   = 'required|string|size:17|unique:certificates,birth_certificate_no';
        if($birth_certificate_number==""){
            return $validator_data;
        }
        if(!$this->isValidNumber($birth_certificate_number)){
            return $validator_data;
        }
        if(!$this->hasValidLength($birth_certificate_number, 17)){
            return $validator_data;
        }
        if(!$this->isDuplicateBirthCertificateNo($birth_certificate_number, $tracking_id)){
            return $validator_data;
        }
        return null;
    }
    public function hasValidLength($str, $size){
      if(strlen($str)!=$size){
          return false;
      }
      return true;
    }
    public function isValidNumber($number_str){
        $number_arr = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "0", "১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০"];
        for($i=0;$i<strlen($number_str);$i++){
            if(!in_array(substr($number_str,$i,1),$number_arr)){
                return false;
            }
        }
        return true;
    }
    public function isDuplicateBirthCertificateNo($birth_certificate_number, $tracking_id){
        if($tracking_id=="null" || $tracking_id==null){
            $certificate = Certificate::whereBirthCertificateNo($birth_certificate_number)->whereStatus('generate-certificate')->orderBy('created_at', 'desc')->first();
        }else{
            $certificate = Certificate::whereBirthCertificateNo($birth_certificate_number)->whereStatus('generate-certificate')->where('tracking_id', '!=', $tracking_id)->orderBy('created_at', 'desc')->first();
        }
        if($certificate){
            return false;
        }
        return true;
    }

    public function validateNationalId($nid, $tracking_id, $old_nid = null){
        $nid_size = strlen((string)$nid);
        $validator_data = null;
        if($nid_size>0){
            if($nid_size!=17 && $nid_size!=10){
                $validator_data['nid'] = 'required|size:10';
                if($tracking_id == "null" || $tracking_id == null){
                    $validator_data['nid_file'] = 'required|mimes:pdf,jpeg,png|max:2048';
                }else{
                    $validator_data['nid_file'] = 'mimes:pdf,jpeg,png|max:2048';
                }
                return $validator_data;
            }
            elseif($nid_size==17 || $nid_size==10){
                if(!$this->isDuplicateNationalId($nid, $tracking_id)){
                    $validator_data['nid'] = 'required|unique:certificates,national_id';
                    $validator_data['nid_file'] = 'required|mimes:pdf,jpeg,png|max:2048';
                    return $validator_data;
                }else{
                    if($tracking_id != "null" || $tracking_id != null){
                        $validator_data['nid_file'] = 'mimes:pdf,jpeg,png';
                    }else{
                        $validator_data['nid_file'] = 'required|mimes:pdf,jpeg,png|max:2048';
                    }
                    return $validator_data;
                }
            }
        }
        return $validator_data;
    }
    public function isDuplicateNationalId($national_id, $tracking_id){
        if($tracking_id=="null" || $tracking_id==null){
            $certificate = Certificate::whereNationalId($national_id)->whereStatus('generate-certificate')->orderBy('created_at', 'desc')->first();
        }else{
            $certificate = Certificate::whereNationalId($national_id)->whereStatus('generate-certificate')->where('tracking_id', '!=', $tracking_id)->orderBy('created_at', 'desc')->first();
        }
        if($certificate){
            return false;
        }
        return true;
    }

    /*
    *
    */
    public function formValidationConstraints($request){
        $validator_data = [
            'type'           => 'required',
            'marital_status' => 'required',
            'birth_date'     => 'required|before:tomorrow|date_format:"d/m/Y"',
            'name'           => 'required|max:255',
            'father'         => 'required|max:255',
            'mother'         => 'required|max:255',
            'name_bangla'    => 'required|max:255',
            'father_bangla'  => 'required|max:255',
            'mother_bangla'  => 'required|max:255',
            'gender'         => 'required',
            'mobile'         => 'required|min:11|max:11',
            'email'          => 'nullable|email|max:255',
            'village'        => 'required|max:255',
            'village_bangla' => 'required|max:255',
            'ward'           => 'required|not_in:0',
            'union'          => 'required|not_in:0',
            'post'           => 'required|not_in:0',
            'upazila'        => 'required|not_in:0',
            'nid'            => 'nullable',
            'nid_file'       => 'nullable|mimes:pdf,jpeg,png|max:2048',
        ];

        if($request->tracking_id == "null"){
            $validator_data['picture']        = 'required|mimes:jpeg,bmp,png|max:2048';
            $validator_data['birth_file']     = 'required|mimes:pdf,jpeg,png|max:2048';
            $validator_data['chairman_mayor'] = 'required|mimes:pdf,jpeg,png|max:2048';
        }
        else{
            if($request->session()->has('request_edit_certificate_params')){
                $session = $request->session()->get('request_edit_certificate_params');
                $certificate = $session['certificate'];
                if($certificate){
                    if($request->hasFile('picture')){
                        $validator_data['picture'] = 'required|mimes:jpeg,bmp,png|max:2048';
                    }
                    if($request->hasFile('birth_file')){
                        $validator_data['birth_file'] = 'required|mimes:pdf,jpeg,png|max:2048';
                    }
                    if($request->hasFile('nid_file')){
                        $validator_data['nid_file'] = 'required|mimes:pdf,jpeg,png|max:2048';
                    }
                    if($request->hasFile('chairman_mayor')){
                        $validator_data['chairman_mayor'] = 'required|mimes:pdf,jpeg,png|max:2048';
                    }
                }
            }
        }
        $birth_certificate_no_validator_data = $this->validateBirthCertificateNumber($request->birth_reg_no, $request->tracking_id);
        if($birth_certificate_no_validator_data){
          $validator_data = array_merge($validator_data, $birth_certificate_no_validator_data);
        }
        $nid_validator_data = $this->validateNationalId($request->nid, $request->tracking_id);
        if($nid_validator_data){
            $validator_data = array_merge($validator_data, $nid_validator_data);
        }
        if($request->input('type')=='tribal'){
            $validator_data['tribal'] = 'required|not_in:0';
        }
        if($request->input('gender')=='female' && $request->input('marital_status')=='married'){
            $validator_data['husband_bangla'] = 'required|max:255';
            $validator_data['husband'] = 'required|max:255';
        }
        return $validator_data;
    }

    public function getFormParams($certificate=null){
        $project_id = session()->get('project_id');
        $district_id = session()->get('district_id');
        if($project_id) {
            $offices = [];
            $postoffices = [];
            $subdistricts = [];
            $tribals = [];

            $district = District::find($district_id);
            $tribals_arr = Tribal::all();
            $project_url = rtrim(Project::find($project_id)->url, '/');

            if(isset($district)) {
                foreach ($district->offices as $key => $office) {
                    if (\App::isLocale('bn')) {
                        $office->name = $office->name_bangla;
                    }
                    $offices[] = $office;
                }
            }
            foreach ($tribals_arr as $tribal) {
                if (\App::isLocale('bn')) {
                    $tribal->name = $tribal->name_bangla;
                }
                $tribals[] = $tribal;
            }
            if(isset($district->subdistricts)) {
                foreach ($district->subdistricts as $key => $subdistrict) {
                    if (\App::isLocale('bn')) {
                        $subdistrict->name = $subdistrict->name_bangla;
                    }
                    $subdistricts[] = $subdistrict;
                }
            }
            if($certificate){
                $sub_district = Subdistrict::find($certificate->subdistrict_id);
                $union = Union::find($certificate->union_id);
                if(isset($district->postoffices)) {
                    foreach ($district->postoffices as $key => $postoffice) {
                        if (\App::isLocale('bn')) {
                            $postoffice->name = $postoffice->name_bangla.", ".$postoffice->code_bangla;
                        }else{
                            $postoffice->name = $postoffice->name.", ".$postoffice->code;
                        }
                        $postoffices[] = $postoffice;
                    }
                }
                if($union){
                    $count = $union->ward_count;
                    for($i=1;$i<=$count;$i++) {
                        if (\App::isLocale('bn')) {
                            $ward['id'] = $i;
                            $ward['name'] = $this->numberBanglaConversion($i)." নং ওয়ার্ড ";
                        }else {
                            $ward['id'] = $i;
                            $ward['name'] = "Ward no : " .$i;
                        }
                        $wards[] = $ward;
                    }
                }
            }

            $params = [
                'project_url'   => isset($project_url) ? $project_url:rtrim(getenv('ADMIN_URL'),'/'),
                'district'      => $district,
                'sub_district'  => $certificate ? $sub_district:null,
                'subdistricts'  => $subdistricts,
                'postoffices'   => $certificate ? $postoffices:null,
                'tribals'       => $tribals,
                'wards'         => $certificate ? $wards:null,
                'lang'          => \App::getLocale(),
                'certificate'   => $certificate ? $certificate:new Certificate,
            ];
            return $params;
        }
    }
    public function numberBanglaConversion($number){
        $bn = array("১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০");
        $en = array("1", "2", "3", "4", "5", "6", "7", "8", "9", "0");
        return str_replace($en, $bn, $number);
    }
}
