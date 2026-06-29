// Encoding: UTF-8

/**
 * draw player table with datatable
 * @param container
 * @param players
 */
drawTable = function (container, players) {
  var table = $('<table id="player-list"></table>');
  var rest = $('<div class="row margin-small"><div class="player-type text-left" title="'+lang.striker+'">' +
  '<div class="color-ST"></div><span>ST</span></div>' +
  '<div class="player-type text-left" title="'+lang.midfielder+'"> <div class="color-MD"></div> <span>MD</span> </div>' +
  '<div class="player-type text-left" title="'+lang.defender+'"> <div class="color-DF"></div> <span>DF</span> </div>' +
  '<div class="player-type text-left" title="'+lang.goalKeeper+'"> <div class="color-GK"></div> <span>GK</span> </div>' +
  '<div class="filter-input">' +
  '</div> </div>');
  container.append(table).append(rest);
  fc.drawUserPlayerList(players, function(e,d){
    highlight(d.id);
  });
};

var nextTime=0;
var handle;
/**
 * save all changes
 */
save = function (hasSwaped) {
  function saver(){
    var playground = $('.playground');
    var btn = $('.normal-card-left .btn');
    btn.ladda('start');
    //save players line Up
    var lineUps = {};
    var capitanId=null;
    playground.find('.player').each(function () {
      var isCapitan = $(this).find('.capitan-icon');
      if(isCapitan.length){
        capitanId=$(this).attr('data-player-id');
      }
      var x = $(this).parent().attr('data-pos-x');
      var y = $(this).parent().attr('data-pos-y');

      var id = $(this).attr('data-player-id');

      lineUps[id] = x + ',' + y;
    });

    //save subtitude
    var subPosition = $('.sub-pos');
    var substitutes = [];
    subPosition.find('.player').each(function () {
      var id = $(this).attr('data-player-id');
      substitutes.push(id);
    });


    // List of kick takers
    var kicktakers = {};
    var shootres = $('.shooter-pos');

    shootres.find('.player').each(function () {
      var id = $(this).attr('data-player-id');
      var kickType = $(this).parent().attr('data-kick-type');

      kicktakers[kickType] = id;
    });

    // Team base strategy
    var strategyType = $('#strategy-selector-select').val();
    var strategy = {};
    strategy['strategy'] = strategyType;

    $('#strategy').find('input').each(function () {
      var value = $(this).val();
      var strategyInputType = $(this).attr('id').replace('-' + strategyType, '');

      strategy[strategyInputType] = value;
    });

    var elem = document.getElementById('autoSave');

    //send data to server
    var send = 'lineUp=' + JSON.stringify(lineUps) + '&'
        + 'substitutes=' + JSON.stringify(substitutes) + '&'
        + 'kicktakers=' + JSON.stringify(kicktakers) + '&'
        + 'strategy=' + JSON.stringify(strategy) + '&'
        + 'autosave=' + elem.checked +'&'
        + 'hasSwaped=' + hasSwaped + '&'
        + 'isCaptian=' + capitanId;

    if(fc.response.data['matchId']){
      send+='&matchId='+fc.response.data['matchId'];
    }
    $('.after-save-inform').css('opacity',1);
    $.ajax({
      type: "POST",
      url: fc.address + "teams/updateGamePlan",
      data: send,
      success: function (resp) {
        afterSave();
        resp = fc.parseLegacyResponse(resp);
        if(resp.status=='success'){
          ga('send', 'event', 'tactic', 'change');
        }else{
          fc.inform(resp);
        }
      },
      fail: function(){
        fc.inform({status: 'fail', message: lang.error || 'error'});
      },
      complete: function(){
        btn.ladda('stop');
      }
    });
  }

  var d = new Date();
  var time = d.getTime();
  if(time<nextTime){
    clearTimeout(handle);
  }
  handle = setTimeout(saver,1000);
  nextTime = time+1000;
};

afterSave = function(){
  var elem = $('.after-save-inform');
  setTimeout(function(){
    elem.css('opacity',0);
  },300);
};

var highlight = function (playerId,player) {
  console.log(playerId);
  $('.draggable-players .col.selected').removeClass('selected');
  fc.fillPlayerData(tacticManager.getPlayerById(playerId),"tactic",fc.response.data.Team.homekit);
  var listDiv = $('#player-list');
  listDiv.find('tr.ui-draggable').removeClass('selected');
  listDiv.find('tr.ui-draggable[data-player-id=' + playerId + ']').addClass('selected');
  setTimeout( function() {
    $('.draggable-players .player[data-player-id=' + playerId + ']').parent().addClass('selected');
  },0);
};

addDraggableToTable = function () {
  var listDiv=$('#player-list');
  listDiv.find('tr').draggable({
    helper: tacticManager.playerDragHelper,
    cursorAt: {top: 35, left: 20},
    appendTo: "#content",
    cursor: 'pointer',
    revert: "invalid",
    start: function(){
      $('#pitch').addClass('dragging');
    },stop: function(){
      $('#pitch').removeClass('dragging');
    }
  });
};
$(function () {
  tacticManager.highlight=highlight;
  tacticManager.save=save;
  fc.setSelectedTab(2);
  if(fc.response.data['matchId']){
    $('.title span').html('<span>'+lang.costumTackticForMatch+'</span><a href="'+fc.address+'matches/index/'+fc.response.data['matchId']+'">'+lang.thisGame+'</a>')
  }
  fc.showLiveMatches($('.title'),fc.response['userInfo']['todayMatch']);
  if(fc.response.data['autosave']){
    $('#autoSave').prop('checked', true);
  }

  $('.normal-card-left .btn').ladda().click(function(){
    save();
  });
  drawTable($('#player-list-container'), fc.response.data['Userplayer']);



  tacticManager.drawPitch($('.pitch'), fc.response.data['Userplayer']);
  ////add draggable to
  tacticManager.addDraggableToPlayer();
  ////add droppable to pitch
  tacticManager.addDroppableToCol();

  ////add draggable to table
  addDraggableToTable();
  //strategy
  tacticManager.createStrategyRanges(fc.response.data['Teamstrategy']);
  var elem = $('#strategy');
  if(!fc.response.data.assistantcoach || fc.response.data.assistantcoach.level>'F'){
    elem.addClass('locked').prepend('<a href="'+fc.address+'staff?staff=Assistantcoach" class="disabled"><div class="lock-text">' +
        lang.needMinAssistantCoach.replace(/\{0}/,'F')+'</div></a>');
  }

  //strategy selector
  var strategySelect=$('#strategy-selector-select');
  for (var i in tacticManager.constants.strategies) {
    if(tacticManager.constants.strategies.hasOwnProperty(i)) {
      strategySelect.append('<option value="' + i + '">' + tacticManager.constants.strategies[i].text + '</option>');
    }
  }
  strategySelect.val(fc.response.data['Teamstrategy']['strategy']);

  strategySelect.selectmenu({
    width: 110
  });
  //add event listener to elector
  strategySelect.on('selectmenuselect', function () {
    var value = $(this).val();
    tacticManager.createStrategyRanges({strategy: value});
  });

  //formation selector
  var formationSelect = $('#formation-selector-select');
  for (i in tacticManager.constants._formationPosition) {
    if(tacticManager.constants._formationPosition.hasOwnProperty(i)) {
      formationSelect.append('<option value="' + i + '">' + i + '</option>');
    }
  }
  formationSelect.append('<option value="custom">'+lang.custom+'</option>');

  formationSelect.selectmenu({
    width: 110
  });
  tacticManager.selectTactic();

  //add event listener to elector
  formationSelect.on('selectmenuchange', function () {
    var value = $(this).val();
    tacticManager.drawPitchByFormation(fc.response.data['Userplayer'], value);
    tacticManager.addDraggableToPlayer();
    tacticManager.addDroppableToCol();
  });

});
