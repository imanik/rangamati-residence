<?php

namespace App\Http\Components;

use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\LabelAlignment;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Response\QrCodeResponse;

class QRCodeHelper{
    function getQRCode($input){
        if(is_string($input)){
            $qrCode = new QrCode($input);
            $qrCode->setSize(65);
            $qrCode->setWriterByName('png');
            $qrCode->setMargin(5);
            $qrCode->setEncoding('UTF-8');
            header('Content-Type: '.$qrCode->getContentType());
            return $qrCode->writeString();
        }
    }
}
