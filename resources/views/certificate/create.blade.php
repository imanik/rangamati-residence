@extends('layouts.master')

@section('title', __('titles.apply.title'))



@section('page_style_plugin')
<!-- BEGIN: PAGE STYLES -->
<link href="/assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css" rel="stylesheet" type="text/css"/>
<link href="/assets/plugins/bootstrap-fileinput/bootstrap-fileinput.css" rel="stylesheet" type="text/css" />
<link href="/css/profile.css" rel="stylesheet" type="text/css" />
<link href="/css/custom.css" rel="stylesheet" type="text/css" />
<!-- END: PAGE STYLES -->
@endsection

@section('page_style')
  <style type="text/css">
    /* Popup container - can be anything you want */
    .popup {
        position: relative;
        display: inline-block;
        cursor: pointer;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    /* The actual popup */
    .popup .popuptext {
        visibility: hidden;
    }
    #myPopup{
      background: #5c6873;
      font-size:18px;
      color: white;
      padding: 10px;
      border-radius: 3px;
      position: absolute;
      z-index: 100;
      width: 400px;
      margin-top: -60px;
      margin-left:0px;
    }
    #myPopup::after {
        content: "";
        position: absolute;
        top: 100%;
        left: 10%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: #555 transparent transparent transparent;
    }

    /* Toggle this class - hide and show the popup */
    .popup .show {
        visibility: visible;
        -webkit-animation: fadeIn 1s;
        animation: fadeIn 1s;
    }

    /* Add animation (fade in the popup) */
    @-webkit-keyframes fadeIn {
        from {opacity: 0;}
        to {opacity: 1;}
    }

    @keyframes fadeIn {
        from {opacity: 0;}
        to {opacity:1 ;}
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
                    <h3 class="c-center c-font-uppercase c-font-bold c-justify"> @lang('form.page_title') </h3>
                </div>
                <div class="c-content-panel c-bg-white">
                    <div class="c-body">
                        <form class="form-multiple" id="ajaxFormMain" enctype='multipart/form-data'>
                            <input type="hidden" name="type"  >
                            {{ csrf_field() }}
                            {{ ajax_action(route('apply_store')) }}
                            {{ ajax_method("post") }}

                            <div class="row">
                                <div class="col-lg-6">

                                    <!-- Name Bangla -->
                                    <div class="form-group has-error-name_bangla">
                                        <label class="col-md-12 control-label"> @lang('form.name_bangla.label') <span class="c-font-red"> *</span>  </label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.name_bangla.placeholder')" name="name_bangla">
                                        </div>
                                    </div>

                                    <!-- Name -->
                                    <div class="form-group has-error-name">
                                        <label class="col-md-12 control-label"> @lang('form.name.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.name.placeholder')" name="name">
                                        </div>
                                    </div>

                                    <!-- Tribal -->
                                    <div class="form-group has-error-type">
                                        <label class="col-md-12 control-label">@lang('form.type.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <div class="c-radio-inline">
                                                <div class="c-radio">
                                                    <input type="radio" class="c-radio" id="inputTypeTribal" name="type" value="tribal">
                                                    <label for="inputTypeTribal">
                                                        <span></span>
                                                        <span class="check"></span>
                                                        <span class="box"></span>
                                                        @lang('form.type.tribal')
                                                    </label>
                                                </div>
                                                <div class="c-radio">
                                                    <input type="radio" class="c-radio" id="inputTypeNonTribal" name="type" value="nontribal">
                                                    <label for="inputTypeNonTribal">
                                                        <span></span>
                                                        <span class="check"></span>
                                                        <span class="box"></span>
                                                        @lang('form.type.nontribal')
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tribal Type-->
                                    <div class="form-group has-error-tribal hide">
                                        <label class="col-md-12 control-label">@lang('form.tribal.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <select class="form-control c-square c-theme" name="type" id="tribal_type">
                                                <option value="0">@lang('form.tribal.select')</option>
                                                @foreach($tribals as $tribal)
                                                    <option value="{{ $tribal->id }}">{{ $tribal->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Birth Date -->
                                    <div class="form-group has-error-birth_date">
                                        <label class="col-md-12 control-label"> @lang('form.birth.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <div class="input-group input-medium date date-picker" data-date-format="dd/mm/yyyy" data-rtl="false" data-date-end-date="0d">
                                                <input type="text" class="form-control c-square c-theme" name="birth_date" placeholder="dd/mm/yyyy" autocomplete="false">
                                                <span class="input-group-btn">
                                                    <button class="btn default c-btn-square" type="button"><i class="fa fa-calendar"></i></button>
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Gender -->
                                    <div class="form-group has-error-gender">
                                        <label class="col-md-12 control-label">@lang('form.gender.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <div class="c-radio-inline">
                                                <div class="c-radio">
                                                    <input type="radio" class="c-radio" id="inputGenderMale" name="gender" value="male">
                                                    <label for="inputGenderMale">
                                                        <span></span>
                                                        <span class="check"></span>
                                                        <span class="box"></span>
                                                        @lang('form.gender.male')
                                                    </label>
                                                </div>
                                                <div class="c-radio">
                                                    <input type="radio" class="c-radio" id="inputGenderFemale" name="gender" value="female">
                                                    <label for="inputGenderFemale">
                                                        <span></span>
                                                        <span class="check"></span>
                                                        <span class="box"></span>
                                                        @lang('form.gender.female')
                                                    </label>
                                                </div>
                                                <div class="c-radio">
                                                    <input type="radio" class="c-radio" id="inputGenderOther" name="gender" value="other">
                                                    <label for="inputGenderOther">
                                                        <span></span>
                                                        <span class="check"></span>
                                                        <span class="box"></span>
                                                        @lang('form.gender.other')
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Marital Status -->
                                    <div class="form-group has-error-marital_status">
                                        <label class="col-md-12 control-label">@lang('form.marital_status.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <div class="c-radio-inline">
                                                <div class="c-radio">
                                                    <input type="radio" class="c-radio" id="inputMaritalStatusMarried" name="marital_status" value="married">
                                                    <label for="inputMaritalStatusMarried">
                                                        <span></span>
                                                        <span class="check"></span>
                                                        <span class="box"></span>
                                                        @lang('form.marital_status.married')
                                                    </label>
                                                </div>
                                                <div class="c-radio">
                                                    <input type="radio" class="c-radio" id="inputMaritalStatusUnmarried" name="marital_status" value="unmarried">
                                                    <label for="inputMaritalStatusUnmarried">
                                                        <span></span>
                                                        <span class="check"></span>
                                                        <span class="box"></span>
                                                        @lang('form.marital_status.unmarried')
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!--Mobile-->
                                    <div class="form-group has-error-mobile">
                                        <label class="col-md-12 control-label">@lang('form.mobile.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.mobile.placeholder')" name="mobile">
                                        </div>
                                    </div>

                                    <!--Email-->
                                    <div class="form-group has-error-email">
                                        <label class="col-md-12 control-label">@lang('form.email.label')</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="" name="email">
                                        </div>
                                    </div>

                                    <!-- Father -->
                                    <div class="form-group has-error-father_bangla">
                                        <label class="col-md-12 control-label">@lang('form.father_bangla.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.father_bangla.placeholder')" name="father_bangla">
                                        </div>
                                    </div>

                                    <!-- Father Bangla -->
                                    <div class="form-group has-error-father">
                                        <label class="col-md-12 control-label">@lang('form.father.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.father.placeholder')" name="father">
                                        </div>
                                    </div>

                                    <!-- Husband -->
                                    <div class="form-group has-error-husband_bangla hide">
                                        <label class="col-md-12 control-label">@lang('form.husband_bangla.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.husband_bangla.placeholder')" name="husband_bangla">
                                        </div>
                                    </div>

                                    <!-- Husband Bangla -->
                                    <div class="form-group has-error-husband hide">
                                        <label class="col-md-12 control-label">@lang('form.husband.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.husband.placeholder')" name="husband">
                                        </div>
                                    </div>

                                    <!-- Print Status -->
                                    <div class="form-group has-error-print_status hide">
                                        <label class="col-md-12 control-label">@lang('form.print_status.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <div class="c-radio-inline">
                                                <div class="c-radio">
                                                    <input type="radio" class="c-radio" id="inputPrintStatusHusband" name="print_status" value="husband">
                                                    <label for="inputPrintStatusHusband">
                                                        <span></span>
                                                        <span class="check"></span>
                                                        <span class="box"></span>
                                                        @lang('form.print_status.husband')
                                                    </label>
                                                </div>
                                                <div class="c-radio">
                                                    <input type="radio" class="c-radio" id="inputPrintStatusFather" name="print_status" value="father">
                                                    <label for="inputPrintStatusFather">
                                                        <span></span>
                                                        <span class="check"></span>
                                                        <span class="box"></span>
                                                        @lang('form.print_status.father')
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Mother -->
                                    <div class="form-group has-error-mother_bangla">
                                        <label class="col-md-12 control-label">@lang('form.mother_bangla.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.mother_bangla.placeholder')" name="mother_bangla">
                                        </div>
                                    </div>

                                    <!-- Mother Bangla -->
                                    <div class="form-group has-error-mother">
                                        <label class="col-md-12 control-label">@lang('form.mother.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.mother.placeholder')" name="mother">
                                        </div>
                                    </div>

                                    <!-- Picture -->
                                    <div class="form-group has-error-picture">
                                        <label class="col-md-12 control-label">@lang('form.picture.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                <div class="input-group input-large">
                                                    <div class="form-control c-square c-theme uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                                        <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                                        <span class="fileinput-filename"> </span>
                                                    </div>
                                                    <span class="input-group-addon btn default btn-file">
                                                        <span class="fileinput-new"> @lang('form.picture.select') </span>
                                                        <span class="fileinput-exists"> @lang('form.picture.change') </span>
                                                        <input type="file" name="picture">
                                                    </span>
                                                    <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> @lang('form.picture.remove') </a>
                                                </div>
                                                <p class="help-block">@lang('form.picture.help')</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <!-- Upazila -->
                                    <div class="form-group has-error-upazila">
                                        <label class="col-md-12 control-label">@lang('form.upazila.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <select id="upazila" class="form-control c-square c-theme c-subdistricts select_dropdown select_dropdown_double" name="upazila"
                                            data-action="{{route('subdistrict_unions_load')}}" data-target="#selectUnion"
                                            data-action-1="{{route('subdistrict_postoffices_load')}}" data-target-1="#postoffice" onkeypress="">
                                                <option value="0">@lang('form.upazila.select')</option>
                                                @foreach($subdistricts as $subdistrict)
                                                <option value="{{ $subdistrict->id }}" >{{ $subdistrict->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Union -->
                                    <div class="form-group has-error-union">
                                        <label class="col-md-12 control-label">@lang('form.union.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <select class="form-control c-square c-theme c-unions select_dropdown" name="union" id="selectUnion"
                                            data-action="{{route('union_wards_load')}}" data-target="#selectWard">
                                                <option value="0" data-union="">@lang('form.union.select')</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Ward -->
                                    <div class="form-group has-error-ward">
                                        <label class="col-md-12 control-label">@lang('form.ward.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <select class="form-control c-square c-theme c-unions" name="ward" id="selectWard">
                                                <option value="0" data-ward="">@lang('form.ward.select')</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Post Office-->
                                    <div class="form-group has-error-post">
                                        <label class="col-md-12 control-label">@lang('form.postoffice.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <select id="postoffice" class="form-control c-square c-theme select_dropdown" name="post" data-action="{{route('postoffice_postcodes_load')}}" data-target="#selectPostcode">
                                                <option value="0">@lang('form.postoffice.select')</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Village_bangla -->
                                    <div class="form-group has-error-village_bangla">
                                        <label class="col-md-12 control-label">@lang('form.village_bangla.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.village_bangla.placeholder')" name="village_bangla">
                                        </div>
                                    </div>

                                    <!-- Village -->
                                    <div class="form-group has-error-village">
                                        <label class="col-md-12 control-label">@lang('form.village.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.village.placeholder')" name="village">
                                        </div>
                                    </div>

                                    <!-- Birth Registration No -->
                                    <div class="form-group has-error-birth_reg_no">
                                        <label class="col-md-12 control-label">@lang('form.birth_reg_no.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.birth_reg_no.placeholder')" name="birth_reg_no">
                                        </div>
                                    </div>

                                    <!-- Birth Registration File -->
                                    <div class="form-group has-error-birth_file">
                                        <label class="col-md-12 control-label">@lang('form.birth_file.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                <div class="input-group input-large">
                                                    <div class="form-control c-square c-theme uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                                        <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                                        <span class="fileinput-filename"> </span>
                                                    </div>
                                                    <span class="input-group-addon btn default btn-file">
                                                        <span class="fileinput-new"> @lang('form.birth_file.select') </span>
                                                        <span class="fileinput-exists"> @lang('form.birth_file.change') </span>
                                                        <input type="file" name="birth_file">
                                                    </span>
                                                    <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> @lang('form.birth_file.remove') </a>
                                                </div>

                                                <span class="help-block"> @lang('form.birth_file.help') </span>
                                                <!-- <p class="help-block">@lang('form.birth_file.help')</p> -->
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Chairman / Mayor Certificate File -->
                                    <div class="form-group has-error-chairman_mayor">
                                        <label class="col-md-12 control-label">@lang('form.chairman_mayor.label')  <span class="c-font-red"> *</span> </label>
                                        <div class="col-md-12">
                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                <div class="input-group input-large">
                                                    <div class="form-control c-square c-theme uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                                        <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                                        <span class="fileinput-filename"> </span>
                                                    </div>
                                                    <span class="input-group-addon btn default btn-file">
                                                        <span class="fileinput-new"> @lang('form.chairman_mayor.select') </span>
                                                        <span class="fileinput-exists"> @lang('form.chairman_mayor.change') </span>
                                                        <input type="file" name="chairman_mayor">
                                                    </span>
                                                    <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> @lang('form.chairman_mayor.remove') </a>
                                                </div>
                                                <span class="help-block"> @lang('form.chairman_mayor.help') </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- National Id -->
                                    <div class="popup">
                                        <p class="popuptext" id="myPopup">
                                            @lang('form.nid.nid_popup_message')
                                        </p>
                                    </div>
                                    <div class="form-group has-error-nid">
                                        <label class="col-md-12 control-label">@lang('form.nid.label')</label>
                                        <div class="col-md-12">
                                            <input type="text" class="form-control c-square c-theme" placeholder="@lang('form.nid.placeholder')" name="nid">
                                        </div>
                                    </div>

                                    <!-- National Id File-->
                                    <div class="form-group has-error-nid_file">
                                        <label class="col-md-12 control-label">@lang('form.nid_file.label')</label>
                                        <div class="col-md-12">
                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                <div class="input-group input-large">
                                                    <div class="form-control c-square c-theme uneditable-input input-fixed input-medium" data-trigger="fileinput">
                                                        <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                                        <span class="fileinput-filename"> </span>
                                                    </div>
                                                    <span class="input-group-addon btn default btn-file">
                                                        <span class="fileinput-new"> @lang('form.nid_file.select') </span>
                                                        <span class="fileinput-exists"> @lang('form.nid_file.change') </span>
                                                        <input type="file" name="nid_file">
                                                    </span>
                                                    <a href="javascript:;" class="input-group-addon btn red fileinput-exists" data-dismiss="fileinput"> @lang('form.nid_file.remove') </a>
                                                </div>
                                                <span class="help-block"> @lang('form.nid_file.help') </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group c-margin-t-40">
                                        <div class="col-sm-offset-5 col-md-7">
                                            <button type="button" id="form-submit" class="btn c-btn-blue c-btn-square c-btn-bold c-btn-uppercas">@lang('form.submit_form')</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

<!-- ................... Preview of application  ........................-->

            <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
             data-backdrop="static" data-keyboard="false" aria-hidden="true" style="display: none;">
                <div class="modal-dialog modal-lg ">
                    <div class="modal-content c-square">
                        <div class="modal-header">
                            <button type="button" class="close" id="closePreviewModal" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                            <h4 class="modal-title" id="myLargeModalLabel"> </h4>
                        </div>
                        <div class=" modal-body c-bg-grey">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="portlet light profile-sidebar-portlet bordered c-bg-white">
                                        <div class="profile-userpic text-center">
                                                <p id="picture_modal" ></p>
                                        </div>
                                        <div class="profile-usertitle c-center">

                                            <div id="name_modal" class="profile-usertitle-name">  </div>
                                            <div  id="name_eng_modal" class="profile-usertitle-name">  </div>
                                            <div id="dob_modal"  class="profile-usertitle-job"><span class="profile-usertitle-global">@lang('form.birth.label'): </span></div>
                                            <br>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8 ">
                                    <div class="portlet light bordered c-bg-white">

                                        <div class="portlet-body">
                                            <div class="row">
                                                <div class="form-horizontal form-info">
                                                    <div class="col-md-12">
                                                        <a class="btn-note" data-target="#note-modal" data-toggle="modal" style="opacity: 0"> &nbsp; </a>
                                                        <hr>
                                                    </div>
                                                    <!--Certificate User Image-->
                                                    <div class="col-md-6">

                                                        <!--Certificate National Id-->
                                                        <div class="form-group">
                                                            <label id="nid_label" class="col-md-6 control-label"><span class="profile-usertitle-global"> @lang('form.nid.label'):</span></label>
                                                            <div class="col-md-6">
                                                                <p id="nid_modal" class="form-control-static">  </p>
                                                            </div>
                                                        </div>

                                                        <!--Certificate Birth Certificate-->
                                                        <div class="form-group">
                                                            <label id="birth_reg_no_label"class="col-md-6 control-label"><span class="profile-usertitle-global">@lang('form.birth_reg_no.label'):</span></label>
                                                            <div class="col-md-6">
                                                                <p id="birth_reg_no_modal"class="form-control-static">  </p>
                                                            </div>
                                                        </div>
                                                        <!--Certificate Birth Certificate-->
                                                        <div class="form-group">
                                                            <label id="mobile_label" class="col-md-6 control-label "><span class="profile-usertitle-global">@lang('form.mobile.label'): </span></label>
                                                            <div class="col-md-6">
                                                                <p id="mobile_modal" class="form-control-static">  </p>
                                                            </div>
                                                        </div>
                                                        <!--Certificate Birth Certificate-->
                                                        <div class="form-group">
                                                            <label id="email_label" class="col-md-6 control-label "><span class="profile-usertitle-global">@lang('form.email.label'): </span></label>
                                                            <div class="col-md-6">
                                                                <p id="email_modal" class="form-control-static">  </p>
                                                            </div>
                                                        </div>
                                                        <!--Certificate Tribal Type-->
                                                        <div class="form-group hide">
                                                            <label id="tribal_type" class="col-md-6 control-label"><span class="profile-usertitle-global">@lang('form.tribal.label'):</span></label>
                                                            <div class="col-md-6">
                                                                <p id="tribal_type_modal" class="form-control-static"> </p>
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label id="marital_status_label" class="col-md-6 control-label"><span class="profile-usertitle-global">@lang('form.marital_status.label'):</span></label>
                                                            <div class="col-md-6">
                                                                <p id="marital_status_modal" class="form-control-static"> </p>
                                                            </div>
                                                        </div>


                                                    </div>

                                                    <div class="col-md-6">

                                                        <!--Certificate Father Name-->
                                                        <!--Certificate Gender-->
                                                        <div class="form-group">
                                                            <label id="gender_label" class="col-md-6 control-label"><span class="profile-usertitle-global"> @lang('form.gender.label'):</span></label>
                                                            <div class="col-md-6">
                                                                <p id="gender_modal" class="form-control-static"> </p>
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label id="father_label" class="col-md-6 control-label"><span class="profile-usertitle-global">Father Name:</span></label>
                                                            <div class="col-md-6">
                                                                <p id="father_eng_modal" class="form-control-static">  </p>
                                                            </div>
                                                        </div>

                                                        <!--Certificate Father Name Bangla-->
                                                        <div class="form-group">
                                                            <label id="father_label" class="col-md-6 control-label "><span class="profile-usertitle-global">বাবার নাম:</span></label>
                                                            <div class="col-md-6">
                                                                <p id="father_modal" class="form-control-static"></p>
                                                            </div>
                                                        </div>

                                                        <!--Certificate Mother Name-->
                                                        <div class="form-group">
                                                            <label id="mother_label" class="col-md-6 control-label"><span class="profile-usertitle-global">Mother Name:</span></label>
                                                            <div class="col-md-6">
                                                                <p id="mother_eng_modal" class="form-control-static"></p>
                                                            </div>
                                                        </div>

                                                        <!--Certificate Mother Name Bangla-->
                                                        <div class="form-group">
                                                            <label id="mother_label" class="col-md-6 control-label"><span class="profile-usertitle-global">মাতার নাম:</span></label>
                                                            <div class="col-md-6">
                                                                <p id="mother_modal" class="form-control-static"> </p>
                                                            </div>
                                                        </div>

                                                        <!--Certificate Husband Name-->
                                                        <div class="form-group hide">
                                                            <label id="husband_label" class="col-md-6 control-label"><span class="profile-usertitle-global">Husband Name:</span></label>
                                                            <div class="col-md-6">
                                                                <p id="husband_eng_modal" class="form-control-static">  </p>
                                                            </div>
                                                        </div>

                                                        <!--Certificate Husband Name Bangla-->
                                                        <div class="form-group hide">
                                                            <label id="husband_label" class="col-md-6 control-label"><span class="profile-usertitle-global">স্বামীর নাম:</span></label>
                                                            <div class="col-md-6">
                                                                <p id="husband_modal" class="form-control-static">  </p>
                                                            </div>
                                                        </div>

                                                    </div>

                                                </div>
                                            </div>
                                            <!-- END PAGE BASE CONTENT -->
                                        </div>


                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">

                                    <div class="portlet light bordered c-bg-white c-margin-t-20">

                                        <div class="portlet-body">
                                            <div class="row">
                                                <div class="form-horizontal form-info">

                                                    <div class="col-md-4">
                                                        <!--District-->
                                                        <div class="form-group">
                                                            <label id="upazila_label" class="col-md-4 control-label"><span class="profile-usertitle-global">@lang('form.upazila.label'):</span></label>
                                                            <div class="col-md-8">
                                                                <p id="upazila_modal" class="form-control-static"> </p>
                                                            </div>
                                                        </div>

                                                        <!--Post Office-->
                                                        <div class="form-group">
                                                            <label id="postoffice_label" class="col-md-4 control-label"><span class="profile-usertitle-global"> @lang('form.postoffice.label'):</span></label>
                                                            <div class="col-md-8">
                                                                <p id="postoffice_modal" class="form-control-static"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <!--Sub District-->
                                                        <div class="form-group">
                                                            <label id="union_label" class="col-md-4 control-label"><span class="profile-usertitle-global">@lang('form.union.label'):</span></label>
                                                            <div class="col-md-8">
                                                                <p id="union_modal" class="form-control-static">  </p>
                                                            </div>
                                                        </div>

                                                        <!--Ward-->
                                                        <div class="form-group">
                                                            <label id="ward_label" class="col-md-4 control-label"><span class="profile-usertitle-global">@lang('form.ward.label'):</span></label>
                                                            <div class="col-md-8">
                                                                <p id="ward_modal" class="form-control-static"> </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <!--Union-->
                                                        <div class="form-group">
                                                            <label id="village_label" class="col-md-4 control-label"><span class="profile-usertitle-global">Village:</span></label>
                                                            <div class="col-md-8">
                                                                <p id="village_eng_modal" class="form-control-static"> </p>
                                                            </div>
                                                        </div>

                                                        <!--Certificate Village-->
                                                        <div class="form-group">
                                                            <label id="village_label" class="col-md-4 control-label"><span class="profile-usertitle-global">গ্রাম:</span></label>
                                                            <div class="col-md-8">
                                                                <p id="village_modal" class="form-control-static"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- END PAGE BASE CONTENT -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">

                                    <div class="portlet light bordered c-bg-white c-margin-t-20">

                                        <div class="portlet-body">
                                            <div class="row">
                                                <div class="form-horizontal form-info">

                                                    <div class="col-md-4">
                                                        <!--Birth_file-->
                                                        <div class="form-group">
                                                            <label id="birth_file_label" class="col-md-4 control-label"><span class="profile-usertitle-global">@lang('form.birth_file.label'):</span></label>
                                                            <div class="col-md-4">
                                                                <p id="birth_file_modal" class="form-control-static"> </p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <!--NID_-->
                                                        <div class="form-group">
                                                            <label id="nid_file_label" class="col-md-4 control-label"><span class="profile-usertitle-global">@lang('form.nid_file.label'):</span></label>
                                                            <div class="col-md-4">
                                                                <p id="nid_file_modal" class="form-control-static"> </p>
                                                            </div>
                                                        </div>

                                                    </div>

                                                    <div class="col-md-4">
                                                        <!--chairman_file-->
                                                        <div class="form-group">
                                                            <label id="chairman_mayor_label" class="col-md-4 control-label"><span class="profile-usertitle-global">@lang('form.chairman_mayor.label'):</span></label>
                                                            <div class="col-md-4">
                                                                <p id="chairman_mayor_modal" class="form-control-static"></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12 c-center c-margin-b-20">
                                                        <hr>
                                                        <button type="button" id="preview-submit" class="btn c-theme-btn c-btn-square c-btn-uppercase c-btn-bold">@lang('form.submit_form')</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- END PAGE BASE CONTENT -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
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
<!-- END: THEME SCRIPTS -->

<!-- BEGIN: PAGE SCRIPTS -->
<script src="/assets/plugins/moment.min.js" type="text/javascript"></script>
<script src="/assets/plugins/bootstrap-daterangepicker/daterangepicker.min.js" type="text/javascript"></script>
<script src="/assets/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js" type="text/javascript"></script>
<script src="/assets/plugins/bootstrap-timepicker/js/bootstrap-timepicker.min.js" type="text/javascript"></script>
<script src="/assets/plugins/bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js" type="text/javascript"></script>
<script src="/assets/plugins/bootstrap-fileinput/bootstrap-fileinput.js" type="text/javascript"></script>
<script src="/assets/demos/default/js/scripts/pages/datepicker.js" type="text/javascript"></script>
<script src="/js/apply.js" type="text/javascript"></script>
<!-- END: PAGE SCRIPTS -->
<script>
$(document).ready(function() {
    App.init(); // init core
    $(".has-error-tribal").addClass("hide");
});
</script>
@endsection
