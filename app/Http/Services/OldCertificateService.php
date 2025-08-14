<?php

namespace App\Http\Services;

use App\OldCertificate;

class OldCertificateService{
  public function store($certificate){
    $old_certificate = new OldCertificate();
    $old_certificate->certificate_id = $certificate->id;
    $old_certificate->project_id = $certificate->project_id;
    $old_certificate->district_id = $certificate->district_id;
    $old_certificate->subdistrict_id = $certificate->subdistrict_id;
    $old_certificate->post_office_id = $certificate->post_office_id;
    $old_certificate->union_id = $certificate->union_id;
    $old_certificate->ward_id = $certificate->ward_id;
    $old_certificate->office_id = $certificate->office_id;
    $old_certificate->tracking_id = $certificate->tracking_id;
    $old_certificate->number = $certificate->number;
    $old_certificate->slug = $certificate->slug;
    $old_certificate->lang = $certificate->lang;
    $old_certificate->name = $certificate->name;
    $old_certificate->name_bangla = $certificate->name_bangla;
    $old_certificate->type = $certificate->type;
    $old_certificate->tribal_id = $certificate->tribal_id;
    $old_certificate->date_of_birth = $certificate->date_of_birth;
    $old_certificate->marital_status = $certificate->marital_status;
    $old_certificate->father_name = $certificate->father_name;
    $old_certificate->father_name_bangla = $certificate->father_name_bangla;
    $old_certificate->mother_name = $certificate->mother_name;
    $old_certificate->mother_name_bangla = $certificate->mother_name_bangla;
    $old_certificate->husband_name = $certificate->husband_name;
    $old_certificate->husband_name_bangla = $certificate->husband_name_bangla;
    $old_certificate->gaurdian_choice = $certificate->gaurdian_choice;
    $old_certificate->gender = $certificate->gender;
    $old_certificate->village = $certificate->village;
    $old_certificate->village_bangla = $certificate->village_bangla;
    $old_certificate->postcode = $certificate->postcode;
    $old_certificate->email = $certificate->email;
    $old_certificate->mobile = $certificate->mobile;
    $old_certificate->picture = $certificate->picture;
    $old_certificate->birth_certificate_no = $certificate->birth_certificate_no;
    $old_certificate->national_id = $certificate->national_id;
    $old_certificate->birth_certificate_file = $certificate->birth_certificate_file;
    $old_certificate->national_id_file = $certificate->national_id_file;
    $old_certificate->national_id_file = $certificate->national_id_file;
    $old_certificate->chairman_certificate_file = $certificate->chairman_certificate_file;
    $old_certificate->certificate_path = $certificate->certificate_path;
    $old_certificate->status = $certificate->status;
    $old_certificate->deleted_at = $certificate->deleted_at;
    if($old_certificate->save()){
      return true;
    }else{
      return false;
    }
  }
}
