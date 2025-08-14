<?php

return [

    'header' => [
        'all' => 'All',
        'new' => 'New Certificate',
        'download' => 'Download Certificate',
        'verify' => 'Certificate Verification'
    ],

    'new_certificate' =>[
        'qone' => [
            'ques'=>'Which Documents do I need for applying for new certificate?',
            'ans'=>" You will need you picture, Copy of Birth Certificate, Birth Certificate Number and copy of Chairman's / Mayor's Certificate",
        ],
        'qtwo' => [
            'ques'=>'My age is not yet 18, can I apply for permanant residence certificate?',
            'ans'=>'Yes You can, But you have to have other documents for application',
        ],
        'qthree' => [
            'ques'=>'What should I do after applying for new certificate?',
            'ans'=> " You will be given a tracking id after successful registration. You can view your certificate's status via your tracking id. Wait until your certificate is being approved" ,
        ],

    ],

    'certificate_download' =>[
        'qone' => [
            'ques'=>'How can I download my certificate?',
            'ans'=>' After applicaion, check the current status of your certificate via your tracking id. If your certificate is approved then click Download option to download the certificate',
        ],
    ],

    'certificate_verification' =>[
        'qone' => [
            'ques'=>'What is verification process ?',
            'ans'=>'Certificate verification process is verifying ones certificate to check the authentication of a resident.',
        ],
        'qtwo' => [
            'ques'=>' What is needed for verifying certificate?',
            'ans'=>' The person who are going to verify the certificate, his name, address and the certificate number of the person whom certificate will be verified',
        ],

    ],

];
