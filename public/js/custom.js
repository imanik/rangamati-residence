$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

// DEMO CALL: callAjax({url:'/',method:'GET'}, 'successFunction:failedFunction:alwaysFunction');
function callAjax(params = {}, callback_functions = "") {

    let functions = callback_functions.split(":");
    let success_function = functions[0];
    let error_function = functions[1];
    let always_function = functions[2];

    let url = params.url;
    let method = (params.method) ? params.method : "GET";
    let optional = (params.optional) ? params.optional : "";
    delete params.url;
    delete params.method;
    delete params.optional;

    $.ajax({
        xhr: function () {
            var xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function (evt) {
                if (evt.lengthComputable) {
                    var percentComplete = parseInt(evt.loaded / evt.total);
                    NProgress.set(percentComplete);
                }
            }, false);
            return xhr;
        },
        url: url,
        type: method,
        data: params
    }).done(function (response, status) {
        if (success_function !== undefined && success_function !== "") {
            if (optional != "") {
                response.optional = optional;
            }
            window[success_function](response, status);
        }
    }).fail(function (response, status) {
        if (error_function !== undefined && error_function !== "") {
            if (optional != "") {
                response.optional = optional;
            }
            window[error_function](response, status);
        }
    });
}

// DEMO CALL: callAjax({url:'/',method:'GET'}, 'successFunction:failedFunction:alwaysFunction');
function callFormAjax(params = {}, callback_functions = "") {
    let functions = callback_functions.split(":");
    let success_function = functions[0];
    let error_function = functions[1];
    let always_function = functions[2];

    let url = params.url;
    let method = (params.method) ? params.method : "GET";
    let optional = (params.optional) ? params.optional : "";
    delete params.url;
    delete params.method;
    delete params.optional;

    $.ajax({
        xhr: function () {
            var xhr = new window.XMLHttpRequest();
            xhr.upload.addEventListener("progress", function (evt) {
                if (evt.lengthComputable) {
                    var percentComplete = parseInt(evt.loaded / evt.total);
                    NProgress.set(percentComplete);
                }
            }, false);
            return xhr;
        },
        url: url,
        type: method,
        data: params,
        dataType: 'json',
        cache: false,
        contentType: false,
        processData: false
    }).done(function (response, status) {
        if (success_function !== undefined && success_function !== "") {
            if (optional != "") {
                response.optional = optional;
            }
            window[success_function](response, status);
        }
    }).fail(function (response, status) {
        if (error_function !== undefined && error_function !== "") {
            if (optional != "") {
                response.optional = optional;
            }
            window[error_function](response, status);
        }
    }).always(function (response) {
        if (always_function !== undefined && always_function !== "") {
            if (optional != "") {
                response.optional = optional;
            }
            window[always_function](response, status);
        }
    });
}

$.blockUI.defaults.css.border = 'none';
$.blockUI.defaults.css.padding = '15px';
$.blockUI.defaults.css.backgroundColor = '#000';
$.blockUI.defaults.css.borderRadius = '10px';
$.blockUI.defaults.css.opacity = .5;
$.blockUI.defaults.css.color = '#fff';

$(document).ajaxStart($.blockUI).ajaxStop($.unblockUI);

function appAlert(message, status) {
    var container = ".c-content-panel .c-body";
    var place = "prepend";
    status = (status !== 'undefined') ? status : 'danger';
    // alert(message);
    App.alert({
        type: status,
        icon: status,
        message: message,
        container: container,
        place: place
    });
}

function validationCheck(data) {
    if (data.validation) {
        $(".form-group").removeClass("has-error").children("div").children(".help-block").remove();
        var errors = data.errors;
        for (var field in errors) {
            var group = $(".has-error-" + field);
            if (group.length) {
                if (!group.hasClass("has-error")) {
                    group.addClass("has-error");
                }
                group.children("div").append("<span class='help-block'><strong>" + errors[field][0] + "</strong></span>");
            }
        }
    }
}
/*
 * Duplicate code
 * for those pages where apply.js is not added
 */
$('input[name="mobile"]').keyup(function () {
    var val = $(this).val();
    var max_size = 11;
    $('input[name="mobile"]').val(validateInputAsNumber(val, max_size));
});

function validateInputAsNumber(input, max_size) {
    var number_arr = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "0", "১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০"];
    var i;
    var output = "";
    if (input.length < max_size) {
        max_size = input.length;
    }
    for (i = 0; i < max_size; i++) {
        if ($.inArray(input.charAt(i), number_arr) != -1) {
            output = output + input.charAt(i);
        }
    }
    return output;
}

function successAjaxForm(response) {
    if (response.success) {
        $(".has-error").children(".help-block").remove();

        if (response.data !== undefined) {
            if (response.data.redirect_to !== undefined) {
                window.location = response.data.redirect_to;
            }else{
                if (response.message !== undefined && response.message !== "") {
                    appAlert(response.message, 'success');
                }
            }
        }
    } else if (response.validation) {
        validationCheck(response);
    } else {
        if (response.message !== undefined && response.message !== "") {
            appAlert(response.message, 'danger');
        }
    }
}

function failedAjaxForm(response) {
    if (response.message !== undefined && response.message !== "") {
        appAlert(response.message, 'danger');
    }
}

$("#ajaxForm, .ajaxForm").on("submit", function (e) {
    e.preventDefault();
    let form_data = new FormData(this);
    let form = $(this);
    form_data.url = form.children('input[name="_action"]').val();
    form_data.method = form.children('input[name="_method"]').val();
    let success = form.children('input[name="_success"]').val();
    let failed = form.children('input[name="_failed"]').val();

    success = (typeof(success) !== 'undefined' && success !== "") ? success : "successAjaxForm";
    failed = (typeof(failed) !== 'undefined' && failed !== "") ? failed : "failedAjaxForm";

    callFormAjax(form_data, success + ':' + failed);
});


function successChangeSelectOption(response) {
    let target = response.optional.target;
    var option_text = $(target + " option:first-child").html();
    html = '<option value="0">' + option_text + '</option>';
    $.each(response.data, function (index, value) {
        html += '<option value="' + value.id + '">' + value.name + '</option>';
    });
    $(target).html(html);
}

function failedChangeSelectOption(response) {
    if (response.message !== undefined && response.message !== "") {
        appAlert(response.message, 'danger');
    }
}

$(".select_dropdown").on("change", function (e) {
    e.preventDefault();
    let self = $(this);
    let params = {
        url: self.data('action'),
        method: 'POST',
        id: self.val(),
        optional: {
            target: self.data('target')
        }
    };
    callAjax(params, 'successChangeSelectOption:failedChangeSelectOption');
});

$(".select_dropdown_double").on("change", function (e) {
    e.preventDefault();
    let self = $(this);
    let params = {
        url: self.data('action-1'),
        method: 'POST',
        id: self.val(),
        optional: {
            target: self.data('target-1')
        }
    };
    callAjax(params, 'successChangeSelectOption:failedChangeSelectOption');
});

function successChangeLanguage(response) {
    window.location = window.location.href;
}

$("#changeLanguage").on("click", function () {
    let lang = $(this).data('id');
    let params = {
        'url': '/lang',
        'method': 'POST',
        'lang': lang
    }
    callAjax(params, 'successChangeLanguage');
});

$(document).ready(function () {
    NProgress.done();
});
