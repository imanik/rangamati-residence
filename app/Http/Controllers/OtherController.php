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

class OtherController extends Controller
{
    public function tribals(Request $request) {
        $id = isset($request->id) ? $request->id : "";
        $tribals_arr = Tribal::whereTribalId($id)->get();

        if($tribals_arr){
            foreach ($tribals_arr as $key => $tribal) {
                if (\App::isLocale('bn')) {
                    $tribal->name = $tribal->name_bangla;
                }
                $tribals[] = $tribal;
            }
            $this->success();
            $this->message = "Tribal records found!";
            $this->data = $tribals;
        }
        return $this->output();
    }

    public function unions(Request $request) {
        $id = isset($request->id) ? $request->id : "";
        $unions_arr = Union::whereSubdistrictId($id)->get();
        $unions = [];
        if($unions_arr){
            foreach ($unions_arr as $key => $union) {
                if (\App::isLocale('bn')) {
                    $union->name = $union->name_bangla;
                }
                $unions[] = $union;
            }
            $this->success();
            $this->message = "Union records found!";
            $this->data = $unions;
        }
        return $this->output();
    }

    public function postoffices(Request $request) {
        $id = isset($request->id) ? $request->id : "";//dd($request->id);
        $postoffices_arr = Postoffice::whereSubdistrictId($id)->get();
        if($postoffices_arr){
            $postoffices = [];
            foreach ($postoffices_arr as $key => $postoffice) {
                if (\App::isLocale('bn')) {
                    $postoffice->name = $postoffice->name_bangla." - ".$postoffice->code_bangla;
                }else{
                    $postoffice->name = $postoffice->name." - ".$postoffice->code;
                }
                $postoffices[] = $postoffice;
            }
            $this->success();
            $this->message = "Postoffices records found!";
            $this->data = $postoffices;
        }
        return $this->output();
    }

    public function postcodes(Request $request) {
        $id = isset($request->id) ? $request->id : "";//dd($request->id);
        $postcodes_arr = Postcode::wherePostofficeId($id)->get();
        if($postcodes_arr){
            $postcodes = [];
            foreach ($postcodes_arr as $key => $postcode) {
                if (\App::isLocale('bn')) {
                    $postcode->name = $postcode->code_bangla;
                }else{
                    $postcode->name = $postcode->code;
                }
                $postcodes[] = $postcode;
            }
            $this->success();
            $this->message = "Postcodes records found!";
            $this->data = $postcodes;
        }
        return $this->output();
    }

    public function wards(Request $request) {
        $id = isset($request->id) ? $request->id : "";
        $union = Union::find($id);
        $wards = [];

        if($union){
            $count = $union->ward_count;
            for($i=1;$i<=$count;$i++) {
                if (\App::isLocale('bn')) {
                    $ward['id'] = $i;
                    $ward['name'] = $this->convertToBanglaNumber($i)." নং ওয়ার্ড ";
                }else {
                    $ward['id'] = $i;
                    $ward['name'] = "Ward no : " .$i;
                }
                $wards[] = $ward;
            }
            $this->success();
            $this->message = "ward records found!";
            $this->data = $wards;
        }
        return $this->output();
    }

}
