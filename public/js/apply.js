$(".c-radio").on("change", function () {
    var lang = $("input[name=preferred_lang]:checked").val();
    var tribal = $("input[name=type]:checked").val();
    var gender = $("input[name=gender]:checked").val();
    var marital_status = $("input[name=marital_status]:checked").val();
    var print_status = $("input[name=print_status]:checked").val();
    if (gender == "female" && marital_status == "married") {
        if ($(".has-error-husband").hasClass("hide") || $(".has-error-husband_bangla").hasClass("hide") || $(".has-error-print_status").hasClass("hide")) {
            $(".has-error-husband").removeClass("hide");
            $(".has-error-husband_bangla").removeClass("hide");
            $(".has-error-print_status").removeClass("hide");
        }
    } else {
        if (!$(".has-error-husband").hasClass("hide") || !$(".has-error-husband_bangla").hasClass("hide") || !$(".has-error-print_status").hasClass("hide")) {
            $(".has-error-husband").addClass("hide");
            $(".has-error-husband_bangla").addClass("hide");
            $(".has-error-print_status").addClass("hide");
        }
    }
    if (tribal == "tribal") {
        if ($(".has-error-tribal").hasClass("hide")) {
            $(".has-error-tribal").removeClass("hide");
        }
    } else {
        if (!$(".has-error-tribal").hasClass("hide")) {
            $(".has-error-tribal").addClass("hide");
        }
    }
});

/**********************  Number field varifier **********************/
$('input[name="mobile"]').keyup(function () {
    var val = $(this).val();
    var max_size = 11;
    $('input[name="mobile"]').val(validateInputAsNumber(val, max_size));
});

$('input[name="birth_reg_no"]').keyup(function () {
    var val = $(this).val();
    var max_size = 17;
    $('input[name="birth_reg_no"]').val(validateInputAsNumber(val, max_size));
});

$('input[name="nid"]').keyup(function () {
    var val = $(this).val();
    var max_size = 17;
    $('input[name="nid"]').val(validateInputAsNumber(val, max_size));
});

/******************** To show files (images) in preview modal ************************/
$('input[type=file][name="picture"]').change(function (event) {
    if (event.target.files[0]) {
      if(checkFileExtension(event.target.files[0].name)!=""){
        var tmppath_picture = URL.createObjectURL(event.target.files[0]);
        $('#picture_modal').html('<img src="' + tmppath_picture + '" height="150px" width="150px" alt="' + tmppath_picture + '">');
      }else{
        $('#picture_modal').html('');
      }
    }
});

$('input[type=file][name="birth_file"]').change(function (event) {
    if (event.target.files[0]) {
      var extension = checkFileExtension(event.target.files[0].name);
      if(extension != ""){
        var tmppath_birth_file = URL.createObjectURL(event.target.files[0]);
        if(extension == "pdf"){
          $('#birth_file_modal').html('<object data="' + tmppath_birth_file + '" type="application/pdf" width="100%" height="100%" internalinstanceid="4">');
        }else{
          $('#birth_file_modal').html('<img src="' + tmppath_birth_file + '" height="auto" width="100%" alt="' + tmppath_birth_file + '">');
        }
      }else{
        $('#birth_file_modal').html('');
      }
    }
});

$('input[type=file][name="nid_file"]').change(function (event) {
    if (event.target.files[0]) {
      var extension = checkFileExtension(event.target.files[0].name);
      if(extension != ""){
        var tmppath_nid_file = URL.createObjectURL(event.target.files[0]);
        if(extension == "pdf"){
          $('#nid_file_modal').html('<object data="'+tmppath_nid_file+'" type="application/pdf" width="100%" height="100%" internalinstanceid="4">');
        }else{
          $('#nid_file_modal').html('<img src="' + tmppath_nid_file + '" height="auto" width="100%" alt="' + tmppath_nid_file + '">');
        }
      }else{
        $('#nid_file_modal').html('');
      }
    }
});

$('input[type=file][name="chairman_mayor"]').change(function (event) {
    if (event.target.files[0]) {
      var extension = checkFileExtension(event.target.files[0].name);
      if(extension != ""){
        var tmppath_chairman_mayor = URL.createObjectURL(event.target.files[0]);
        if(extension == "pdf"){
          $('#chairman_mayor_modal').html('<object data="'+tmppath_chairman_mayor+'" type="application/pdf" width="100%" height="100%" internalinstanceid="4">');
        }else{
          $('#chairman_mayor_modal').html('<img src="' + tmppath_chairman_mayor + '" height="auto" width="100%" alt="' + tmppath_chairman_mayor + '">');
        }
      }else{
        $('#chairman_mayor_modal').html('');
      }
    }
});

function checkFileExtension(input) {
    var extension = input.split('.').pop().toLowerCase(); // image/jpg, image/png, image/jpeg...
    // allow jpg, png, jpeg, bmp, gif,
    if ($.inArray(extension, ['gif', 'png', 'jpg', 'jpeg', 'bmp', 'pdf']) == -1) {
        return "";
    }
    return extension;
}

/* Show NID Popup */
$('input[name="nid"]').mouseenter(function () {
    $('#myPopup').toggleClass('popuptext');
});
$('input[name="nid"]').mouseleave(function () {
    $('#myPopup').toggleClass('popuptext');
});

/********************************* For Preview ***************************************/
function successAjaxForm(response) {
    validationCheck(response);
    if (response.success) {
        $(".form-group").removeClass("has-error").children("div").children(".help-block").remove();
        if (response.data.redirect_to) {
            window.location.replace(response.data.redirect_to);
        }
        preview();
        $('.bs-example-modal-lg').modal('show');
    } else {
        if(response.message.length > 0){
            appAlert(response.message, 'danger');
        }
    }
}

function failedAjaxForm(response) {
    appAlert(response.message, "danger");
}

$('#ajaxFormMain').on("submit", function (e) {
    e.preventDefault();
    let form_data = new FormData(this);
    let form = $(this);
    form_data.url = form.children('input[name="_action"]').val();
    form_data.method = form.children('input[name="_method"]').val();
    form_data.preview = window.prefiew;
    if (!window.prefiew) {
        if(typeof $('#ajaxFormMain').children('input[name="tracking_id"]').val() != 'undefined') {
            if ($('#ajaxFormMain').children('input[name="tracking_id"]').val() == "null") {
                form_data.url = form_data.url.replace("/store", "/validate");
            } else {
                form_data.url = form_data.url.replace("/certificate/update", "/apply/validate");
            }
        }
    }
    callFormAjax(form_data, 'successAjaxForm:failedAjaxForm');
});

$("#form-submit").on("click", function (e) {
    e.preventDefault();
    window.prefiew = false;
    $('#ajaxFormMain').submit();
    return false;
});

$("#preview-submit").on("click", function (e) {
    e.preventDefault();
    window.prefiew = true;
    $('.modal').hide();
    $('.modal-backdrop').hide();
    $('#ajaxFormMain').submit();
});

/**********************  Application preview **********************/
function preview() {
    // Tribal Or Non Tribal
    preferred_tribal = $('input[name="type"]:checked').next().text().trim();

    // Married Or Unmarried
    marital_status = $('input[name="marital_status"]:checked').next().text().trim();

    // Gender
    gender = $('input[name="gender"]:checked').next().text().trim();

    /*------------------ Drop Down  ---------------------*/
    var upazila = $('#upazila').children('option:selected').text();
    var postoffice = $('#postoffice').children('option:selected').text();
    var union = $('#selectUnion').children('option:selected').text();
    var ward = $('#selectWard').children('option:selected').text();
    var delivery_point = $('#delivery_point').children('option:selected').text();
    var postcode = $('#selectPostcode').children('option:selected').text();
    var tribal_type = $('#tribal_type').children('option:selected').text();

    /*------------------ Store Data in variable  ---------------------*/
    var type = $('input[name="type"]').val();
    var name = $('input[name="name"]').val();
    var name_bangla = $('input[name="name_bangla"]').val();
    var father = $('input[name="father"]').val();
    var father_bangla = $('input[name="father_bangla"]').val();
    var mother = $('input[name="mother"]').val();
    var mother_bangla = $('input[name="mother_bangla"]').val();
    var husband = $('input[name="husband"]').val();
    var husband_bangla = $('input[name="husband_bangla"]').val();
    var mobile = $('input[name="mobile"]').val();
    var dob = $('input[name="birth_date"]').val();
    var village = $('input[name="village"]').val();
    var village_bangla = $('input[name="village_bangla"]').val();

    var email = $('input[name="email"]').val();
    var nid = $('input[name="nid"]').val();
    if(nid == ""){
        nid="NA";
    }
    var birth_reg_no = $('input[name="birth_reg_no"]').val();

    if (husband != "" || husband_bangla != "") {
        if($('#husband_eng_modal').parent().parent().hasClass('hide')){
            $('#husband_modal').parent().parent().removeClass('hide');
            $('#husband_eng_modal').parent().parent().removeClass('hide');
        }
    } else {
        if(!$('#husband_eng_modal').parent().parent().hasClass('hide')){
            $('#husband_modal').parent().parent().addClass('hide');
            $('#husband_eng_modal').parent().parent().addClass('hide');
        }
    }
    if (preferred_tribal == 'yes' || preferred_tribal == 'হ্যাঁ') {
        if($('#tribal_type_modal').parent().parent().hasClass('hide')){
            $('#tribal_type_modal').parent().parent().removeClass('hide');
        }
    } else {
        if(!$('#tribal_type_modal').parent().parent().hasClass('hide')){
            $('#tribal_type_modal').parent().parent().addClass('hide');
        }
    }
    if (email != "") {
        if ($(".email-name").hasClass("hide")) {
            $(".email-name").removeClass("hide");
        }
    } else {
        if (!$(".email-name").hasClass("hide")) {
            $(".email-name").addClass("hide");
        }
    }

    /*------------------ View Data in Modal preview  ---------------------*/
    $('#name_modal').html(name_bangla);
    $('#father_modal').html(father_bangla);
    $('#mother_modal').html(mother_bangla);
    $('#husband_modal').html(husband_bangla);
    $('#name_eng_modal').html(name);
    $('#father_eng_modal').html(father);
    $('#mother_eng_modal').html(mother);
    $('#husband_eng_modal').html(husband);
    $('#type_modal').html(preferred_tribal);
    $('#gender_modal').html(gender);
    $('#tribal_type_modal').html(tribal_type);
    $('#dob_modal').html(dob);
    $('#marital_status_modal').html(marital_status);
    $('#mobile_modal').html(mobile);
    $('#email_modal').html(email);
    $('#upazila_modal').html(upazila);
    $('#union_modal').html(union);
    $('#ward_modal').html(ward);
    $('#postoffice_modal').html(postoffice);
    $('#village_modal').html(village_bangla);
    $('#village_eng_modal').html(village);
    $('#nid_modal').html(nid);
    $('#birth_reg_no_modal').html(birth_reg_no);

}
