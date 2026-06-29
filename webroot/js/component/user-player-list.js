// Encoding: UTF-8
var fc = fc || {};
var playerList = {};
jQuery.fn.dataTableExt.oSort['player-pos-asc']  = function (a, b) {
  if(a=='GK'){
    return -1;
  }else if(a=='DF' && b!='GK'){
    return -1;
  }else if(a=='MD' && b=='ST'){
    return -1;
  }else{
    return 1;
  }
};

jQuery.fn.dataTableExt.oSort['player-pos-desc'] = function (a, b) {
  if(a=='GK'){
    return 1;
  }else if(a=='DF' && b!='GK'){
    return 1;
  }else if(a=='MD' && b=='ST'){
    return 1;
  }else{
    return -1;
  }
};

jQuery.fn.dataTableExt.oSort['player-location-asc']  = function (a, b) {
  if(a==b){
    return 0;
  }
  if(a=='in'){
    return -1;
  }else if(a=='bench' && b!='in'){
    return -1;
  }else{
    return 1;
  }
};

jQuery.fn.dataTableExt.oSort['player-location-desc'] = function (a, b) {
  if(a==b){
    return 0;
  }
  if(a=='in'){
    return 1;
  }else if(a=='bench' && b!='in'){
    return 1;
  }else{
    return -1;
  }
};

fc.getProgressByValue=function(value){
  value=parseInt(value);
  var w = value+'%';
  if(value<25){
    color=' rgb(223,11,49)';
  }else if(value<50){
    color=' rgb(222,90,15)';
  }else if(value<75){
    color=' rgb(168,224,13)';
  }else{
    color=' rgb(92,225,12)';
  }
  var color = ' rgb('+Math.floor(255*(100-value)/100)+', '+Math.floor(255*value/100)+', 0)';
  return '<div class="outer-prog" style="border-color:'+color+';background-color:#fff">' +
      '<div class="inner-prog" style="width: '+w+'; background-color:'+color+';"></div></div>';
};

fc.getStatusElement=function(data){
  var elem = '';
  if(data['Userplayercard'] && data['Userplayercard'].length){
    elem += '<div class="row-card-state">';
    data['Userplayercard'].sort(function(a,b){
      if(a['card']=="yellowcard" && b['card']=="redcard"){ return -1}
      if(a['card']=="yellowcard" && b['card']=="yellowcard"){ return 0}
      if(a['card']=="redcard" && b['card']=="yellowcard"){ return 1}
      if(a['card']=="redcard" && b['card']=="redcard"){ return 0}
    });
    for (var c in data['Userplayercard']) {
      if (data['Userplayercard'][c]['card'] == "yellowcard") {
        elem += '<div class="yellow-card-icon icon-20"></div>';
      } else {
        elem += '<div class="red-card-icon icon-20"></div>';
      }
    }
    elem += '</div>';
  }
  if(parseFloat(data['injury'])>0){
    elem +='<div title="'+lang.injured+'" class="row-injury-state icon-20 injury-icon"></div>';
  }
  if(data['suspended']==true){
    elem +='<div title="'+lang.suspended+'" class="row-suspended-state icon-20 suspended-icon"></div>';
  }
  return elem;
};
fc.updateTableAll = function (data) {
  for (var i in playerList.data) {
    if (!playerList.data.hasOwnProperty(i)) {
      continue;
    }
    var datad = $.extend({}, playerList.data[i][8], data);
    playerList.data[i] = [datad['shirtnumber'],
      fc.POSITIONS[datad['position']],
      datad['location'],
      datad['name'],
      datad['confidence'],
      datad['cond'],
      fc.calculatePlayerPower(datad),
      datad['form'],
      datad
    ];
    playerList.table.fnUpdate(playerList.data[i], i);
    if (playerList.cb) {
      playerList.cb.call(null, null, datad);
    }
  }
};
fc.updateTable = function (data,changeCaptain) {
  for (var i in playerList.data) {
    if (!playerList.data.hasOwnProperty(i)) {
      continue;
    }
    if (playerList.data[i][8].id == data.id) {
      data = $.extend({}, playerList.data[i][8], data);
      playerList.data[i] = [data['shirtnumber'],
        fc.POSITIONS[data['position']],
        data['location'],
        data['name'],
        data['confidence'],
        data['cond'],
        fc.calculatePlayerPower(data),
        data['form'],
        data
      ];
      playerList.table.fnUpdate(playerList.data[i], i);
      if (playerList.cb) {
        playerList.cb.call(null, null, data);
      }
    }else if(changeCaptain && playerList.data[i][8]['iscaptain']){
      playerList.data[i][8]['iscaptain']=false;
      playerList.table.fnUpdate(playerList.data[i], i);
      tacticManager.drawPitch($('#pitch'),playerList.data.map(function(item){
        return item[8];
      }));
      tacticManager.addDraggableToPlayer();
      tacticManager.addDroppableToCol();

    }
  }
};
fc.removePlayer = function (id) {
  for (var i in playerList.data) {
    if (!playerList.data.hasOwnProperty(i)) {
      continue;
    }
    var item = playerList.data[i];
    if (item[8].id == id) {
      playerList.data.splice(i, 1);
      playerList.table.fnDeleteRow(i);
      break;
    }
  }
  playerList.table.fnDraw();
  if (playerList.cb) {
    playerList.cb.call(null, null, playerList.data[0][8]);
  }
};
fc.drawUserPlayerList = function (response, onSelect, container) {
  container = container || '#player-list';
  $(container).addClass('player-list-class');
  var registered=[];
  playerList.cb = onSelect;
  playerList.data = response.map(function (item) {
    var data = item['Userplayer'] || item;
    var power = fc.calculatePlayerPower(data);

    return [data['shirtnumber'],
      fc.POSITIONS[data['position']],
      data['location'],
      data['name'],
      data['confidence'],
      data['cond'],
      power,
      data['form'],
      data
    ];
  });
  playerList.table = $(container).dataTable({
    "paging": false,
    "order": [[2,"asc"]],
    "info": false,
    "scrollY": "220px",
    "data": playerList.data,
    "language":{
      emptyTable: lang.noPlayer
    },
    columnDefs: [ {
      targets: [ 2 ],
      orderData: [ 2, 1 ]
    }],
    "columns": [
      {"title": "  ", "width": "25px"},
      {"title": lang.playerPosition, "width": "39px","sType": "player-pos"},
      {"title": lang.state, "width": "44px","sType": "player-location"},
      {"title": lang.playerName, "width": "153px"},
      {"title": lang.confidence, "width": "50px"},
      {"title": lang.playerEnergy, "width": "50px"},
      {"title": lang.overallPower, "width": "48px"},
      {"title": lang.playerForm, "width": "33px"}
    ],
    "rowCallback": function (row, data) {
      // Bold the grade for all 'A' grade browsers
      if(!registered[data[0]]) {
        registered[data[0]]=$(row).on('click', function (id, e) {
          $(row).parent().find(".selected").removeClass("selected");
          $(row).addClass("selected");
          if (onSelect) {
            for (var i = 0; i < playerList.data.length; i++) {
              if (playerList.data[i][8]['id'] == id) {
                if(Tut.hasQuest('training')){
                  _quest['Usertask'][0]['seen']=true;
                  _quest['Quest']['state']="2";
                  Tut.showSeventh(_quest);
                }
                onSelect.call(null, e, playerList.data[i][8]);
              }
            }
          }
        }.bind(null, data[8]['id']));
      }
      $(row).attr("data-player-status", data[8].location);
      $(row).attr("data-player-id", data[8].id);
      $(row).addClass(data[1]);
      $(row).find("td:eq(0)").addClass("color-" + data[1]);
      $(row).find("td:eq(1)").addClass("color-" + data[1]);
      $(row).find("td:eq(3)").css("text-align", 'right').html(data[3]);


      $(row).find("td:eq(4)").html(fc.getProgressByValue(data[4]));

      $(row).find("td:eq(5)").html(fc.getProgressByValue(data[5]));

      $(row).find("td:eq(3)").append(fc.getStatusElement(data[8]));

      $(row).find("td:eq(7)").html('<img src="' + fc.address + 'img/template/fcicons/playerInfo/form' + data[7] + '.png">');

    },
    initComplete: function () {
      var api = this.api();
      $(container + '_filter').remove();
      $(api.rows(1).nodes()).addClass('selected');
      if (onSelect) {
        onSelect.call(null, null, (api.rows(1).data())[0][8]);
      }
      api.columns().indexes().flatten().each(function (i) {
        if (i != 2 && i != 1) {
          return;
        }
        var t = '';
        if (i == 2) {
          t = lang.state+':';
        } else {
          t = lang.playerPosition+':';
        }
        var column = api.column(i);
        var filterRow = $(container + '_wrapper').siblings(".row");
        if (i == 1) {
          var clicked = function (val) {
            var elem = filterRow.find('#strategy-selector-select1');
            if (elem.val() == val) {
              elem.val("");
            } else {
              elem.val(val);
            }
            elem.selectmenu('refresh', true);
          };
          var temp = filterRow.find('.color-ST').parent();
          temp.click(clicked.bind(temp, "ST"));
          temp = filterRow.find('.color-DF').parent();
          temp.click(clicked.bind(temp, "DF"));
          temp = filterRow.find('.color-MD').parent();
          temp.click(clicked.bind(temp, "MD"));
          temp = filterRow.find('.color-GK').parent();
          temp.click(clicked.bind(temp, "GK"));
        }

        var cont = $('<div class="form-group col-sm-12 text-center custom-select-wrapper" style="margin-bottom: 0">' +
        '<label for="strategy-selector-select" style="width: 50px">' + t + '</label>' +
        '</div>').prependTo(filterRow.find('.filter-input'));

        var select = $('<select id="strategy-selector-select' + i + '"><option value="">'+lang.all+'</option></select>')
          .appendTo(cont)
          .on('selectmenuselect', function () {
            var val = $.fn.DataTable.util.escapeRegex(
              $(this).val()
            );

            column.search(val).draw();
          });
        select.selectmenu({
          width: 105
        });
        column.data().unique().sort(function(a,b){
          if(a=='GK'){
            return -1;
          }else if(a=='DF' && b!='GK'){
            return -1;
          }else if(a=='MD' && b=='ST'){
            return -1;
          }else{
            return 1;
          }
        }).each(function (d) {
          select.append('<option value="' + d + '">' + d + '</option>')
        });
        select.selectmenu('refresh', true);
      });
      $('#last-game-table_filter').remove();
      $(container + '_wrapper .dataTables_scrollBody').css('width', 481);
      $(container + '_wrapper .dataTables_scrollHeadInner').css({'padding-left': 0, 'padding-right': 15, width: 449});
      $(container + '_wrapper .dataTables_scrollHeadInner table').css({width: '100%'});

      $(container + '_wrapper .dataTables_scroll').addClass('nano');
      $(container + '_wrapper .dataTables_scrollBody').addClass('nano-content');
      $(container + '_wrapper .dataTables_scrollBody').addClass('nano-content').css('overflow-y', 'scroll');
      $(container + '_wrapper .dataTables_scroll').nanoScroller({
        alwaysVisible: true,
        preventPageScrolling: true
      });
    },
    drawCallback: function () {
      $(container + '_wrapper .dataTables_scrollBody').css('width', 481);
      $(container + '_wrapper .dataTables_scrollHeadInner').css({'padding-left': 0, 'padding-right': 15, width: 449});
      $(container + '_wrapper .dataTables_scrollHeadInner table').css({width: '100%'});

      $(container + '_wrapper .dataTables_scroll').addClass('nano');
      $(container + '_wrapper .dataTables_scrollBody').addClass('nano-content').css('overflow-y', 'scroll');

      $(container + '_wrapper .dataTables_scroll').nanoScroller({
        alwaysVisible: true,
        preventPageScrolling: true
      });
    }
  });
};

fc.showInjuryPopUp=function(userplayer){
  $.ajax({
    url: fc.address + 'users/userHealer',
    method: 'POST',
    data: 'userplayerId=' + userplayer['id'],
    success: function (data) {
      data = fc.parseLegacyResponse(data).data;

      var content = '<div style="height: 300px;position: relative"><div class="card-header level-color-{agentLevel}">'+
          '<div class="left-header"><div class="col-sm-12 top-header"><span>{agentName}</span></div>'+
          '<div class="col-sm-12 bot-header background-darker font-tahoma"><span>{agentAbility}</span></div>'+
          '<a class="header-info" href="'+fc.address+'staff?staff={agentType}"></a></div>'+
          '<div class="right-header background-darker-more"><span class="type">{agentLeveli}</span>'+
          '<div class="staff-card-avatar"></div></div></div>'+

          '<div class="time-wrapper"><div class="timer"></div><div class="progress">' +
          '<div class="progress-part doc-percent" title="'+lang.doctorReasonHeal+' {agentAbility}"></div>' +
          '<div class="progress-part hosp-percent" title="'+lang.hospitalReasonHeal+' {buildingAbility}"></div><div class="progress-part player-percent"></div>' +
          '</div><div class="buy-wrapper"><div class="buy-text">'+lang.heal+'</div>' +
          '<div class="buy-amount"><div class="Diamond-icon icon-20"></div><div class="diamond-text">{diamond-count}</div> </div></div></div>'+

          '<div class="card-footer level-color-{buildingLevel}" style="bottom: 0; border-bottom-right-radius: 5px; border-bottom-left-radius: 5px; ">' +
          '<div class="col-sm-5 left-footer background-darker-more"><span class="type">{buildingLeveli}</span>'+
          '<div class="image-container"></div></div><div class="col-sm-7 right-footer"><div class="col-sm-12 top-footer">'+
          '<span>{buildingName}</span></div><div class="col-sm-12 bot-footer font-tahoma background-darker"><span>{buildingAbility}</span>'+
          '<a class="header-info" style="right:4px; top:-10px;" href="'+fc.address+'building?building={buildingType}"></a></div></div></div></div>';

      if(data['doctor']['Doctor']) {
        var doc=data['doctor']['Doctor'];
        content = content.replace(/\{agentName}/gi, doc['name'])
            .replace(/\{agentAbility}/gi, lang.reduceInjury.replace(/\{0}/,doc['reduce_injury']))
            .replace(/\{agentLevel}/gi, doc['level'])
            .replace(/\{agentLeveli}/gi, doc['level'])
            .replace(/\{agentType}/gi, 'Doctor');
        var docImage = fc.getStaffByLevel('Doctor',doc['level']);
        var docPercent = doc['reduce_injury'];
      } else {
        content = content.replace(/\{agentName}/gi, lang.shouldEmploy)
            .replace(/\{agentAbility}/gi, lang.doctorIncreaseHealing)
            .replace(/\{agentLevel}/gi, 'G')
            .replace(/\{agentLeveli}/gi, '')
            .replace(/\{agentType}/gi, 'Doctor');
      }
      if(data['hospital']['Hospital']) {
        var hosp=data['hospital']['Hospital'];
        content = content.replace(/\{buildingName}/gi, hosp['name'])
            .replace(/\{buildingAbility}/gi, lang.reduceInjury.replace(/\{0}/,hosp['injury_recovery']))
            .replace(/\{buildingLevel}/gi, hosp['level'])
            .replace(/\{buildingLeveli}/gi, hosp['level'])
            .replace(/\{buildingType}/gi, 'Hospital');
        var hosImage = fc.getBuildingByLevel('Hospital',hosp['level']);
        var hosPercent = hosp['injury_recovery'];
      } else {
        content = content.replace(/\{buildingName}/gi, lang.shouldBuyBuilding)
            .replace(/\{buildingAbility}/gi, lang.hospitalIncreaseHealing)
            .replace(/\{buildingLevel}/gi, 'G')
            .replace(/\{buildingLeveli}/gi, '')
            .replace(/\{buildingType}/gi, 'Hospital');
      }
      content = content.replace(/\{diamond-count}/gi, data['diamondCostHeal']);

      fc.dialog({
        className: 'vex-theme-default vex-healer',
        title:lang.fastHealing,
        message: content,
        afterOpen:function(){
          $('.vex-healer [title]').tooltip();
          $('.buy-wrapper > div').click(function(){
            vex.close();
            $.ajax({
              url: fc.address + 'userplayers/healByDiamond',
              method: 'POST',
              data: 'userplayerId='+userplayer.id,
              success: function (data) {
                fc.showServerPrompt(false,data);
                userplayer['injury']='0';
                fc.updateTable(userplayer);
              }
            });
          });
          if(docImage) {
            loadImageIntoDiv(
                [
                  {src: docImage, div: $('.vex-healer .staff-card-avatar')}
                ]);
          }else{
            $('.vex-healer .staff-card-avatar').css({'background-image':'url("'+fc.address+'img/template/fcicons/staffAvatar/PezeshkIcon.png")',
              'background-size':'contain','opacity':1,'background-position':'top'});
          }
          if(hosImage){
            loadImageIntoDiv(
                [
                  {src: hosImage, div: $('.vex-healer .image-container')}
                ]);
          }
          var timer = $('.time-wrapper .timer');
          var playerPercent = $('.vex-healer .progress .player-percent');
          var t=fc.response.data['serverTime']+1;
          setTimeout(function(){
            var donePercent = (t-userplayer['startinjurytime'])/(userplayer['endinjurytime']-userplayer['startinjurytime']);
            var prog = $('.vex-healer .progress');
            var totalPercent = parseInt(docPercent)+parseInt(hosPercent);
            prog.find('.doc-percent').css({width:docPercent+'%',left:'0'});
            prog.find('.hosp-percent').css({width:hosPercent+'%',left:docPercent+'%'});
            prog.find('.player-percent').css({width:(donePercent*(100-(totalPercent)))+'%',left:totalPercent+'%'});
            setInterval(function(){
              timer.html(fc.getHumanTimeDiff(userplayer['endinjurytime'],t));
              donePercent = (t-userplayer['startinjurytime'])/(userplayer['endinjurytime']-userplayer['startinjurytime']);
              playerPercent.css('width',(donePercent*(100-(totalPercent)))+'%');
              t+=1;
            },1000);
          },500);
        }
      });
    }
  });
};
