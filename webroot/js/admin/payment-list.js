/**
 * Created by Hamid-laptop on 11/8/14.
 */
$(function () {
    var d = new Date();
    var Today = JalaliDate.gregorianToJalali(d.getFullYear(), parseInt(d.getMonth() + 1), d.getDate());
    var TodayDay = parseInt(Today[2]);
    var TodayMonth = parseInt(Today[1]);
    var TodayYear = parseInt(Today[0]);
    $('#startday').val(TodayDay);
    $('#startmonth').val(TodayMonth);
    $('#startyear').val(TodayYear);
    $('#endday').val(TodayDay);
    $('#endmonth').val(TodayMonth);
    $('#endyear').val(TodayYear);


    $('#get-data').on('click', function (e) {

            var loading = Ladda.create(this);
            loading.start();

            getPaymentList(loading);
        e.preventDefault();
    })


});


function getPaymentList(loading){
    var start, end;
    start = JalaliDate.jalaliToGregorian($('#startyear').val(), $('#startmonth').val(), $('#startday').val());
    var d = new Date();
    d.setFullYear(start[0], start[1], start[2]);
    d.setHours($('#starthour').val(), $('#startmin').val(), 0, 0);
    start = Math.round(d.getTime()/1000);

    end = JalaliDate.jalaliToGregorian($('#endyear').val(), $('#endmonth').val(), $('#endday').val());
    var d = new Date();
    d.setFullYear(end[0], end[1], end[2]);
    d.setHours($('#endhour').val(), $('#endmin').val(), 0, 0);
    end = Math.round(d.getTime()/1000);

    var state=["0","2"]; //state 2 means user payed successfully

    var tsend = 'starttime=' + start +
        '&endtime=' +end+
        '&state='+state;

     $.ajax({
         type: "POST",
         url: BASE_URL + "banks/showPaymentList",
         dataType: "json",
         data: tsend,
         success:  function(response)
         {
             if(response.status == 'success') {

                 $('.infobox').show();
                 var data = response.data;
                 $('#user-payment-table').html( '<table cellpadding="0" cellspacing="0" border="0" class="display" id="userpaymenttable" width="95%"></table>' );


                 var _payments = data;
                 showPaymentTable(_payments);


             } else {
                 $('.infobox').hide();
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



/*
*  state =0     dar entezar
*  state =1     dar hale bar resi
*  state =2     taeid shod
*  state =3     taeid nashod
*
*/
function showPaymentTable (payments){
    var tmp = [];
    for(var i in payments) {
        var bank = payments[i].Bank;
        var user = payments[i].User;

        var merge = $.extend(false, {'teamname' : user.teamname}, bank);
        tmp.push(merge);
    }

    var data = tmp;
    var _first = data[0];
    var _colomnTemp = [];
    for(var i in _first){
        _colomnTemp.push({'data': i, title: i});
    }
    _colomnTemp.splice(1, 0, {data: 'action', title: 'action'});

    for(var i in data) {
        var action = '<div style="width: 120px;">';
        action += '<a href="' + BASE_URL + "admins/getuserinfo#" + data[i].id + '" target="_blank" class="btn btn-primary ladda-button" data-size="l" data-style="slide-up" class="btn btn-primary btn-lg ladda-button"><span class="ladda-label">i</span></a>';
        if(data[i].type==1 && data[i].state==0) {
            action += '<a style="margin: 10px;" class="btn btn-primary ladda-button" data-size="l" data-style="slide-up" onclick="paymentStateChanger(event, ' + data[i].id + ', this)" class="btn btn-primary btn-lg ladda-button"><span class="ladda-label">Accept</span></a>';
        }
        action += '</div>';

        data[i].action = action;
    }

    var num = 0;
    for (var i in data) {
        data[i] = $.extend({}, {row: ++num}, data[i])
    }
    _colomnTemp.unshift({data: 'row', title:"#"});
    /*
     * type = 0  online
     * type = 1  card transfer
     * type = 2  bank fish
     * type = 3  IN Tell
     */
    for (var i in data){

        if(data[i].type==0 ){
            data[i].type='Online';
        }else if(data[i].type==1 ){
            data[i].type='Card transfer';
        }else if(data[i].type==2 ){
            data[i].type='Bank fish';
        }else if(data[i].type==3 ){
            data[i].type='IN';
        }

        var d = new Date(parseInt(data[i].timereg) * 1000);
        data[i].timereg= d.getJalaliFullYear() + '/' + d.getJalaliMonth() + '/' + d.getJalaliDate()+'<br>'+ d.getHours()+':'+ d.getMinutes()+':'+ d.getSeconds();
    }


    $('#userpaymenttable').DataTable({
        "columnDefs": [
            {
                "targets": [ 2 ],
                "visible": false,
                "searchable": false
            }
         ],
        "data": data,
        "columns": _colomnTemp,
        "fnCreatedRow": function( nRow, aData, iDataIndex ) {
            if ( aData.state == 2 )
            {
                $(nRow).addClass( 'green-row' );
            }
        },
        responsive: true
    });




    //get column index for order table
    for(var i in _colomnTemp) {
        if(_colomnTemp[i].data == 'timereg') {
            var _timeRegIndex = i;
        }

        if(_colomnTemp[i].data == 'state') {
            var _stateIndex = i;
        }

        if(_colomnTemp[i].data == 'id') {
            var _idIndex = i;
        }
    }

    var paymenttable = $('#userpaymenttable').DataTable();
    paymenttable.column( _idIndex ).visible( false );
    //sort and draw table
    paymenttable.order( [[ _stateIndex, 'desc' ], [ _timeRegIndex, 'asc' ]] ).draw();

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
     */
    for(var i in data) {

        if(data[i].state==2){
            if(data[i].type == 'Online') {
                _payment['online'] += parseInt(data[i].money);
            }else if(data[i].type == 'Card transfer') {
                _payment['cardtransfer'] += parseInt(data[i].money);
            }else if(data[i].type == 'Bank fish') {
                _payment['bankfish'] += parseInt(data[i].money);
            }else if(data[i].type == 'IN') {
                _payment['tell'] += parseInt(data[i].money);
            }
        }

    }

    var _totalpayment= _payment['online']+ _payment['cardtransfer']+_payment['bankfish']+_payment['tell'];

    $('#online-payment span').html(_payment['online']);
    $('#cardtransfer-payment span').html( _payment['cardtransfer']);
    $('#bankfish-payment span').html(_payment['bankfish']);
    $('#in-payment span').html(_payment['tell']);
    $('#total-payment span').html(_totalpayment);

}

function paymentStateChanger(e, paymentid, element) {
    e.preventDefault();

    //loading init
    var loading = Ladda.create(element);
    loading.start();

    var tsend = 'id=' + paymentid +
        '&state='+2;


    bootbox.confirm("Are you sure?", function(result) {
        if(result) {
            $.ajax({
                //beforeSend:ShowWaitDialog(),
                type: "POST",
                url: BASE_URL + "banks/changeState",
                dataType: "json",
                data: tsend,
                success:  function(response) {

                    var loading = Ladda.create(element);
                    loading.start();

                    getPaymentList(loading);

                }
            }).always(function() { loading.stop(); });
        } else{

            loading.stop();
        }
    });
}
