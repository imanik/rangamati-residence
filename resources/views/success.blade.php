@extends('layouts.master')

@section('title', __('titles.success.title'))



@section('page_style_plugin')

@endsection

@section('page_style')
@endsection

@section('content')

<div class="c-content-box c-size-md c-bg-grey c-no-padding">
    <div class="container">
        <div class="c-content-title-1 c-top-padding">
        <h3 class="c-center c-font-uppercase c-font-bold">@lang('titles.success.'.$title) @lang('titles.success.title')</h3>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="c-content-panel c-bg-white">
                    <div class="c-body">
                        <p class="c-center">{{$message}} @lang('form.apply_message')</p>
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

<script>


</script>
</script>
@endsection
