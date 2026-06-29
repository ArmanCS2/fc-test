$(function () {
    $.ajax({
        type: "POST",
        url: BASE_URL + "settings/getSetting",
        dataType: "json",
        data: "title=season",
        success: function (response) {
            if(response.status === "success"){
                $('#match-season').val(response.data.value);
            }
        }
    });
    $('#match-btn').on('click', function (e) {
        var loading = Ladda.create(this);
        loading.start();
        $.ajax({
            type: 'POST',
            url: BASE_URL + "matches/setMatchTime",
            dataType: "json",
            data: "season=" + $('#match-season').val() + "&hour=" + $('#match-hour').val(),
            success: function (response) {
                if(response.status === "success")
                    bootbox.alert("Done");
            }
        }).always(function () {
            loading.stop();
        });
    });
    $('#match-inc').on('click', function (e) {
        var matchH = $('#match-hour');
        matchH.val(parseInt(matchH.val())+ 1);
    });
    $('#match-dec').on('click', function (e) {
        var matchH = $('#match-hour');
        matchH.val(parseInt(matchH.val()) - 1);
    });
});