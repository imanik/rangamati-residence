<?php $nav = isset($nav) ? $nav : ""; $subnav = isset($subnav) ? $subnav : ""; ?>

<header class="c-layout-header c-layout-header-4 c-layout-header-default-mobile" data-minimize-offset="80">
    <div class="c-navbar">
		<div class="container">
			<!-- BEGIN: BRAND -->
			<div class="c-navbar-wrapper clearfix">
				<div class="c-brand c-pull-left">
                    <a href="{{ route('home') }}" class="c-logo">
                        <img src="@lang('menu.logo')" alt="RANGAMATI Residence Certificate Logo" class="c-desktop-logo">
                        <img src="@lang('menu.logo')" alt="RANGAMATI Residence Certificate Logo" class="c-desktop-logo-inverse">
                        <img src="@lang('menu.logo')" alt="RANGAMATI Residence Certificate Logo" class="c-mobile-logo">
                    </a>
					<button class="c-hor-nav-toggler" type="button" data-target=".c-mega-menu">
                        <span class="c-line"></span>
                        <span class="c-line"></span>
                        <span class="c-line"></span>
					</button>
					<button class="c-topbar-toggler" type="button">
						<i class="fa fa-ellipsis-v"></i>
					</button>
				</div>
				<!-- END: BRAND -->
				<!-- BEGIN: HOR NAV -->
                <nav class="c-mega-menu c-pull-right c-mega-menu-dark c-mega-menu-dark-mobile c-fonts-uppercase c-fonts-bold">
                    <ul class="nav navbar-nav c-theme-nav">
                        <li class="{{ ($nav == 'home') ? 'c-active' : '' }}">
                            <a href="{{ route('home') }}" class="c-link"> @lang('menu.home') <span class="c-arrow c-toggler"></span></a>
                        </li>
						<li class="c-menu-type-classic{{ ($nav == 'certificate') ? ' c-active' : '' }}">
                            <a href="javascript:;" class="c-link dropdown-toggle"> @lang('menu.certificate') <span class="c-arrow c-toggler"></span></a>
                            <ul class="dropdown-menu c-menu-type-classic c-pull-left">
                                <li class="dropdown-submenu {{ ($subnav == 'apply') ? 'c-active' : '' }}">
                                    <a href="{{ route('apply') }}"> @lang('menu.certificates.new') </a>
                                </li>
                                <li class="dropdown-submenu {{ ($subnav == 'check') ? 'c-active' : '' }}">
                                    <a href="{{ route('check') }}"> @lang('menu.certificates.check') </a>
                                </li>
                                <li class="dropdown-submenu {{ ($subnav == 'download') ? 'c-active' : '' }}">
                                    <a href="{{ route('download') }}"> @lang('menu.certificates.download') </a>
                                </li>
                                <li class="dropdown-submenu {{ ($subnav == 'correction') ? 'c-active' : '' }}">
                                    <a href="{{ route('certificate_edit_request') }}"> @lang('menu.certificates.correction') </a>
                                </li>
                                <li class="dropdown-submenu {{ ($subnav == 'forget_tracking') ? 'c-active' : '' }}">
                                    <a href="{{ route('forget_tracking') }}"> @lang('menu.certificates.forget_tracking') </a>
                                </li>
                            </ul>
                        </li>
                        <li class="{{ ($nav == 'verify') ? 'c-active' : '' }}">
                            <a href="{{ route('verify') }}" class="c-link">@lang('menu.verification')<span class="c-arrow c-toggler"></span></a>
                        </li>
                        <li class="{{ ($nav == 'contact') ? 'c-active' : '' }}">
                            <a href="{{ route('contact') }}" class="c-link">@lang('menu.contact')</a>
                        </li>
                        <li class="{{ ($nav == 'faq') ? 'c-active' : '' }}">
                            <a href="{{ route('faq') }}" class="c-link">@lang('menu.faq')</a>
                        </li>
                        <li class="{{ ($subnav == 'about_service') ? 'c-active' : '' }}">
                            <a href="{{ route('about_service') }}" class="c-link"> @lang('menu.certificates.about_service') </a>
                        </li>
                        <li>
                            <a href="javascript:;" id="changeLanguage" data-id="@lang('menu.language.id')" class="c-btn-border-opacity-04 c-btn btn-no-focus c-btn-header btn btn-sm c-btn-border-1x c-btn-dark c-btn-circle c-btn-uppercase c-btn-sbold change-lang"> @lang('menu.language.name') </a>
                        </li>
                    </ul>
                </nav>
				<!-- END: HOR NAV -->
            </div>

		</div>
	</div>
</header>
