@extends('layouts.master')

@section('title', __('titles.contact.title'))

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
                    <h3 class="c-center c-font-uppercase c-font-bold c-justify"> @lang('menu.contact') </h3>
                </div>
                <div class="c-content-panel c-bg-white">
                    <div class="c-body">
                        <form class="form-horizontal" id="ajaxForm">
                            {{ csrf_field() }}
                            {{ ajax_action(route('contact_store')) }}
                            {{ ajax_method("post") }}

                            <!-- Name -->
                            <div class="row">
                                <div class="col-md-offset-3 col-md-6 ">
                                    <div class="form-group has-error-name">
                                        <label class="col-md-4 control-label">@lang('form.contact_name.label')</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.contact_name.label')" name="name">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="row">
                                <div class="col-md-offset-3 col-md-6 ">
                                    <div class="form-group has-error-email">
                                        <label class="col-md-4 control-label">@lang('form.email.label')</label>
                                        <div class="col-md-8">
                                            <input type="email" class="form-control c-square c-theme" placeholder="@lang('form.email.label')" name="email">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Mobile -->
                            <div class="row">
                                <div class="col-md-offset-3 col-md-6 ">
                                    <div class="form-group has-error-mobile">
                                        <label class="col-md-4 control-label">@lang('form.mobile.label')</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.mobile.placeholder')" name="phone">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Subject -->
                            <div class="row">
                                <div class="col-md-offset-3 col-md-6 ">
                                    <div class="form-group has-error-subject">
                                        <label class="col-md-4 control-label">@lang('form.subject.label')</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.subject.label')" name="subject">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Message -->
                            <div class="row">
                                <div class="col-md-offset-3 col-md-6 ">
                                    <div class="form-group has-error-message">
                                        <label class="col-md-4 control-label">@lang('form.message.label')</label>
                                        <div class="col-md-8">
                                            <textarea class="form-control c-square c-theme" rows="6" placeholder="@lang('form.message.label')" name="message"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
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

</script>
@endsection
