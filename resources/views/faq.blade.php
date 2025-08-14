@extends('layouts.master')

@section('title', __('titles.faq.title'))



@section('page_style_plugin')
<link href="/assets/plugins/cubeportfolio/css/cubeportfolio.min.css" rel="stylesheet" type="text/css"/>

@endsection

@section('page_style')
<style>
    .cbp-l-filters-underline .cbp-filter-item.cbp-filter-item-active,
    .cbp-l-filters-underline .cbp-filter-item,
    .cbp-caption-expand .cbp-caption-defaultWrap {
        font-family: "Roboto Condensed", "Kalpurush", sans-serif;
    }
    .cbp-caption.cbp-caption-expand-open {
        border: 1px dashed;
        border-color: #32c5d2;
    }
    .cbp-caption-activeWrap .cbp-l-caption-body {
        background-color: #32c5d238;
        padding-top: 20px;
        padding-left: 56px;
    }
</style>
@endsection

@section('content')

<!-- BEGIN: PAGE CONTENT -->
<div class="c-content-box c-size-md c-bg-grey c-no-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="c-content-title-1 c-top-padding">
                    <h3 class="c-center c-font-uppercase c-font-bold c-justify"> @lang('menu.faq') </h3>
                </div>
                <div class="c-content-panel c-bg-white">
                    <div class="c-body">
                        <div class="cbp-panel c-bg-white">
                            <div id="filters-container" class="cbp-l-filters-underline text-center">
                                <div data-filter="*" class="cbp-filter-item-active cbp-filter-item">
                                    @lang('faq.header.all')
                                </div>
                                <div data-filter=".new" class="cbp-filter-item">
                                    @lang('faq.header.new')
                                </div>
                                <div data-filter=".download" class="cbp-filter-item">
                                    @lang('faq.header.download')
                                </div>
                                <div data-filter=".verification" class="cbp-filter-item">
                                    @lang('faq.header.verify')
                                </div>
                            </div>
                            <div id="grid-container" class="cbp cbp-l-grid-faq">
                                <div class="cbp-item new">
                                    <div class="cbp-caption">
                                        <div class="cbp-caption-defaultWrap">
                                            <i class="fa fa-check-circle-o"></i> @lang('faq.new_certificate.qone.ques')
                                        </div>
                                        <div class="cbp-caption-activeWrap">
                                            <div class="cbp-l-caption-body">
                                                @lang('faq.new_certificate.qone.ans')
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="cbp-item new">
                                    <div class="cbp-caption">
                                        <div class="cbp-caption-defaultWrap">
                                            <i class="fa fa-life-ring"></i> @lang('faq.new_certificate.qtwo.ques')
                                        </div>
                                        <div class="cbp-caption-activeWrap">
                                            <div class="cbp-l-caption-body">
                                                @lang('faq.new_certificate.qtwo.ans')
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="cbp-item new">
                                    <div class="cbp-caption">
                                        <div class="cbp-caption-defaultWrap">
                                            <i class="fa fa-question"></i> @lang('faq.new_certificate.qthree.ques')
                                        </div>
                                        <div class="cbp-caption-activeWrap">
                                            <div class="cbp-l-caption-body">
                                                @lang('faq.new_certificate.qthree.ans')
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="cbp-item download">
                                    <div class="cbp-caption">
                                        <div class="cbp-caption-defaultWrap">
                                            <i class="fa fa-credit-card"></i>@lang('faq.certificate_download.qone.ques')
                                        </div>
                                        <div class="cbp-caption-activeWrap">
                                            <div class="cbp-l-caption-body">
                                                @lang('faq.certificate_download.qone.ans')
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="cbp-item verification">
                                    <div class="cbp-caption">
                                        <div class="cbp-caption-defaultWrap">
                                            <i class="fa fa-user"></i> @lang('faq.certificate_verification.qone.ques')
                                        </div>
                                        <div class="cbp-caption-activeWrap">
                                            <div class="cbp-l-caption-body">
                                                @lang('faq.certificate_verification.qone.ans')
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="cbp-item verification">
                                    <div class="cbp-caption">
                                        <div class="cbp-caption-defaultWrap">
                                            <i class="fa fa-unlock-alt"></i> @lang('faq.certificate_verification.qtwo.ques')
                                        </div>
                                        <div class="cbp-caption-activeWrap">
                                            <div class="cbp-l-caption-body">
                                                @lang('faq.certificate_verification.qtwo.ans')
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
<script src="/assets/demos/default/js/scripts/pages/faq.js" type="text/javascript"></script>
<!-- BEGIN: PAGE SCRIPTS -->
<!-- END: PAGE SCRIPTS -->
@endsection
