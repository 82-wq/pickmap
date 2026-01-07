"use client"

/***
 * Developed by Mehrdad Shirvan
 * GitHub:  https://github.com/mehrdadshirvan
 * Only For VisaPickMap Web
 * about: Converting Date mildai <=> jalali  | format converting (Y/m/d)
 * use server API 1: /api/micro-service/convert-miladi-to-jalali
 * use server API 2: /api/micro-service/convert-jalali-to-miladi
 */


function ConvertDateMiladiToJalali(date, targetTagID) {
    if (!checkNotNull(date)) return false;
    let parameters = `date=${date}`;
    let url = `/api/micro-service/convert-miladi-to-jalali?${parameters}`
    OpenRequest(url, null, function(response) {
        document.getElementById(targetTagID).value = JSON.parse(response)?.data;
    });
}

function ConvertDateJalaliToMiladi(date, targetTagID) {
    if (!checkNotNull(date.toString())) return false;
    let parameters = `date=${date}`;
    let url = `/api/micro-service/convert-jalali-to-miladi?${parameters}`
    OpenRequest(url, null, function(response) {
        document.getElementById(targetTagID).value = JSON.parse(response)?.data;
    });
}


function checkNotNull(data) {
    if (data === 'undefined' || data === null || data === 'null') {
        return false
    } else {
        return true;
    }
}


function OpenRequest(url, parameters, callback) {
    let xhttp = new XMLHttpRequest();
    xhttp.open("GET", url, true);
    xhttp.onreadystatechange = function() {
        if (this.readyState === 4 && this.status === 200)
        {
            callback(this.response);
        }
    };
    xhttp.send();
    return xhttp;
}
