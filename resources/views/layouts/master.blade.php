<!DOCTYPE html>
<!--[if IE 9]> <html lang="en" class="ie9"> <![endif]-->
<!--[if !IE]><!-->
<html lang="{{ config('app.locale') }}">
<!--<![endif]-->
<!-- BEGIN HEAD -->
<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="">
    <meta name="author" content="Datasys Team">
    <meta name="description" content="">
    <meta name="subject" content="">
    <meta name="url" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title') - {{ __('titles.application') }} </title>

    <link href="{{ asset('favicon.ico') }}" rel="shortcut icon"/>
    <link href='http://fonts.googleapis.com/css?family=Roboto+Condensed:300italic,400italic,700italic,400,300,700&amp;subset=all' rel='stylesheet' type='text/css'>
    <link href="/assets/plugins/socicon/socicon.css" rel="stylesheet" type="text/css"/>
    <link href="/assets/plugins/bootstrap-social/bootstrap-social.css" rel="stylesheet" type="text/css"/>
    <link href="/assets/plugins/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <link href="/assets/plugins/simple-line-icons/simple-line-icons.min.css" rel="stylesheet" type="text/css"/>
    <link href="/assets/plugins/animate/animate.min.css" rel="stylesheet" type="text/css"/>
    <link href="/assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>

    @yield('page_style_plugin')

    <link href="/assets/plugins/nprogress/nprogress.css" rel="stylesheet" type="text/css"/>
    <link href="/assets/demos/default/css/plugins.css" rel="stylesheet" type="text/css"/>
    <link href="/assets/demos/default/css/components.css" id="style_components" rel="stylesheet" type="text/css"/>
    <link href="/assets/demos/default/css/themes/default.css" rel="stylesheet" id="style_theme" type="text/css"/>
    <link href="/css/custom.css?ver=1.1.1" rel="stylesheet" type="text/css"/>

    @yield('page_style')
</head>
<!-- END HEAD -->
<!-- BEGIN BODY -->
<body class="c-layout-header-fixed c-layout-header-mobile-fixed lang-{{ config('app.locale') }}">
    <script src="/assets/plugins/nprogress/nprogress.js" type="text/javascript"></script>
    <script>NProgress.start();</script>
    @include ('layouts.header')
    <div class="c-layout-page">
        @yield('content')
    </div>
    @include ('layouts.footer')

    <!-- BEGIN: LAYOUT/BASE/BOTTOM -->
    <!-- BEGIN: CORE PLUGINS -->
    <!--[if lt IE 9]>
    <script src="/assets/plugins/excanvas.min.js"></script>
    <![endif]-->

    <script src="/assets/plugins/jquery.min.js" type="text/javascript" ></script>
    <script src="/assets/plugins/jquery-migrate.min.js" type="text/javascript" ></script>
    <script src="/assets/plugins/bootstrap/js/bootstrap.min.js" type="text/javascript" ></script>
    <script src="/assets/plugins/jquery.easing.min.js" type="text/javascript" ></script>
    <script src="/assets/plugins/reveal-animate/wow.js" type="text/javascript" ></script>
    <script src="/assets/demos/default/js/scripts/reveal-animate/reveal-animate.js" type="text/javascript" ></script>
    <script src="/assets/plugins/jquery.blockUI.js" type="text/javascript"></script>
    <!-- END: CORE PLUGINS -->

    @yield('page_script_plugin')

    <!-- BEGIN: THEME SCRIPTS -->
    <script src="/assets/base/js/components.js" type="text/javascript"></script>
    <script src="/assets/base/js/components-shop.js" type="text/javascript"></script>
    <script src="/assets/base/js/app.js" type="text/javascript"></script>
    <script src="/js/custom.js?ver=1.1.2" type="text/javascript"></script>

    @yield('page_script')
</body>
<!-- END: PAGE CONTAINER -->
</body>
</html>
