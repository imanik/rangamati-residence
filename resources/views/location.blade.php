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

<div class="c-layout-breadcrumbs-1 c-bgimage c-subtitle c-fonts-uppercase c-fonts-bold c-bg-img-center" style="background-image: url(/assets/base/img/content/backgrounds/bg-9.jpg)">
    <div class="container">
        <div class="c-content-title-1">
            <h3 class="c-center c-font-uppercase c-font-bold">@lang('titles.location.title')</h3>
            <div class="c-line-center c-theme-bg"></div>
            <p class="c-center">@lang('titles.location.subtitle')</p>
        </div>
    </div>
</div>

<!-- BEGIN: PAGE CONTENT -->
<div class="c-content-box c-size-md c-bg-white">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="c-content-panel">
                    <div class="c-body">
                        <form class="form-horizontal" id="ajaxForm">
                            {{ csrf_field() }}
                            {{ ajax_action(route('location_store')) }}
                            {{ ajax_method("post") }}

                            <div class="row">
                                <div class="col-md-offset-3 col-md-6 ">
                                    <div class="form-group has-error-check_id">
                                        <label class="col-md-4 control-label">@lang('form.check.label') </label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.check.placeholder')" name="check_id">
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


</script>
</script>
@endsection
