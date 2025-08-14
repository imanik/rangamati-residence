@extends('layouts.master')

@section('title', __('titles.home'))


@section('page_style_plugin')
<!-- BEGIN: BASE PLUGINS  -->
<link href="/assets/plugins/revo-slider/css/settings.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/revo-slider/css/layers.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/revo-slider/css/navigation.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/cubeportfolio/css/cubeportfolio.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/owl-carousel/assets/owl.carousel.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/fancybox/jquery.fancybox.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/slider-for-bootstrap/css/slider.css" rel="stylesheet" type="text/css"/>
<!-- END: BASE PLUGINS -->
@endsection

@section('page_style')
@endsection

@section('content')
<!-- BEGIN: LAYOUT/SLIDERS/REVO-SLIDER-4 -->
<section class="c-layout-revo-slider c-layout-revo-slider-4" dir="ltr">
    <div class="tp-banner-container c-theme">
        <div class="tp-banner rev_slider" data-version="5.0">
            <ul>
                <!--BEGIN: SLIDE #1 -->
                <li data-transition="fade" data-slotamount="1" data-masterspeed="1000">
                    <img
                    alt=""
                    src="/images/slider1.jpg"
                    data-bgposition="center center"
                    data-bgfit="cover"
                    data-bgrepeat="no-repeat"
                    >
                    <div class="tp-caption customin customout"
                    data-x="center"
                    data-y="center"
                    data-hoffset=""
                    data-voffset="-50"
                    data-speed="500"
                    data-start="1000"
                    data-transform_idle="o:1;"
                    data-transform_in="rX:0.5;scaleX:0.75;scaleY:0.75;o:0;s:500;e:Back.easeInOut;"
                    data-transform_out="rX:0.5;scaleX:0.75;scaleY:0.75;o:0;s:500;e:Back.easeInOut;"
                    data-splitin="none"
                    data-splitout="none"
                    data-elementdelay="0.1"
                    data-endelementdelay="0.1"
                    data-endspeed="600">
                    <h3 class=" c-font-48 c-font-bold c-font-center c-font-uppercase c-font-white c-block">
                        @lang('home.slider.title1')
                    </h3>
                </div>
                <div class="tp-caption lft"
                data-x="center"
                data-y="center"
                data-voffset="110"
                data-speed="900"
                data-start="2000"
                data-transform_idle="o:1;"
                data-transform_in="x:100;y:100;rX:120;scaleX:0.75;scaleY:0.75;o:0;s:500;e:Back.easeInOut;"
                data-transform_out="x:100;y:100;rX:120;scaleX:0.75;scaleY:0.75;o:0;s:500;e:Back.easeInOut;" >
                <!-- <a href="{{ route('apply') }}" class="c-action-btn btn btn-lg c-btn-square c-theme-btn c-btn-bold c-btn-uppercase">@lang('home.slider.button-title1')</a> -->
            </div>
        </li>
        <!--END -->

        <!--BEGIN: SLIDE #2 -->
        <li data-transition="fade" data-slotamount="1" data-masterspeed="1000">
            <img
            alt=""
            src="/assets/base/img/content/backgrounds/S4.png"
            data-bgposition="center center"
            data-bgfit="cover"
            data-bgrepeat="no-repeat"
            >
            <div class="tp-caption customin customout  "
            data-x="center"
            data-y="center"
            data-hoffset=""
            data-voffset="-50"
            data-speed="500"
            data-start="1000"
            data-transform_idle="o:1;"
            data-transform_in="rX:0.5;scaleX:0.75;scaleY:0.75;o:0;s:500;e:Back.easeInOut;"
            data-transform_out="rX:0.5;scaleX:0.75;scaleY:0.75;o:0;s:600;e:Back.easeInOut;"
            data-splitin="none"
            data-splitout="none"
            data-elementdelay="0.1"
            data-endelementdelay="0.1"
            data-endspeed="600">
            <h3 class=" c-font-48 c-font-bold c-font-center c-font-uppercase c-font-white c-block ">
                @lang('home.slider.title2')
            </h3>
        </div>
        <div class="tp-caption lft"
        data-x="center"
        data-y="center"
        data-voffset="110"
        data-speed="900"
        data-start="2000"
        data-transform_idle="o:1;"
        data-transform_in="x:100;y:100;rX:120;scaleX:0.75;scaleY:0.75;o:0;s:900;e:Back.easeInOut;"
        data-transform_out="x:100;y:100;rX:120;scaleX:0.75;scaleY:0.75;o:0;s:900;e:Back.easeInOut;">
        <!-- <a href="{{ route('verify') }}" class="c-action-btn btn btn-lg c-btn-square c-theme-btn c-btn-bold c-btn-uppercase">@lang('home.slider.button-title2')</a> -->
    </div>
</li>
<!--END -->
<!--BEGIN: SLIDE #3 -->
<li data-transition="fade" data-slotamount="1" data-masterspeed="1000">
    <img
    alt=""
    src="/assets/base/img/content/backgrounds/S6.jpg"
    data-bgposition="center center"
    data-bgfit="cover"
    data-bgrepeat="no-repeat"
    >
    <div class="tp-caption customin customout"
    data-x="center"
    data-y="center"
    data-hoffset=""
    data-voffset="-50"
    data-speed="500"
    data-start="1000"
    data-transform_idle="o:1;"
    data-transform_in="rX:0.5;scaleX:0.75;scaleY:0.75;o:0;s:500;e:Back.easeInOut;"
    data-transform_out="rX:0.5;scaleX:0.75;scaleY:0.75;o:0;s:600;e:Back.easeInOut;"
    data-splitin="none"
    data-splitout="none"
    data-elementdelay="0.1"
    data-endelementdelay="0.1"
    data-endspeed="600">
    <h3 class=" c-font-48 c-font-bold c-font-center c-font-uppercase c-font-white c-block ">
        @lang('home.slider.title3')
    </h3>
</div>
<div class="tp-caption lft"
data-x="center"
data-y="center"
data-voffset="110"
data-speed="900"
data-start="2000"
data-transform_idle="o:1;"
data-transform_in="x:100;y:100;rX:120;scaleX:0.75;scaleY:0.75;o:0;s:900;e:Back.easeInOut;"
data-transform_out="x:100;y:100;rX:120;scaleX:0.75;scaleY:0.75;o:0;s:900;e:Back.easeInOut;">
<!-- <a href="{{ route('check') }}" class="c-action-btn btn btn-lg c-btn-square c-theme-btn c-btn-bold c-btn-uppercase">@lang('home.slider.button-title3')</a> -->
</div>
</li>
<!--END -->


</ul>
</div>
</div>
</section>
<!-- END: LAYOUT/SLIDERS/REVO-SLIDER-4 -->
<section class="c-bg-white">
    <div class="c-content-box c-size-md c-no-padding c-bg-img-center" >
        <div class="c-content-feature-13">

            <div class="row c-reset message-portion">
                <div class="col-md-7">
                    <div class="c-feature-13-container">

                        <div class="c-content-title-1">
                            <h3 class="c-font-uppercase c-font-bold">@lang('home.dc.title')</h3>

                        </div>
                        <div class="row">
                            <div class="col-md-4 col-xs-12">
                                <img src="/images/dc.jpg" class="c-feature-15-img"/>
                            </div>
                            <div class="col-md-8 col-xs-12">
                                <p class="c-feature-15-desc c-font-dark" style="text-align:justify;">
                                    @if(isset($message) && $message)
                                    {{ $message->content }}
                                    @endif
                                </p>
                                <h4 class="c-font-bold">
                                    @if(isset($dc))
                                    {{ $dc->name }}
                                    @endif
                                </h4>
                                <h4 class="c-font-bold c-font-dark">@lang('home.dc.name')</h4>
                                <h4 class="c-font-bold c-font-dark">@lang('home.dc.office')</h4>
                                <h4 class="c-font-bold c-font-dark">@lang('home.dc.address')</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-5 c-bg-blue-3">

                    <div class="c-feature-13-container">
                        <div class="c-content-title-1">
                            <h3 class="c-font-uppercase c-font-bold c-font-white">@lang('home.dc.objectives')</span></h3>

                        </div>
                        <div class="row c-margin-t-0 c-font-18 c-font-white">
                            <ul>
                                <li>@lang('home.MainObjectives.one')</li>
                                <li>@lang('home.MainObjectives.two')</li>
                                <li>@lang('home.MainObjectives.three')</li>
                                <li>@lang('home.MainObjectives.four')</li>
                                <li>@lang('home.MainObjectives.five')</li>
                                <li>@lang('home.MainObjectives.six')</li>
                                <li>@lang('home.MainObjectives.seven')</li>
                            </ul>
                        </div>

                    </div>


                </div>
            </div>
        </div>
    </div>

</section>


<section>
    <!-- BEGIN: CONTENT/STEPS/STEPS-1 -->
    <div class="c-content-box c-size-md c-bg-grey">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="c-content-title-1 c-margin-b-60">
                        <h3 class="c-center c-font-uppercase c-font-bold">
                            @lang('home.about_service.title')
                        </h3>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 col-sm-6 wow animate fadeInLeft">
                    <div class="c-content-step-1 c-opt-1">
                        <div class="c-icon">
                            <span class="c-hr c-hr-first"><span class="c-content-line-icon c-icon-23 c-theme"></span></span>
                        </div>
                        <div class="c-title c-font-20 c-font-bold c-font-uppercase">
                            @lang('home.about_service.one.title')
                        </div>
                        <div class="c-description c-font-17">
                            @lang('home.about_service.one.content')
                        </div>
                        <a href="{{ route('apply') }}" class="btn c-btn-square c-theme-btn c-btn-border1-2x c-btn-uppercase c-btn-bold">@lang('home.about_service.one.button')</a>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 wow animate fadeInLeft" data-wow-delay="0.2s">
                    <div class="c-content-step-1 c-opt-1">
                        <div class="c-icon"><span class="c-hr"> <span class="c-content-line-icon c-icon-14 c-theme"></span></span></div>
                        <div class="c-title c-font-20 c-font-bold c-font-uppercase">
                            @lang('home.about_service.two.title')
                        </div>
                        <div class="c-description c-font-17">
                            @lang('home.about_service.two.content')
                        </div>
                        <a href="{{ route('check') }}" class="btn c-btn-square c-theme-btn c-btn-uppercase c-btn-bold">@lang('home.about_service.two.button')</a>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 wow animate fadeInLeft" data-wow-delay="0.4s">
                    <div class="c-content-step-1 c-opt-1">
                        <div class="c-icon"><span class="c-hr c-hr-last"><span class="c-content-line-icon c-icon-1 c-theme"></span></span></div>
                        <div class="c-title c-font-20 c-font-bold c-font-uppercase">
                            @lang('home.about_service.three.title')
                        </div>
                        <div class="c-description c-font-17">
                            @lang('home.about_service.three.content')
                        </div>
                        <a href="{{ route('location') }}" class="btn c-btn-square c-theme-btn c-btn-uppercase c-btn-bold">@lang('home.about_service.three.button')</a>
                    </div>
                </div>


            </div>
        </div>
    </div><!-- END: CONTENT/STEPS/STEPS-1 -->
</section>

<section>
    <div class="c-content-box c-size-md c-bg-parallax" style="background-image: url(../../assets/base/img/content/backgrounds/bg-63.jpg)">
	<div class="container">
		<div class="c-content-feature-8 c-opt-1">
			<ul class="c-grid notice-portion">
				<li>
					<div class="c-card c-bg-opacity-2 left-portion">
						<h3 class="c-font-20 c-font-black c-font-bold c-font-uppercase">@lang('home.acknowledge.title')</h3>
                        <ul class="c-font-grey-2 c-font-17">
                            <li>@lang('home.acknowledge.one')</li>
                            <li>@lang('home.acknowledge.two')</li>
                            <li>@lang('home.acknowledge.three')</li>
                            <li>@lang('home.acknowledge.four')</li>
                        </ul>
                        <p class="c-font-black ">
						</p>
					</div>
				</li>
                <li>
                    <div id="c-video-card-3" class="embed-responsive embed-responsive-16by9">
                        @lang('home.certificate_image.img')
                    </div>
                </li>

			</ul>

		</div>
	</div>
</div>
</section>
<section class="c-layout-footer  c-layout-footer-3 c-bg-grey-1">
    <div class="c-prefooter">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="c-container c-first">
                        <div class="c-content-title-1">
                            <h3 class="c-font-uppercase c-font-bold c-font-black">
                                @lang('footer.office.name'),<span class="c-theme-font"> @lang('footer.office.location')</span>
                            </h3>
                            <div class="c-line-left hide"></div>
                            <p class="c-text c-font-regular c-font-grey-2" style="text-align: justify;">
                              @lang('footer.office.message')
                            </p>
                        </div>

                    </div>
                </div>
                <div class="col-md-3">
                    <div class="c-container c-last">
                        <div class="c-content-title-1">
                            <h3 class="c-font-uppercase c-font-bold c-font-black">@lang('footer.find_us.title')</h3>
                            <div class="c-line-left hide"></div>
                        </div>
                        <ul class="c-address c-font-grey-2">
                            <li><i class="icon-call-end c-theme-font"></i> @lang('footer.find_us.secret') </li>
                            <li><i class="icon-call-end c-theme-font"></i> @lang('footer.find_us.ict') </li>
                            <li><i class="icon-envelope c-theme-font"></i> @lang('footer.find_us.email') </li>
                            <li><i class="icon-pointer c-theme-font"></i> @lang('footer.office.name'), @lang('footer.office.location') </li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="c-container c-second">
                        <div class="c-content-title-1">
                            <h3 class="c-font-uppercase c-font-bold c-font-black">@lang('footer.useful_link.title')</h3>
                            <div class="c-line-left hide"></div>
                        </div>
                            <ul class="c-address c-font-grey-2 ">
                                <li><a href="http://www.mopa.gov.bd/en">@lang('footer.useful_link.mopa')</a></li>
                                <li><a href="http://www.a2i.pmo.gov.bd/en">@lang('footer.useful_link.a2i')</a></li>
                                <li><a href="http://www.bangladesh.gov.bd/">@lang('footer.useful_link.nwp')</a></li>
                                <li><a href="http://www.pmo.gov.bd/">@lang('footer.useful_link.pmo')</a></li>
                                <li><a href="http://tourismboard.gov.bd/">@lang('footer.useful_link.btb')</a></li>
                                <li><a href="http://www.chtdb.gov.bd/">@lang('footer.useful_link.hdb')</a></li>
                            </ul>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('page_script_plugin')
<!-- BEGIN: LAYOUT PLUGINS -->
<script src="/assets/plugins/revo-slider/js/jquery.themepunch.tools.min.js" type="text/javascript"></script>
<script src="/assets/plugins/revo-slider/js/jquery.themepunch.revolution.min.js" type="text/javascript"></script>
<script src="/assets/plugins/revo-slider/js/extensions/revolution.extension.slideanims.min.js" type="text/javascript"></script>
<script src="/assets/plugins/revo-slider/js/extensions/revolution.extension.layeranimation.min.js" type="text/javascript"></script>
<script src="/assets/plugins/revo-slider/js/extensions/revolution.extension.navigation.min.js" type="text/javascript"></script>
<script src="/assets/plugins/revo-slider/js/extensions/revolution.extension.video.min.js" type="text/javascript"></script>
<script src="/assets/plugins/revo-slider/js/extensions/revolution.extension.parallax.min.js" type="text/javascript"></script>
<script src="/assets/plugins/cubeportfolio/js/jquery.cubeportfolio.min.js" type="text/javascript"></script>
<script src="/assets/plugins/owl-carousel/owl.carousel.min.js" type="text/javascript"></script>
<script src="/assets/plugins/counterup/jquery.waypoints.min.js" type="text/javascript"></script>
<script src="/assets/plugins/counterup/jquery.counterup.min.js" type="text/javascript"></script>
<script src="/assets/plugins/fancybox/jquery.fancybox.pack.js" type="text/javascript"></script>
<script src="/assets/plugins/smooth-scroll/jquery.smooth-scroll.js" type="text/javascript"></script>
<script src="/assets/plugins/typed/typed.min.js" type="text/javascript"></script>
<script src="/assets/plugins/slider-for-bootstrap/js/bootstrap-slider.js" type="text/javascript"></script>
<script src="/assets/plugins/js-cookie/js.cookie.js" type="text/javascript"></script>
<script src="/assets/plugins/Infinite-Scroller-jQuery-seamlessRolling/js/seamlessRolling.js"></script>
<!-- END: LAYOUT PLUGINS -->
@endsection

@section('page_script')
<script>
$(document).ready(function() {
    App.init(); // init core
});
</script>
<!-- END: THEME SCRIPTS -->

<!-- BEGIN: PAGE SCRIPTS -->
<script>
$(document).ready(function() {

    var slider = $('.c-layout-revo-slider .tp-banner');
    var cont = $('.c-layout-revo-slider .tp-banner-container');
    var height = (App.getViewPort().width < App.getBreakpoint('md') ? 400 : 620);

    var api = slider.show().revolution({
        sliderType:"standard",
        sliderLayout:"fullwidth",
        delay: 15000,
        autoHeight: 'off',
        gridheight:500,

        navigation: {
            keyboardNavigation:"off",
            keyboard_direction: "horizontal",
            mouseScrollNavigation:"off",
            onHoverStop:"on",
            arrows: {
                style:"circle",
                enable:true,
                hide_onmobile:false,
                hide_onleave:false,
                tmp:'',
                left: {
                    h_align:"left",
                    v_align:"center",
                    h_offset:30,
                    v_offset:0
                },
                right: {
                    h_align:"right",
                    v_align:"center",
                    h_offset:30,
                    v_offset:0
                }
            },
            touch:{
                touchenabled:"on",
                swipe_threshold: 75,
                swipe_min_touches: 1,
                swipe_direction: "horizontal",
                drag_block_vertical: false
            },
        },
        viewPort: {
            enable:true,
            outof:"pause",
            visible_area:"80%"
        },

        shadow: 0,

        spinner: "spinner2",

        disableProgressBar:"on",

        fullScreenOffsetContainer: '.tp-banner-container',

        hideThumbsOnMobile: "on",
        hideNavDelayOnMobile: 1500,
        hideBulletsOnMobile: "on",
        hideArrowsOnMobile: "on",
        hideThumbsUnderResolution: 0,

    });
    $(".c-content-feature-11 .c-grid > .c-grid-row > li").on('click',function(){
        var route_url = ''+$(this).attr("data-url");
        $(window).attr('location',route_url);
    });

    var equal_sections = [
        [ ".message-portion .col-md-7", ".message-portion .col-md-5" ],
        [ ".notice-portion .left-portion", ".notice-portion .right-portion" ]
    ];

    $.each(equal_sections, function(i, section){
        var left_portion = $(section[0]);
        var right_portion = $(section[1]);
        if(left_portion.height() > right_portion.height()) {
            right_portion.css("height", left_portion.height() + "px");
        }else {
            left_portion.css("height", right_portion.height() + "px");
        }
    });

    $.seamlessRolling();
    NProgress.done();

}); //ready


    $.seamlessRolling({
        el: '.testList',
        speed: 5
    });
</script>
<!-- END: PAGE SCRIPTS -->
<!-- END: LAYOUT/BASE/BOTTOM -->
@endsection
