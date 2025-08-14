@extends('layouts.master')

@section('title', __('titles.check.title'))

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


<!-- BEGIN: PAGE CONTENT -->
<div class="c-content-box c-size-md c-bg-grey c-no-padding">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="c-content-title-1 c-top-padding">
                    <h3 class="c-center c-font-uppercase c-font-bold c-justify"> @lang('menu.certificates.forget') </h3>
                </div>
                <div class="c-content-panel c-bg-white">
                    <div class="c-body">
                        <form class="form-horizontal" id="ajaxForm">
                            <input type="hidden" name="type" value="tracking_id" >
                            {{ csrf_field() }}
                            {{ ajax_action(route('forget_tracking_store')) }}
                            {{ ajax_method("post") }}

                            <div class="row">
                                <div class="col-md-offset-3 col-md-6 ">
                                    <div class="form-group has-error-select_option">
                                            <label class="col-md-4 control-label">@lang('form.forget_tracking.option')</label>
                                        <div class="col-md-8">
                                            <div class="c-radio-inline">
                                                <div class="c-radio">
                                                    <input type="radio" class="c-radio select-option" id="inputSelectionNID" name="select_option" checked="checked" value="nid">
                                                    <label for="inputSelectionNID">
                                                        <span></span>
                                                        <span class="check"></span>
                                                        <span class="box"></span>
                                                        @lang('form.forget_tracking.nid')
                                                    </label>
                                                </div>
                                                <div class="c-radio">
                                                    <input type="radio" class="c-radio select-option" id="inputSelectionBirthID" name="select_option" value="birth_id">
                                                    <label for="inputSelectionBirthID">
                                                        <span></span>
                                                        <span class="check"></span>
                                                        <span class="box"></span>
                                                        @lang('form.forget_tracking.birth_id')
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- NID -->
                            <div class="row">
                                <div class="col-md-offset-3 col-md-6 ">
                                    <div class="form-group has-error-nid">
                                        <label class="col-md-4 control-label">@lang('form.forget_tracking.nid') *</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.forget_tracking.nid')" name="nid">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Birth Id -->
                            <div class="row">
                                <div class="col-md-offset-3 col-md-6 ">
                                    <div class="form-group has-error-birth_id hide">
                                        <label class="col-md-4 control-label">@lang('form.forget_tracking.birth_id') *</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.forget_tracking.birth_id')" name="birth_id">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Mobile -->
                            <div class="row">
                                <div class="col-md-offset-3 col-md-6 ">
                                    <div class="form-group has-error-mobile">
                                        <label class="col-md-4 control-label">@lang('form.forget_tracking.mobile_label') *</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.forget_tracking.mobile_placeholder')" name="mobile">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="row">
                                <div class="col-md-offset-3 col-md-6 ">
                                    <div class="form-group has-error-email">
                                        <label class="col-md-4 control-label">@lang('form.forget_tracking.email_label') </label>
                                        <div class="col-md-8">
                                            <input type="email" class="form-control c-square c-theme" placeholder="@lang('form.forget_tracking.email_placeholder')" name="email">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ? -->
                            <div class="bs-example-modal-lg">

                            </div>

                            <!-- Submit, Cancel -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group c-margin-t-40">
                                        <div class="col-sm-offset-5 col-md-7">
                                            <button type="form-submit" class="btn c-theme-btn c-btn-square c-btn-uppercase c-btn-bold">@lang('form.submit')</button>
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
$(".select-option").on("change", function () {
    var select_option = $(".select-option[name='select_option']:checked").val();

    if(select_option == "nid") {
        $(".has-error-nid").removeClass("hide");
        $(".has-error-birth_id").addClass("hide");
    }else {
        $(".has-error-nid").addClass("hide");
        $(".has-error-birth_id").removeClass("hide");
    }
});
</script>
@endsection
