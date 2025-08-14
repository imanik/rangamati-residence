@extends('layouts.master')

@section('title', __('titles.about_service.title'))



@section('page_style_plugin')

<link href="/assets/plugins/cubeportfolio/css/cubeportfolio.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/owl-carousel/assets/owl.carousel.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/fancybox/jquery.fancybox.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/slider-for-bootstrap/css/slider.css" rel="stylesheet" type="text/css"/>
@endsection

@section('page_style')
@endsection

@section('content')

<div class="c-content-box c-size-md c-no-padding c-bg-grey">
    <div class="container">
        <div class="c-content-box c-size-md c-no-padding  c-bg-grey " >
            <div class="c-content-feature-13">
                <div class="row c-reset">
                    <div class="col-md-12  c-bg-grey">
                        <div class="c-feature-14-container">
                            <div class="c-content-title-1  c-margin-t-40">
                                <h3 class="c-center c-font-uppercase c-font-bold c-justify"> @lang('titles.about_service.title') </h3>
                            </div>
                            <div class="c-content-panel c-bg-white">
                                <div class="c-body">
                                    <div class="row">

                                    <div class="col-md-12 c-center c-justify c-font-18">
                                            @lang('about_service.problem.details')
                                    </div>

                                </div>

                                <div class="row">
                                <div class="c-margin-t-30 col-md-12 c-center c-justify c-font-18">
                                        @lang('about_service.proposed_solution.details')
                                </div>

                                </div>

                                <div class="row">
                                    <div class="c-content-title-1 c-margin-t-30  ">
                                            <h2 class="c-center c-font-uppercase c-font-bold"> @lang('about_service.table.title')</h2>
                                            <div class="c-line-center c-theme-bg">   </div>

                                    </div>
                                <div class=" col-md-12  c-font-18">
                                    <table class="table table-bordered ">
            							<thead>
            							<tr >
            								<th><div class="c-center c-font-bold c-font-18">@lang('about_service.table.time')</th></div>
            							    <th><div class="c-center c-font-bold c-font-18">@lang('about_service.table.cost')</th></div>
            								<th><div class="c-center c-font-bold c-font-18">@lang('about_service.table.trans')</th></div>
                                            <th><div class="c-center c-font-bold c-font-18">@lang('about_service.table.life_style')</th></div>
            							</tr>
            							</thead>

            							<tbody>
            							<tr>

            								<td>@lang('about_service.table.time_detail')</td>
                                            <td>@lang('about_service.table.cost_detail')</td>
                                            <td>@lang('about_service.table.trans_detail')</td>
                                            <td>@lang('about_service.table.life_style_detail')</td>

                                        </tr>



            							</tbody>
            						</table>

                                </div>
                                </div>
                            </div>
                        </div>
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
<script src="/assets/plugins/fancybox/jquery.fancybox.pack.js" type="text/javascript"></script>
<script src="/assets/plugins/owl-carousel/owl.carousel.min.js" type="text/javascript"></script>
<script src="/assets/plugins/slider-for-bootstrap/js/bootstrap-slider.js" type="text/javascript"></script>
<script src="/assets/demos/default/js/scripts/pages/faq.js" type="text/javascript"></script>
@endsection

@section('page_script')
<script>
$(document).ready(function() {
    App.init(); // init core
    NProgress.done();
});
</script>
<!-- END: THEME SCRIPTS -->
@endsection
