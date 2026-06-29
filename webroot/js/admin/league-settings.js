var dateFormat = "%Y/%m/%d %H:%M";
$(function() {

    $('#create-datePicker').val(Date("Y/m/d H:M"));
    $.ajax({
        type: "POST",
        url: BASE_URL + "settings/getSetting",
        dataType: "json",
        data: "title=season",
        success: function (response) {
            if(response.status === "success"){
                $('#remove-season').val(response.data.value);
            }
        }
    });

    Calendar.setup({
        inputField     :    "create-datePicker",   // id of the input field
        button         :    "create-datePicker",   // trigger for the calendar (button ID)
        ifFormat       :    dateFormat,  // format of the input field
        dateType	     :	  'gregorian',
        weekNumbers    :    false,
        showsTime : true
    });

    $('#remove-btn').on('click', function (e) {
        var loading = Ladda.create(this);
        loading.start();
        $.ajax({
            type: 'POST',
            url: BASE_URL + "leagues/deleteLeague",
            dataType: "json",
            data: "season=" + $('#remove-season').val(),
            success: function (response) {
                if(response.status === "success")
                    bootbox.alert("Done");
                else
                    bootbox.alert(response.message);
            }
        }).always(function () {
            loading.stop();
        });
    });
    $('#create-btn').on('click', function (e) {
        var loading = Ladda.create(this);
        loading.start();
        var startTime = toTimestamp($('#create-datePicker').val());
        $.ajax({
            type: 'POST',
            url: BASE_URL + "leagues/createLeague",
            dataType: "json",
            data: "startTimeLeague=" + startTime,
            success: function (response) {
                if(response.status === "success") {
                    bootbox.alert("Done");
                    bootbox.alert("New season is " + response.data.season);
                }
                else
                    bootbox.alert(response.message);
            }
        }).always(function () {
            loading.stop();
        });
    });
});

function toTimestamp(strDate){
    var datum = Date.parse(strDate);
    return datum/1000;
}

function formatDate(value)
{
    // return value.getMonth()+1 + "/" + value.getDate() + "/" + value.getYear();
    return value.getFullYear() + "/" + (parseInt(value.getMonth())+1) + "/" + value.getDate() + " " + value.getHours() + ":" + value.getMinutes();
}