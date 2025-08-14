<?php

Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@home')->name('home');
Route::get('/faq', 'HomeController@faq')->name('faq');
Route::get('/about-service', 'HomeController@aboutService')->name('about_service');
Route::get('/contact', 'HomeController@contact')->name('contact');
Route::post('/contact/store', 'HomeController@contactStore')->name('contact_store');

Route::post('/lang', 'HomeController@lang')->name('lang');

Route::get('/apply', 'CertificateController@applyForm')->name('apply');
Route::post('/apply/validate', 'CertificateController@validateForm')->name('apply_validate');
Route::post('/apply/store', 'CertificateController@applyStore')->name('apply_store');
Route::get('/apply/success', 'CertificateController@applySuccess')->name('apply_success');

Route::get('/certificate/edit', 'CertificateCorrectionController@certificateEditRequest')->name('certificate_edit_request');
Route::post('/certificate/edit', 'CertificateCorrectionController@edit')->name('certificate_edit');
Route::get('/certificate/edit/request', 'CertificateCorrectionController@editPageLoad')->name('certificate_edit_page');
Route::post('/certificate/update/', 'CertificateCorrectionController@update')->name('certificate_update');
Route::get('/certificate/success', 'CertificateCorrectionController@editSuccess')->name('edit_success');

// Route::get('/lost', 'CertificateLostController@lostForm')->name('lost');
// Route::post('/lost/store', 'CertificateLostController@lostStore')->name('lost_store');

Route::get('/check', 'CheckController@checkForm')->name('check');
Route::post('/check/store', 'CheckController@checkStore')->name('check_store');

Route::get('/location', 'LocationController@locationForm')->name('location');
Route::post('/location/store', 'LocationController@locationStore')->name('location_store');

Route::get('/download', 'DownloadController@downloadForm')->name('download');
Route::post('/download/store', 'DownloadController@downloadStore')->name('download_store');

Route::get('/forget-tracking', 'ForgetTrackingIDController@forget_trackingForm')->name('forget_tracking');
Route::post('/forget-tracking/store', 'ForgetTrackingIDController@forget_trackingStore')->name('forget_tracking_store');
Route::get('/forget-tracking/success', 'ForgetTrackingIDController@forgetSuccess')->name('forget_success');

Route::get('/verification', 'VerificationController@verificationForm')->name('verify');
Route::post('/verification/store', 'VerificationController@verificationStore')->name('verify_store');

Route::post('/tribals', 'OtherController@tribals')->name('tribals_load');
Route::post('/subdistricts/unions', 'OtherController@unions')->name('subdistrict_unions_load');
Route::post('/subdistricts/postoffices', 'OtherController@postoffices')->name('subdistrict_postoffices_load');
Route::post('/unions/wards', 'OtherController@wards')->name('union_wards_load');
Route::post('/postoffices/postcodes', 'OtherController@postcodes')->name('postoffice_postcodes_load');
