Date.prototype.getWeek = function (dowOffset) {
    dowOffset = typeof (dowOffset) == 'int' ? dowOffset : 0;
    var newYear = new Date(this.getFullYear(), 0, 1);
    var day = newYear.getDay() - dowOffset;
    day = (day >= 0 ? day : day + 7);
    var daynum = Math.floor((this.getTime() - newYear.getTime() -
        (this.getTimezoneOffset() - newYear.getTimezoneOffset()) * 60000) / 86400000);
    var weeknum;
    if (day < 4) {
        weeknum = Math.floor((daynum + day - 1) / 7) + 1;
        if (weeknum > 52) {
            nYear = new Date(this.getFullYear() + 1, 0, 1);
            nday = nYear.getDay() - dowOffset;
            nday = nday >= 0 ? nday : nday + 7;
            weeknum = nday < 4 ? 1 : 53;
        }
    } else {
        weeknum = Math.floor((daynum + day - 1) / 7);
    }
    weeking = (weeknum > 9) ? weeknum : '0' + weeknum;
    return weeking;
};

function submitForm(page, form) {
    var formData = new FormData();
    for (var i = 0; i < form.length; i++) {
        console.log(form.elements[i].type);
        if (form.elements[i].type == 'checkbox') {
            if (form.elements[i].checked) {
                formData.append(form.elements[i].name, form.elements[i].value);
            }
        } else if (form.elements[i].type == 'radio') {
            if (form.elements[i].checked) {
                formData.append(form.elements[i].name, form.elements[i].value);
            }
        } else {
            formData.append(form.elements[i].name, form.elements[i].value);
        }
    }
    $.ajax({
        type: 'POST',
        url: page,
        data: formData,
        processData: false,
        contentType: false
    }).done(function (data) {
        // console.log(data);
    });
}

function display(id, fname) {
    var http = new XMLHttpRequest();
    http.open('post', fname);
    http.onreadystatechange = function () {
        if (http.readyState == 4) {
            var response = http.responseText;
            document.getElementById(id).innerHTML = response;
        }
    }
    http.send(null);
}

function getYW(sdate, loc) {
    var date = new Date(sdate);
    var week = date.getWeek();
    var month = date.getMonth() + 1;
    var year = date.getFullYear();
    if (week == 1 && month == 12) {
        year = year + 1;
        var yearww = year + '' + week;
    } else {
        var yearww = year + '' + week;
    }
    // console.log(yearww);
    document.getElementById(loc).innerHTML = yearww;
}

function moreField(clone, to) {
    var newFields = document.getElementById(clone).cloneNode(true);
    newFields.id = '';
    newFields.style.display = 'block';
    var insertHere = document.getElementById(to);
    insertHere.parentNode.append(newFields, insertHere);
}

function tooltips() {
    $(function () {
        $('[data-toggle="tooltip"]').tooltip()
    })
}

function dataDisplay(id, fname, data) {
    var formData = new FormData();
    formData.append('data', data);
    var http = new XMLHttpRequest();
    http.open('post', fname);
    http.onreadystatechange = function () {
        if (http.readyState == 4) {
            var response = http.responseText;
            document.getElementById(id).innerHTML = response;
        }
    }
    http.send(formData);
}

function formatDate(date) {
    var d = new Date(date),
        month = '' + (d.getMonth() + 1),
        day = '' + d.getDate(),
        year = d.getFullYear();

    if (month.length < 2) month = '0' + month;
    if (day.length < 2) day = '0' + day;

    return [year, month, day].join('-');
}

function Loading(action) {
    if (action == "show") {
        $(".loading").attr("style", "display: block");
    }
    if (action == "close") {
        $(".loading").attr("style", "display: none");
    }
}

$(document).ready(function () {
    renewNumber();

    const forceKeyPressUppercase = (e) => {
        let el = e.target;
        let charInput = e.keyCode;
        if((charInput >= 97) && (charInput <= 122)) { // lowercase
          if(!e.ctrlKey && !e.metaKey && !e.altKey) { // no modifier key
            let newChar = charInput - 32;
            let start = el.selectionStart;
            let end = el.selectionEnd;
            el.value = el.value.substring(0, start) + String.fromCharCode(newChar) + el.value.substring(end);
            el.setSelectionRange(start+1, start+1);
            e.preventDefault();
          }
        }
      };
    
    document.querySelectorAll(".uc-text-smooth").forEach(function(current) {
        current.addEventListener("keypress", forceKeyPressUppercase);
    });
});

function number_format(number, sparator) {
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, sparator);
}

function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : event.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57) && charCode != 46)
        return false;
    return true;
}

function OnlyNumberKey(evt, data, limit) {
    var charCode = (evt.which) ? evt.which : event.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57) || charCode == 46)
        return false;

    if($(data).val().length == (limit-1)){
        return false;
    }
    
    return true;
}

function renewNumber() {
    $("input[data-type='number']").keyup(function (event) {
        // skip for arrow keys
        if (event.which >= 37 && event.which <= 40) {
            event.preventDefault();
        }
        var $this = $(this);
        var num = $this.val().replace(/,/gi, "");
        var num2 = num.split(/(?=(?:\d{3})+$)/).join(",");
        // console.log(num2);
        // the following line has been simplified. Revision history contains original.
        $this.val(num2);
    });
}

function modalLoading(msg = "processing", cancelBtn, cancelMsg ="This action is taking longer than usual", second = 5){
    $("#modal-close-theme").attr("style", "display:none");
    let time = second * 1000;
    $("#myModalBody").append(
        `<div id="loading_circle" class="col-12">
            <div class="text-center mt-3">
                <i class="fas fa-circle-notch fa-spin fa-7x"></i>
                <h4 class="mt-4">${msg}<span id="dot-load"></span></h4>
                <h5 id="alert-rto"></h5>
                <div id="alert-rto-cancel"></div>
            </div>
        </div>`
    );
    $('#alert-rto').hide();
    $('#alert-rto-cancel').hide();
    $('#alert-rto').html(cancelMsg);
    $('#alert-rto-cancel').html(cancelBtn);
    setTimeout(function (){ 
        $('#alert-rto').show();
        $('#alert-rto-cancel').show();
        Loading('close');
    }, time);
    let i = 0;
    setInterval(function(){ 
        (i != 4) ? $('#dot-load').append('.') : $('#dot-load').html('');
        (i == 4) ? i = 0 : i++;
    }, 750);
}

function closeModalLoading(){
    $("#modal-close-theme").removeAttr("style");
    $("#loading_circle").remove();
};

function setTheme(themeName) {
    localStorage.setItem('theme', themeName);
    document.documentElement.className = themeName;
}

function toggleTheme() {
    if ($("#chg_Themes").prop("checked")) {
        setTheme('ns-dark');
    } else {
        setTheme('ns-light');
    }
}

(function () {
    if (localStorage.getItem('theme') === 'ns-dark') {
        setTheme('ns-dark');
    } else {
        setTheme('ns-light');
    }
})();

function loop_ck() {
    let all_ck_editor = [];
    $('.chg-to-ck').each(function(i, v){
        ClassicEditor.create(document.querySelector(`#${v.id}`), {
            toolbar: [ 'bold', 'italic'],
        }).then( ckeditor => {
            all_ck_editor[`${v.id}`] = ckeditor;
        }).catch(error =>{
            console.error(error);
        });
    });
    return all_ck_editor;
}

let timeoutVar;
function jq_flasher(id, msg, type, timeout = 3){
    clearTimeout(timeoutVar);
    id = id.replace("#", "");
    $htmlSc = `<div class="alert alert-`+type+` alert-dismissible fade show" role="alert">`+msg+`
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>`;
    $("#"+id).html($htmlSc).hide();
    $("#"+id).fadeIn();
    if(timeout != 0){
        let duration = timeout * 1000;
        timeoutVar = setTimeout(function() {
            $("#"+id).hide( "slow", function() {
                $("#"+id).html(``).show();
            });
        }, duration);
    }
}