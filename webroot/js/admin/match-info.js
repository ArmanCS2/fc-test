var dateFormat = "%Y/%m/%d %H:%M";
var currentSeason = null;

$(function () {
    $.ajax({
        type: "POST",
        url: BASE_URL + "settings/getSetting",
        dataType: "json",
        data: "title=season",
        success: function (response) {
            if(response.status === "success"){
                currentSeason = response.data.value;
            }
        }
    });

    $('#get-match-data').on('click', function (e) {
        submitform(e, this);
    });

    $('#run-match').on('click', function (e) {
        submitformRunMatch(e, this);
    });
    $('#edit-data').on('click', function (e) {
        editData(e, this);
    });
    $('#current-season').on('click', function (e) {
       $('#season').val(currentSeason);
    });
    $('#current-league').on('click', function (e) {
        var homeId = $('#homeID').val();
        if(homeId == ""){
            bootbox.alert('Home ID is empty.');
            return;
        }
        getCurrentLeagueTable(homeId);

    });

    Calendar.setup({
        inputField     :    "matchTime-datePicker",   // id of the input field
        button         :    "matchTime-datePicker",   // trigger for the calendar (button ID)
        ifFormat       :    dateFormat,  // format of the input field
        dateType	     :	  'gregorian',
        weekNumbers    :    false,
        showsTime : true
    });
});

function submitform(e, thisObj) {
    var matchID = $('#matchID').val();
    if(matchID) {
        var loading = Ladda.create(thisObj);
        loading.start();
        getMatchData(matchID, loading);

    }

    e.preventDefault();
}


function submitformRunMatch(e, thisObj) {
    var matchID = $('#matchID').val();
    if(matchID) {
        var loading = Ladda.create(thisObj);
        loading.start();
        runMatch(matchID, loading);

    }

    e.preventDefault();
}

function editData(e, thisObj) {
    var matchId = $('#matchID').val();
    var homeId = $('#homeID').val();
    var awayId = $('#awayID').val();
    var matchtime = toTimestamp($('#matchTime-datePicker').val());
    var lseason = $('#season').val();
    var leagueId = $('#leagueId').val();
    var matchType = $('#matchtype').val();
    var state = $('#state').val();
    var loading = Ladda.create(thisObj);
    loading.start();
    var data = "matchId=" + matchId +
                "&homeId=" + homeId +
                "&awayId=" +awayId +
                "&matchtime=" + matchtime +
                "&season=" + lseason +
                "&leagueId=" + leagueId +
                "&matchtype=" + matchType +
                "&state=" + state;
    $.ajax({
        type: "POST",
        url:  BASE_URL + "matches/matchInfoUpdate",
        dataType: "json",
        data: data,
        success: function (response) {
            if(response.status === "success"){
                bootbox.alert("Done");
            }
            else if(response.message){
                bootbox.alert(response.message);
            }
            else
                bootbox.alert("Failed");
        }
    }).always(function () {
        loading.stop();
    });
}

function getMatchData(matchID, loading) {
    $.ajax({
        type: "POST",
        url: BASE_URL + "matches/matchInfo",
        dataType: "json",
        data: "matchId=" + matchID,
        success: function (response) {
            if(response.status === "success"){
                //console.log(response.data);
                var match = response.data.Match;
                $('#matchinfodata').show();
                $('#id').val(match.id);
                $('#leagueId').val(match.league_id);
                $('#homeID').val(match.home_team_id);
                $('#awayID').val(match.away_team_id);
                $('#matchTime-datePicker').val(formatDate(new Date(match.matchtime*1000)));
                $('#season').val(match.season);
                $('#matchtype').val(match.matchtype);
                $('#state').val(match.state);
            }
            else if (response.message){
                bootbox.alert(response.message);
            }
        }
    }).always(function () {
        loading.stop();
    })
}

function runMatch(matchID, loading) {
    $.ajax({
        type: "POST",
        url: BASE_URL + "matches/matchRunnerAdmin",
        dataType: "json",
        data: "matchId=" + matchID,
        success: function (response) {
            if(response.status === "success"){
                //console.log(response.data);
                bootbox.alert("Done");
            }
            else if (response.message){
                bootbox.alert(response.message);
            }
        }
    }).always(function () {
        loading.stop();
    })
}



function getCurrentLeagueTable(teamId) {
    $.ajax({
        type: "POST",
        url: BASE_URL + "Leaguetables/currentLeagueTableInfo",
        dataType: "json",
        data: "teamId=" + teamId,
        success: function (response) {
            if(response.status === "success"){
                var Leaguetable = response.data.Leaguetable;
                $('#leagueId').val(Leaguetable.league_id);
            }
            else if (response.message){
                bootbox.alert(response.message);
            }
        }
    })
}


function formatDate(value)
{
    // return value.getMonth()+1 + "/" + value.getDate() + "/" + value.getYear();
    return value.getFullYear() + "/" + (parseInt(value.getMonth())+1) + "/" + value.getDate() + " " + value.getHours() + ":" + value.getMinutes();
}

function toTimestamp(strDate){
    var datum = Date.parse(strDate);
    return datum/1000;
}