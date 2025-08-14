@extends('layouts.master')

@section('title', __('titles.verify.title'))

@section('page_style_plugin')
<!-- BEGIN: PAGE STYLES -->
<link href="/assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/bootstrap-fileinput/bootstrap-fileinput.css" rel="stylesheet" type="text/css" />
<link href="/css/profile.css" rel="stylesheet" type="text/css" />
<!-- END: PAGE STYLES -->
@endsection

@section('page_style')
@endsection

@section('content')


<!-- BEGIN: PAGE CONTENT -->
<div class="c-content-box c-size-md c-bg-grey c-no-padding">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="c-content-title-1 c-top-padding">
                    <h3 class="c-center c-font-uppercase c-font-bold c-justify"> @lang('menu.verification') </h3>
                </div>
                <div class="c-content-panel c-bg-white">
                    <div class="c-body">
                            <div class="certificate-preview"></div>
                            <form class="form-horizontal" id="ajaxForm">
                                {{ csrf_field() }}
                                {{ ajax_action(route('verify_store')) }}
                                {{ ajax_method("post") }}
                                {{ ajax_success("successVerificationForm") }}
                                <div class="row">
                                    <div class="form-group has-error-name">
                                        <label class="col-md-4 control-label">@lang('form.verify.verifiers_name')</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.verify.verifiers_name')" name="name" value="{{$name}}">
                                        </div>
                                    </div>
                                    <div class="form-group has-error-address">
                                        <label class="col-md-4 control-label">@lang('form.verify.verifiers_address')</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.verify.verifiers_address')" name="address" value="{{$address}}">
                                        </div>
                                    </div>
                                    <div class="form-group has-error-certificate_no">
                                        <label class="col-md-4 control-label">@lang('form.certificate_no.label')</label>
                                        <div class="col-md-4">
                                            <input type="text" id="certificate_no" class="form-control c-square c-theme" placeholder="@lang('form.verify.placeholder')" name="certificate_no">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group">
                                        <div class="col-md-offset-4 col-md-4">
                                            <button  type="submit" class="btn c-theme-btn c-btn-square c-btn-uppercase c-btn-bold c-btn-submit">@lang('form.submit')</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- END: PAGE CONTENT -->

    @endsection

    @section('page_script_plugin')
    <script src="/assets/plugins/cubeportfolio/js/jquery.cubeportfolio.min.js" type="text/javascript"></script>
    <script src="/assets/plugins/counterup/jquery.counterup.min.js" type="text/javascript"></script>
    <script src="/assets/plugins/counterup/jquery.waypoints.min.js" type="text/javascript"></script>
    <script src="/assets/plugins/fancybox/jquery.fancybox.pack.js" type="text/javascript"></script>
    <script src="/assets/plugins/slider-for-bootstrap/js/bootstrap-slider.js" type="text/javascript"></script>
    <script src="/assets/plugins/moment.min.js" type="text/javascript"></script>
    @endsection

    @section('page_script')

    <script>
    $(document).ready(function() {
        App.init(); // init core
    });

    function successVerificationForm(response) {
        $('.c-body .certificate-preview').html("");
        $(".form-group").removeClass("has-error").children("div").children(".help-block").remove();
        if (response.success) {
            appAlert(response.message, 'success');

            var certificate = response.data['info'];
            var project_url = response.data['project_url'];
            let domHtml = `
            <div class="row">
            <div class="col-md-6 col-md-offset-3">
            <div class="alert alert-info">
            <div class="row">
            <div class="profile-userpic col-md-5">
            <img src="` + project_url + `/storage/images/thumbnail/` + certificate['picture'] + `" alt="image" style="height:180px;width:150px;">
            </div>
            <div class="col-md-7">
            <div class="profile-usertitle">
                <div class="profile-usertitle-name text-left">` + certificate['name'] + `</div>
                <div class="profile-usertitle-job text-left">Father Name: ` + certificate['father_name'] + ` </div>
                <div class="profile-usertitle-job text-left">Mother Name: ` + certificate['mother_name'] + ` </div>
                <div class="profile-usertitle-job text-left">Date Of Birth: ` + certificate['date_of_birth'] + ` </div>
                <div class="profile-usertitle-job text-left">Upazila: ` + certificate['subdistrict_id'] + ` </div>
                <div class="profile-usertitle-job text-left">Village: ` + certificate['village'] + ` </div>
            </div>
            </div>
            </div>
            </div>
            </div>
            </div>
            `;




            $('.c-body .certificate-preview').html(domHtml);
        } else if (response.validation) {
            validationCheck(response);
        } else {
            appAlert(response.message, 'danger');
        }
    }

</script>

@endsection
