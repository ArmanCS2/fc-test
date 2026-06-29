var fc = fc || {};

$(function () {

    $('#save-data').on('click', function (e) {

        var loading = Ladda.create(this);
        loading.start();
        editUserData(loading);

        e.preventDefault();
    });

    $(document).ready(getSelection);
});

function getSelection(){
    var postData = 'id='+$('#id').text();
    $.ajax({
        type:"POST",
        url: BASE_URL + "events/getSelection",
        dataType: "json",
        data: postData,
        success: function (res) {
            if(res.status == 'success'){
                $('#event-players-table').html('');
                var data = res.data;
                if(data !== null) {
                    showSelectionTable(data);
                }else {
                    bootbox.alert('No player in clip, Try to delete and reupload', function () {
                        if (res.message) console.log(res.message);
                    });
                }
            }else {
                bootbox.alert('failed to load selection', function(){if(res.message) console.log(res.message);});
            }
        }
    });
}

function showSelectionTable(selection) {
    $('#event-players-table').html('<table cellpadding="0" cellspacing="0" border="0" class="display" id="eventplayerstable" width="95%"></table>');

    var firstElement = selection[0];
    var tColomn = [];
    for(var c in firstElement){
        tColomn.push({'data':c, title: c});
    }
    for(var ele in selection){
        var eap_input = '<div style="width: 120px;">';
        eap_input += '<label><input type="number" id="eap-input-id-'+ele+'" value="'+selection[ele].eventanimplayer_id +'"></label>';
        eap_input += '</div>';
        selection[ele].eventanimplayer_id = eap_input;
        var i_select = '<div style="width: 120px">';
        i_select += '<label><select id="i-select-id-'+ele+'">' +
                    '<option value="high"' + (selection[ele].importance === 'high'?'selected':'') + '>high</option>' +
                    '<option value="normal"' + (selection[ele].importance === 'normal'?'selected':'') + '>normal</option>' +
                    '<option value="low"' + (selection[ele].importance === 'low'?'selected':'') + '>low</option>' +
                    '<option value="none"' + (selection[ele].importance === 'none'?'selected':'') + '>none</option>' +
                    '</select></label>';
        i_select += '</div>';
        selection[ele].importance = i_select;


        var v_select = '<div style="width: 120px">';
        v_select += '<label><select id="v-select-id-'+ele+'">' +
                    '<option value="NULL"' + (selection[ele].verticalpos === ''?'selected':'') + '>NULL</option>' +
                    '<option value="1"' + (selection[ele].verticalpos === '1'?'selected':'') + '>1</option>' +
                    '<option value="2"' + (selection[ele].verticalpos === '2'?'selected':'') + '>2</option>' +
                    '<option value="3"' + (selection[ele].verticalpos === '3'?'selected':'') + '>3</option>' +
                    '<option value="4"' + (selection[ele].verticalpos === '4'?'selected':'') + '>4</option>' +
                    '<option value="5"' + (selection[ele].verticalpos === '5'?'selected':'') + '>5</option>' +
                    '</select></label>';
        v_select += '</div>';
        selection[ele].verticalpos = v_select;


        var h_select = '<div style="width: 120px">';
        h_select += '<label><select id="h-select-id-'+ele+'">' +
            '<option value="NULL"' + (selection[ele].horizontalpos === ''?'selected':'') + '>NULL</option>' +
            '<option value="1"' + (selection[ele].horizontalpos === '1'?'selected':'') + '>1</option>' +
            '<option value="2"' + (selection[ele].horizontalpos === '2'?'selected':'') + '>2</option>' +
            '<option value="3"' + (selection[ele].horizontalpos === '3'?'selected':'') + '>3</option>' +
            '<option value="4"' + (selection[ele].horizontalpos === '4'?'selected':'') + '>4</option>' +
            '<option value="5"' + (selection[ele].horizontalpos === '5'?'selected':'') + '>5</option>' +
            '<option value="6"' + (selection[ele].horizontalpos === '6'?'selected':'') + '>6</option>' +
            '<option value="7"' + (selection[ele].horizontalpos === '7'?'selected':'') + '>7</option>' +
            '<option value="8"' + (selection[ele].horizontalpos === '8'?'selected':'') + '>8</option>' +
            '</select></label>';
        h_select += '</div>';
        selection[ele].horizontalpos = h_select;


    }
    var num = 0;
    for(var i in selection){
        selection[i] = $.extend({}, {row: ++num}, selection[i]);
    }

    tColomn.unshift({data:'row', title:"#"});

    var table = $('#eventplayerstable').DataTable({
        "data":selection,
        "columns":tColomn,
        "columnDefs":[{"width":"5%", "targets":[0]}],
        "responsive":true,
        "bPaginate":false,
        "pageLength": 22,
        "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
            var name_parts = aData.gname.split('_');
            if(name_parts[1] === 'A')
                $('td', nRow).css('background-color', '#ffffff');
            else
                $('td', nRow).css('background-color', '#d8d8d8');
        }
    });
    var column = table.column(1);
    column.visible(false);
}



function isNumber(n) {
    return !isNaN(parseFloat(n)) && isFinite(n);
}



function editUserData(loading){


    var id               = $('#id').text();
    var eventname        = $('#eventname').val();
    var duration         = $('#duration').val();
    var avragestat       = $('#avragestat').val();
    var vertical_pos     = $('#verticalpos').val();
    var horizontal_pos   = $('#horizontalpos').val();
    var startactorside   = $('#startactorside').val();
    var startsubject     = $('#startsubject').val();
    var startobject      = $('#startobject').val();
    var endactorside     = $('#endactorside').val();
    var start_event      = $('#startevent').val();
    var start_foul       = $('#startfoul').val();
    var foul_kicker      = $('#foulkicker').val();
    var end_event        = $('#endevent').val();
    var endsubject       = $('#endsubject').val();
    var endobject        = $('#endobject').val();
    var strategy         = $('#strategy').val();

    var players_selection = [];

    var table_data = $('#eventplayerstable').DataTable().data();
    for(var ele in table_data){
        if(isNumber(ele)) {
            var temp_data = {id:table_data[ele].id};
            var eap_input_ele = $('#eap-input-id-'+ele);
            temp_data.eap_id = eap_input_ele.val();
            // players_selection.push({id:table_data[ele].id,
            //                         eap_id:eap_input_ele.val()});
            var i_input_ele = $('#i-select-id-'+ele);
            temp_data.importance = i_input_ele.val();
            var v_input_ele = $('#v-select-id-'+ele);
            temp_data.verticalpos = v_input_ele.val();
            var h_input_ele = $('#h-select-id-'+ele);
            temp_data.horizontalpos = h_input_ele.val();
            players_selection.push(temp_data);
        }
    }

    var tsend ='id=' + id +
        '&eventname=' + eventname +
        '&duration=' + duration +
        '&avragestat=' + avragestat +
        '&verticalpos=' + vertical_pos +
        '&horizontalpos=' + horizontal_pos +
        '&startactorside=' + startactorside +
        '&startsubject=' + startsubject +
        '&startobject=' + startobject +
        '&endactorside=' + endactorside +
        '&startevent=' + start_event +
        '&startfoul=' + start_foul +
        '&foulkicker=' + foul_kicker +
        '&endevent=' + end_event +
        '&endsubject=' + endsubject +
        '&endobject=' + endobject +
        '&strategy=' + strategy +
        '&players=' + JSON.stringify(players_selection);

    bootbox.confirm("Are you sure?", function(result) {
        if(result) {
            $.ajax({
                type: "POST",
                url: BASE_URL + "events/save",
                dataType: "json",
                data: tsend,
                success:  function(response) {

                    if(response.status === 'success')
                        bootbox.alert('done', function () {
                            console.log('save was successful');
                        });
                    else
                        bootbox.alert('something went wrong', function () {
                            if(response.message !== null) console.log(response.message);
                        })

                }
            }).always(function() { loading.stop();location.reload(); });
        } else{
            loading.stop();
        }
    });

}
