<?php

namespace App\Http\Components;
use Image;
use File;
use Illuminate\Support\Facades\Storage;


trait FileHandle {

    /*
     * save file in Storage
     */
    public function saveInStorage($file, $folder){
        $fileName = time().'.'.$file->getClientOriginalExtension();
        $fl = Image::make($file->getRealPath());
        $fl->resize(120, 120, function ($constraint) {
            $constraint->aspectRatio();
        });
        $fl->stream();

        Storage::disk('local')->put('public/'.$folder.'//thumbnail//'.$fileName, $fl, 'public');
        $f2 = Image::make($file->getRealPath());
        $f2->resize(400, 400, function ($constraint) {
            $constraint->aspectRatio();
        });
        $f2->stream();
        Storage::disk('local')->put('public/'.$folder.'//original//'.$fileName, $f2, 'public');

        return $fileName;
    }
    /*
     * Certificate Status Conversion
     */
    public function getCertificateStatus($status,$lang){
        $certificate_status = "";
        if($status){
            if($lang=="en"){
                switch($status){
                    case "verification-on-going":
                        $certificate_status = "Verification On Going";
                        break;
                    case "verification-done-approved":
                        $certificate_status = "Verification On Going";
                        break;
                    case "verification-done-not-approved":
                        $certificate_status = "Verification On Going";
                        break;
                    case "not-approved":
                        $certificate_status = "Not Approved";
                        break;
                    case "ready-to-collect":
                        $certificate_status = "Verification On Going";
                        break;
                    case "generate-certificate":
                        $certificate_status = "Ready To Collect";
                        break;
                    case "oa-verification-done-approved":
                        $certificate_status = "Verification On Going";
                        break;
                    case "oa-verification-done-not-approved":
                        $certificate_status = "Verification On Going";
                        break;
                    case "oa-sent-to-uno-for-verification":
                        $certificate_status = "Verification On Going";
                        break;
                    case "sent-to-uno-for-verification":
                        $certificate_status = "Verification On Going";
                        break;
                    case "uno-verification-done-approved":
                        $certificate_status = "Verification On Going";
                        break;
                    case "uno-verification-done-not-approved":
                        $certificate_status = "Verification On Going";
                        break;
                }
            }
            else{
                switch($status){
                    case "verification-on-going":
                        $certificate_status = "যাচাইকরণ চলছে";
                        break;
                    case "verification-done-approved":
                        //$certificate_status = "যাচাই সমাপ্ত এবং অনুমোদিত";
                        $certificate_status = "যাচাইকরণ চলছে";
                        break;
                    case "verification-done-not-approved":
                        //$certificate_status = "যাচাইকরণ সম্পন্ন এবং অনুমোদিত না";
                        $certificate_status = "যাচাইকরণ চলছে";
                        break;
                    case "not-approved":
                        $certificate_status = "অনুমোদিত না";
                        break;
                    case "ready-to-collect":
                        $certificate_status = "যাচাইকরণ চলছে";
                        break;
                    case "generate-certificate":
                        $certificate_status = "সংগ্রহ করার জন্য প্রস্তুত";
                        break;
                    case "oa-verification-done-approved":
                        $certificate_status = "যাচাইকরণ চলছে";
                        break;
                    case "oa-verification-done-not-approved":
                        $certificate_status = "যাচাইকরণ চলছে";
                        break;
                    case "oa-sent-to-uno-for-verification":
                        $certificate_status = "যাচাইকরণ চলছে";
                        break;
                    case "sent-to-uno-for-verification":
                        $certificate_status = "যাচাইকরণ চলছে";
                        break;
                    case "uno-verification-done-approved":
                        $certificate_status = "যাচাইকরণ চলছে";
                        break;
                    case "uno-verification-done-not-approved":
                        $certificate_status = "যাচাইকরণ চলছে";
                        break;
                }
            }
        }
        return $certificate_status;
    }

    public function random_str($length, $keyspace = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz') {
        $str = '';
        $max = mb_strlen($keyspace, '8bit') - 1;
        for ($i = 0; $i < $length; ++$i) {
            $str .= $keyspace[random_int(0, $max)];
        }
        return $str;
    }

    public function numberEnglishConversion($number){
        $bn = array("১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০");
        $en = array("1", "2", "3", "4", "5", "6", "7", "8", "9", "0");

        return str_replace($bn, $en, $number);
    }

    public function numberBanglaConversion($number){
        $bn = array("১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০");
        $en = array("1", "2", "3", "4", "5", "6", "7", "8", "9", "0");
        return str_replace($en, $bn, $number);
    }

    public function convertToBanglaNumber($number){
        $number = "".$number;
        $num = "";
        for($i=0;$i<strlen($number);$i++){
            $num .= $this->convertToBangalDigit($this->char_at($number, $i));
        }
        return $num;
    }
    public function char_at($str, $pos)
    {
        return $str{$pos};
    }
    public function convertToBangalDigit($digit){
        $d;
        switch($digit) {
            case "0":
            $d = '০';
            break;
            case "1":
            $d = '১';
            break;
            case "2":
            $d = '২';
            break;
            case "3":
            $d = '৩';
            break;
            case "4":
            $d = '৪';
            break;
            case "5":
            $d = '৫';
            break;
            case "6":
            $d = '৬';
            break;
            case "7":
            $d = '৭';
            break;
            case "8":
            $d = '৮';
            break;
            case "9":
            $d = '৯';
            break;
            default:
            $d = '০';
        }
        return $d;
    }

    /*
     * save itinerary file in Storage
     * mimes: jpg,jpeg,pdf
     */
    public function storePdfInStorage($file,$folder){
        if($file){
            $fileName = time().'.'.$file->getClientOriginalExtension();
            Storage::putFileAs('public/'.$folder.'//original/', $file, $fileName);
            Storage::putFileAs('public/'.$folder.'//thumbnail/', $file, $fileName);
            return $fileName;
        }else{
            return "";
        }
    }

    public function checkFileExtension($file){
      $extensions = ["jpg","jpeg","png","bmp","gif","pdf"];
      if(in_array($file->getClientOriginalExtension(),$extensions)){
        return $file->getClientOriginalExtension();
      }
      return "";
    }

    public function uploadFiles($file,$folder){
      $filename = "";
      if($this->checkFileExtension($file)!=""){
        if($this->checkFileExtension($file)=="pdf"){
          $filename = $this->storePdfInStorage($file,$folder);
        }else{
          $filename = $this->saveInStorage($file,$folder);
        }
      }
      return $filename;
    }

}
