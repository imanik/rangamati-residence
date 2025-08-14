@extends('layouts.master')

@section('title', __('titles.lost.title'))



@section('page_style_plugin')
<!-- BEGIN: PAGE STYLES -->
<link href="/assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/bootstrap-fileinput/bootstrap-fileinput.css" rel="stylesheet" type="text/css" />
<!-- END: PAGE STYLES -->
@endsection

@section('page_style')
@endsection

@section('content')

<!-- <div class="c-layout-breadcrumbs-1 c-bgimage c-subtitle c-fonts-uppercase c-fonts-bold c-bg-img-center" style="background-image: url(/assets/base/img/content/backgrounds/bg-9.jpg)">
    <div class="container">
        <div class="c-content-title-1">
            <h3 class="c-center c-font-uppercase c-font-bold">@lang('titles.lost.title')</h3>
            <div class="c-line-center c-theme-bg"></div>
            <p class="c-center">@lang('titles.lost.subtitle')</p>
        </div>
    </div>
</div> -->

<!-- BEGIN: PAGE CONTENT -->
<div class="c-content-box c-size-md c-bg-grey">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="c-content-panel">
                    <div class="c-body">
                        <form class="form-horizontal" id="ajaxForm">
                            {{ csrf_field() }}
                            {{ ajax_action(route('lost_store')) }}
                            {{ ajax_method("post") }}

                            <div class="row">
                                <div class="col-md-10">
                                    <div class="form-group has-error-lostcertificate_checkby">
                                        <label class="col-md-4 control-label">@lang('form.lostcertificate_checkby.label') *</label>
                                        <div class="col-md-8">
                                            <div class="c-radio-inline">
                                                <div class="c-radio">
                                                    <input type="radio" class="c-radio" id="inputLostCertificateCheckByCertificate" name="lostcertificate_checkby" value="certificate_no">
                                                    <label for="inputLostCertificateCheckByCertificate">
                                                        <span></span>
                                                        <span class="check"></span>
                                                        <span class="box"></span>
                                                        @lang('form.lostcertificate_checkby.certificate_no')
                                                    </label>
                                                </div>
                                                <div class="c-radio">
                                                    <input type="radio" class="c-radio" id="inputLostCertificateCheckByBirthId" name="lostcertificate_checkby" value="birth_reg_no">
                                                    <label for="inputLostCertificateCheckByBirthId">
                                                        <span></span>
                                                        <span class="check"></span>
                                                        <span class="box"></span>
                                                        @lang('form.lostcertificate_checkby.birth_reg_no')
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group has-error-certificate_number show">
                                        <label class="col-md-4 control-label">@lang('form.certificate_number.label') *</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.certificate_number.placeholder')" name="certificate_number">
                                        </div>
                                    </div>
                                    <div class="form-group has-error-birth_reg_no hide">
                                        <label class="col-md-4 control-label">@lang('form.birth_reg_no.label') *</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.birth_reg_no.placeholder')" name="birth_reg_no">
                                        </div>
                                    </div>
                                    <div class="form-group has-error-gd_file">
                                        <label class="col-md-4 control-label">@lang('form.lost.label')</label>
                                        <div class="col-md-8">
                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                <div class="input-group input-large">
                                                    <div class="form-control c-square c-theme uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                                        <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                                        <span class="fileinput-filename"> </span>
                                                    </div>
                                                    <span class="input-group-addon btn default btn-file">
                                                        <span class="fileinput-new"> @lang('form.lost.select') </span>
                                                        <span class="fileinput-exists"> @lang('form.lost.change') </span>
                                                        <input type="file" name="gd_file">
                                                    </span>
                                                    <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> @lang('form.lost.remove') </a>
                                                </div>
                                                <!-- <span class="help-block"> @lang('form.chairman_mayor.help') </span> -->
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-10">


                                    <div class="form-group has-error-nid">
                                        <label class="col-md-4 control-label">@lang('form.nid.label')</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.nid.placeholder')" name="nid">
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-10">
                                    <div class="form-group c-margin-t-40">
                                        <div class="col-sm-offset-5 col-md-7">
                                            <button type="submit" class="btn c-theme-btn c-btn-square c-btn-uppercase c-btn-bold">@lang('form.submit')</button>
                                            <a href="/" class="btn btn-default c-btn-square c-btn-uppercase c-btn-bold">@lang('form.cancel')</a>
                                        </div>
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
@endsection

@section('page_script')
<script>
$(document).ready(function() {
    App.init(); // init core
    $('input:radio[name="lostcertificate_checkby"][value="certificate_no"]').prop('checked', true);
    $(".has-error-certificate_no").addClass("show");
    $(".has-error-birth_reg_no").addClass("hide");
});
</script>
<!-- END: THEME SCRIPTS -->

<!-- BEGIN: PAGE SCRIPTS -->
<script src="/assets/plugins/moment.min.js" type="text/javascript"></script>
<script src="/assets/plugins/bootstrap-daterangepicker/daterangepicker.min.js" type="text/javascript"></script>
<script src="/assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js" type="text/javascript"></script>
<script src="/assets/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js" type="text/javascript"></script>
<script src="/assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js" type="text/javascript"></script>
<script src="/assets/plugins/bootstrap-fileinput/bootstrap-fileinput.js" type="text/javascript"></script>
<script src="/assets/demos/default/js/scripts/pages/datepicker.js" type="text/javascript"></script>
<!-- END: PAGE SCRIPTS -->
<script>
$(".c-radio").on("change", function(){
var lostcertificate_checkby = $("input[name=lostcertificate_checkby]:checked").val();

if(lostcertificate_checkby == "birth_reg_no") {
    if($(".has-error-birth_reg_no").hasClass("hide")) {
        $(".has-error-birth_reg_no").removeClass("hide");
        $(".has-error-birth_reg_no").addClass("show");
    }
    if($(".has-error-certificate_number").hasClass("show")) {
        $(".has-error-certificate_number").removeClass("show");
        $(".has-error-certificate_number").addClass("hide");
    }
}else{
    if(!$(".has-error-birth_reg_no").hasClass("hide")) {
        $(".has-error-birth_reg_no").addClass("hide");
    }else{
        $(".has-error-birth_reg_no").removeClass("show");
        $(".has-error-birth_reg_no").addClass("hide");
    }
    if(!$(".has-error-certificate_number").hasClass("show")) {
        $(".has-error-certificate_number").addClass("show");
    }
}
});
</script>
</script>
@endsection
