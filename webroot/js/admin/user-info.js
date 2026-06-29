var fc = fc || {};
/**
 * Created by Hamid-laptop on 11/8/14.
 */
$(function () {
    $('.get-data').on('click', function (e) {
        submitform(e,this);
    });

    $('#inputEmailorID').keypress(function (e) {
        if (e.which == 13) {
            submitform(e, this);
        }
    });

    $('#edit-data').on('click', function (e) {

            var loading = Ladda.create(this);
            loading.start();
            editUserData(loading);

        e.preventDefault();
    });

    $('#requset-to-superadmin').on('click', function (e) {

        var loading = Ladda.create(this);
        loading.start();
        submitrequest(loading);

        e.preventDefault();
    });

    //decide according to user role which button and inputs show
    auth();


    //fill and simulate click event when url have frgment parameters
    userHash();

    $(window).on('hashchange', function(e){
        userHash();
    });
})


function submitform(e, thisObj){

    var userIdentifier = $("#inputEmailorID").val();
    if(userIdentifier) {
        var loading = Ladda.create(thisObj);
        loading.start();

        getUserData(userIdentifier, loading);

    }

    e.preventDefault();
}

function userHash() {
    if(window.location.hash.length > 1) {
        var hash = window.location.hash.substr(1);
        $("#inputEmailorID").val(hash);
        $('.get-data').click();
    }
}

function auth(){

    if(USER_ROLE=='admin'){

        $('#edit-data').hide();
        $('#email').attr('disabled', 'disabled');
        $('#pwd').attr('disabled', 'disabled');
    }

    if(USER_ROLE=='superadmin'){
        $('#requset-to-superadmin').hide();
        if($('#penaltyexplanation').val())
         $('#penaltyexplanation').attr('disabled', 'disabled');
        else
        {
            $('#penaltyexplanation,#explaination').hide();
        }
    }

}

 function getUserData(userIdentifier, loading){

     $.ajax({
         type: "POST",
         url: BASE_URL + "users/getUserInfo",
         dataType: "json",
         data: {'userIdentifier':userIdentifier},
         success:  function(response)
         {
             if(response.status == 'success') {

                 $('#userinfoboxtest').show();
                 var data = response.data;

                 $('#user-player-table').html('');
                 $('#user-bank-table').html('');


                 if(typeof(data.User) != "undefined" && data.User !== null)
                     showUserInfo(data.User,data.Issue[0]);
                 if(typeof(data.Team[0]) !== "undefined" && data.Team[0])
                     showUserplayerTable(data);
                 if(typeof(data.Bank) != "undefined" && data.Bank !== null)
                     showBankTable(data.Bank);

                 fc.user = data;

             } else {
                 $('.userinfobox').hide();
                 //error or fail
                 if(response.message) {
                     bootbox.alert(response.message, function() {
                         console.log('Error');
                     });
                 }
             }

         }
     }).always(function() { loading.stop(); });
}

function showUserInfo(User,Issue){

    $('#id').text(User.id);
    $('#teamname').val(User.teamname);
    $('#email').val(User.username);
    $('#state').val(User.state);
    $('#penaltyexplanation').val('');
    $('#coin span').html(User.coin);
    $('#diamond span').html(User.diamond);
    $('#score span').html(User.score);
    $('#weeklyscore span').html(User.weeklyscore);
    $('#randd span').html(User.rndpoints);

    var issuecoin=0;
    var issuediamond=0;
    var issuescore=0;
    var issueweeklyscore=0;
    var issuernd=0;
    var issueexplanation='';

    if(typeof(Issue) != "undefined" && Issue !== null){
        issuecoin =Issue.coin;
        issuediamond=Issue.diamond;
        issuescore=Issue.score;
        issueweeklyscore=Issue.weeklyscore;
        issuernd=Issue.rnd;
        issueexplanation=Issue.content;
    }
    $('#penaltycoin').val(issuecoin);
    $('#penaltydiamond').val(issuediamond);
    $('#penaltyscore').val(issuescore);
    $('#penaltyweeklyscore').val(issueweeklyscore);
    $('#penaltyrnd').val(issuernd);
    $('#penaltyexplanation').text(issueexplanation);

}



function editUserData(loading){
    var user = fc.user || false;

    if(!user){
        return;
    }

    var id           = $('#id').text();
    var teamname     = $('#teamname').val();
    var email        = $('#email').val();
    var pwd          = $('#pwd').val();
    var state        = $('#state').val();
    var newcoin         = parseInt(user.User.coin) +         (!isNaN(parseInt($('#penaltycoin').val())) ? parseInt($('#penaltycoin').val()) : 0);
    var newdiamond      = parseInt(user.User.diamond) +      (!isNaN(parseInt($('#penaltydiamond').val())) ? parseInt($('#penaltydiamond').val()) : 0);
    var newscore        = parseInt(user.User.score) +        (!isNaN(parseInt($('#penaltyscore').val()))? parseInt($('#penaltyscore').val()) : 0);
    var newweeklyscore  = parseInt(user.User.weeklyscore) +  (!isNaN(parseInt($('#penaltyweeklyscore').val())) ?  parseInt($('#penaltyweeklyscore').val()) : 0);
    var newrndpoints    = parseInt(user.User.rndpoints) +    (!isNaN(parseInt($('#penaltyrndpoints').val())) ?  parseInt($('#penaltyrndpoints').val()) : 0);
    if(user.Issue[0])
        var issueid         = (!isNaN(parseInt(user.Issue[0].id)) ?  parseInt(user.Issue[0].id)  : '');
    else
        var issueid=0;


    var tsend ='id=' + id +
        '&teamname=' + teamname +
        '&email=' +email+
        '&pwd=' +pwd+
        '&state='+state+
        '&issueid='+issueid+
        '&newcoin='+newcoin+
        '&newdiamond='+newdiamond+
        '&newscore='+newscore+
        '&newweeklyscore='+newweeklyscore+
        '&newrndpoints='+newrndpoints;

    bootbox.confirm("Are you sure?", function(result) {
        if(result) {
            $.ajax({
                type: "POST",
                url: BASE_URL + "users/editUserData",
                dataType: "json",
                data: tsend,
                success:  function(response) {

                    $('.get-data').click();

                }
            }).always(function() { loading.stop(); });
        } else{
            loading.stop();
        }
    });

}


function submitrequest(loading){
    var user = fc.user || false;

    if(!user){
        return;
    }

    var userid          = $('#id').text();
    var newteamname     = $('#teamname').val();
    var newstate        = $('#state').val();
    var explaination    = $('#penaltyexplanation').val();
    var newcoin         = (!isNaN(parseInt($('#penaltycoin').val())) ? parseInt($('#penaltycoin').val()) : 0);
    var newdiamond      = (!isNaN(parseInt($('#penaltydiamond').val())) ? parseInt($('#penaltydiamond').val()) : 0);
    var newscore        = (!isNaN(parseInt($('#penaltyscore').val()))? parseInt($('#penaltyscore').val()) : 0);
    var newweeklyscore  = (!isNaN(parseInt($('#penaltyweeklyscore').val())) ?  parseInt($('#penaltyweeklyscore').val()) : 0);
    var newrndpoints    = (!isNaN(parseInt($('#penaltyrndpoints').val())) ?  parseInt($('#penaltyrndpoints').val()) : 0);

    var tsend ='userid=' + userid +
        '&teamname=' + newteamname +
        '&userstate='+newstate+
        '&newcoin='+newcoin+
        '&newdiamond='+newdiamond+
        '&newscore='+newscore+
        '&newweeklyscore='+newweeklyscore+
        '&explaination='+explaination+
        '&newrndpoints='+newrndpoints;

    bootbox.confirm("Are you sure to send request ?", function(result) {
        if(result) {
            $.ajax({
                type: "POST",
                url: BASE_URL + "issues/submitrequsest",
                dataType: "json",
                data: tsend,
                success:  function(response) {

                    $('.get-data').click();

                        bootbox.alert(response.message, function() {

                        });


                }
            }).always(function() { loading.stop(); });
        } else{
            loading.stop();
        }
    });

}



function getUserInfo(e, id, element) {
    e.preventDefault();
    bootbox.alert("Are you sure?", function() {
    });
}

function showUserplayerTable(data){


    $('#user-player-table').html( '<table cellpadding="0" cellspacing="0" border="0" class="display" id="userplayertable" width="95%"></table>' );

    var _players = data.Team[0].Userplayer;
    var _firstPlayer = _players[0];
    var _colomnTemp = [];
    //create title column
    for(var i in _firstPlayer){
        _colomnTemp.push({'data': i, title: i});
    }

    var num = 0;
    for (var i in _players) {
        _players[i] = $.extend({}, {row: ++num}, _players[i])
    }
    _colomnTemp.unshift({data: 'row', title:"#"});

    //add action column to table
    for(var i in _players) {
        _players[i].action  = '<div style="width: 120px;">' +
            '<a class="btn btn-primary ladda-button" data-size="l" data-style="slide-up" onclick="getUserInfo(event, ' + _players[i].id + ', this)" class="btn btn-primary btn-lg ladda-button"><span class="ladda-label">i</span></a>' +
            '<a style="margin: 10px;" class="btn btn-primary ladda-button" data-size="l" data-style="slide-up" onclick="deleteUserplayer(event, ' + _players[i].id + ', this)" class="btn btn-primary btn-lg ladda-button"><span class="ladda-label">d</span></a>' +
            '</div>';
    }

    _colomnTemp.splice(1, 0, {data: 'action', title: 'action'});

    //show User player info to table
    var table = $('#userplayertable').DataTable( {
        "data": _players,
        "columns": _colomnTemp,
        responsive: true
    });

    var column = table.column(2);
    column.visible(false);


}
function deleteUserplayer(e, userplayerid, element) {
    e.preventDefault();

    //loading init
    var loading = Ladda.create(element);
    loading.start();

    //TODO find best method in cakephp for translate in javascript files
    bootbox.confirm("Are you sure?", function(result) {
        if(result) {
            $.ajax({
                //beforeSend:ShowWaitDialog(),
                type: "POST",
                url: BASE_URL + "userplayers/deletuserplayer",
                dataType: "json",
                data: {'id':userplayerid},
                success:  function(response) {
                    console.log('ha ha ha')
                    var table = $('#userplayertable').dataTable();
                    var target_row = $(element).parents("tr").get(0); // this line did the trick
                    var aPos = table.fnGetPosition(target_row);

                    table.fnDeleteRow(aPos);

                }
            }).always(function() { loading.stop(); });
        } else{

            loading.stop();
        }
    });
}

/*
 *  state =0     dar entezar
 *  state =1     dar hale bar resi
 *  state =2     taeid shod
 *  state =3     taeid nashod
 *
 */
function showBankTable (banks){

    /*
     * type = 0  online
     * type = 1  card transfer
     * type = 2  bank fish
     * type = 3  IN Tell
     */
    $('#user-bank-table').html( '<table cellpadding="0" cellspacing="0" border="0" class="display" id="userbanktable" width="95%"></table>' );
    for (var i in banks){

        if(banks[i].type==0 ){
            banks[i].type='Online';
        }else if(banks[i].type==1 ){
            banks[i].type='Card transfer';
        }else if(banks[i].type==2 ){
            banks[i].type='Bank fish';
        }else if(banks[i].type==3 ){
            banks[i].type='IN';
        }

        var d = new Date(parseInt(banks[i].timereg) * 1000);
        banks[i].timereg= d.getJalaliFullYear() + '/' + d.getJalaliMonth() + '/' + d.getJalaliDate()+' - '+ d.getHours()+':'+ d.getMinutes()+':'+ d.getSeconds();
    }

    if(banks.length==0){
        return;
    }
    var _first = banks[0];
    var _colomnTemp = [];
    for(i in _first){
        if(_first.hasOwnProperty(i)) {
            _colomnTemp.push({'data': i, title: i});
        }
    }

    var num = 0;
    for (var i in banks) {
        banks[i] = $.extend({}, {row: ++num}, banks[i])
    }

    var table = $('#userbanktable').DataTable( {
        "data": banks,
        "columns": _colomnTemp,

        "fnCreatedRow": function( nRow, aData, iDataIndex ) {
            if ( aData.state == 2 )
            {
                $(nRow).addClass( 'green-row' );
            }
        },
        responsive: true
    });

    var column = table.column(1);
    column.visible(false);

    var banktable = $('#userbanktable').DataTable();
    //get column index for order table
    for(var i in _colomnTemp) {
        if(_colomnTemp[i].data == 'timereg') {
            var _timeRegIndex = i;
        }

        if(_colomnTemp[i].data == 'state') {
            var _stateIndex = i;
        }
    }

    //sort and draw table
    banktable.order( [[ _stateIndex, 'desc' ], [ _timeRegIndex, 'asc' ]] ).draw();

    var _payment={
        online: 0,
        cardtransfer: 0,
        bankfish: 0,
        tell: 0
    };

    /*
     *  state =0     dar entezar
     *  state =1     dar hale bar resi
     *  state =2     taeid shod
     *  state =3     taeid nashod
     *
     */
    for(var i in banks) {
        if(banks[i].type == 'Online') {
            _payment['online'] += parseInt(banks[i].money);
        }else if(banks[i].type == 'Card transfer') {
            _payment['cardtransfer'] += parseInt(banks[i].money);
        }else if(banks[i].type == 'Bank fish') {
            _payment['bankfish'] += parseInt(banks[i].money);
        }else if(banks[i].type == 'IN') {
            _payment['tell'] += parseInt(banks[i].money);
        }

    }

    var _totalpayment= _payment['online']+ _payment['cardtransfer']+_payment['bankfish']+_payment['tell'];

    $('#online-payment span').html(_payment['online']);
    $('#cardtransfer-payment span').html(_payment['cardtransfer']);
    $('#bankfish-payment span').html(_payment['bankfish']);
    $('#in-payment span').html(_payment['tell']);
    $('#total-payment span').html(_totalpayment);


}