
var fc = fc || {};

$(function () {

    $('#search').on('click', function (e) {

        var loading = Ladda.create(this);
        loading.start();
        searchEvent(loading);

        e.preventDefault();
    });

});



function searchEvent(loading){

    var startactorside   = $('#startactorside').val();
    var endactorside     = $('#endactorside').val();
    var start_event      = $('#startevent').val();
    var start_foul       = $('#startfoul').val();
    var end_event        = $('#endevent').val();
    var verify        = $('#verify').val();

    var tsend =
        '&startactorside=' + startactorside +
        '&endactorside=' + endactorside +
        '&startevent=' + start_event +
        '&startfoul=' + start_foul +
        '&endevent=' + end_event +
        '&verify=' + verify ;


        $.ajax({
            type: "POST",
            url: BASE_URL + "events/getEvent",
            dataType: "json",
            data: tsend,
            success:  function(response) {

                if(response.status === 'success'){

                    showEventsTable(response.data);
                    loading.stop();
                }


                else
                    bootbox.alert(response.message, function () {
                        if(response.message !== null) console.log(response.message);
                    })

            }
        }).always(function() { loading.stop(); });

}



function showEventsTable(event){

    $('#events-table').html( '<table cellpadding="0" cellspacing="0" border="0" class="display" id="eventstable" ></table>' );

    var _events = event.result;
    var _firstEvent = _events[0];
    var _colomnTemp = [];
    //create title column
    for(var i in _firstEvent){
        _colomnTemp.push({'data': i, title: i});
    }

    var data =_events;
    for (var i in _events) {

        var action = '<div style="width: 120px;">';
        action += '</div>';
        _events[i].action = action;
    }

    var num = 0;
    for (var i in _events) {
        _events[i] = $.extend({}, {row: ++num}, _events[i])
    }

    _colomnTemp.unshift({data: 'row', title:"#"});



    //show events info to table
    var table = $('#eventstable').DataTable( {
        "data": _events,
        "columns": _colomnTemp,
        responsive: true
    });

    var column = table.column(3);  //how many column show
    //column.visible(false);


}