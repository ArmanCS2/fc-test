var fc = fc || {};
var originalPlayer = null;
fc.openSubDialog = function (isHalfTime) {
  originalPlayer = $.extend(true,{},fc.response.data);
  var dialogTitle = lang.substitue + (isHalfTime ? lang.matchStop : lang.inGame);
  fc.dialog(
    {
      title: dialogTitle,
      message: lang.subtitueBody,
      form: '<div class="pitch" id="pitch"></div>' +
      '<div class="after-save-inform text-center"><div class="saving-icon"></div></div>' +
      '<div class="strategy-select clearfix"  data-intro="firstStep!" data-position="right" data-step="4" data-pres="tactic">' +
      '<div class="form-group col-sm-6 text-center custom-select-wrapper">' +
      '<label for="strategy-selector-select">'+lang.tactic+'</label>' +
      '<select id="strategy-selector-select"></select></div>' +
      '<div class="form-group  col-sm-6 text-center custom-select-wrapper">' +
      '<label for="formation-selector-select">'+lang.formation+'</label>' +
      '<select id="formation-selector-select"></select></div></div>' +
      '<div class="strategy-sliders clearfix" id="strategy" data-intro="firstStep!" data-position="right" data-step="5" data-pres="tactic">' +
      '</div><div style="padding-right: 20px; padding-top: 5px;">' +
      '</div><div class="card-narrow-footer"   data-intro="firstStep!" data-position="right" data-step="6" data-pres="tactic">' +
      '<div><div>' +
      '</div></div>' +
      '</div>',
      afterOpen: function () {
        tacticManager.drawPitch($('#pitch'), fc.response.data['Userplayer'], true, true);
        tacticManager.drawArrow();
        tacticManager.createStrategyRanges(fc.response.data['Teamstrategy']);

        var strategySelect = $('#strategy-selector-select');
        for (var i in tacticManager.constants.strategies) {
          if (tacticManager.constants.strategies.hasOwnProperty(i)) {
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
          if (tacticManager.constants._formationPosition.hasOwnProperty(i)) {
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
        });
        const minAsisstLevel = {
          top: 'b',
          bottom: 'a'
        };
        if (isHalfTime) {
          minAsisstLevel.top = 'd';
          minAsisstLevel.bottom = 'c';
        }
        var elem = '';
        //if(!fc.response.data.assistantcoach || fc.response.data.assistantcoach.level> minAsisstLevel.top){
        //  elem = $('#pitch');
        //  elem.addClass('locked').prepend('<a href="'+fc.address+'staff?staff=Assistantcoach" class="disabled"><div class="lock-text">' +
        //      'برای '+dialogTitle+' نیاز به کمک به مربی با حداقل سطح {0} دارید'.replace(/\{0}/,minAsisstLevel.top.toUpperCase())+'</div></a>');
        //}else{
        tacticManager.addDraggableToPlayer(true);
        tacticManager.addDroppableToCol();
        //}
        //if(!fc.response.data.assistantcoach || fc.response.data.assistantcoach.level>minAsisstLevel.bottom){
        //  elem = $('#strategy');
        //  elem.addClass('locked').prepend('<a href="'+fc.address+'staff?staff=Assistantcoach" class="disabled"><div class="lock-text">' +
        //      'برای '+dialogTitle+' نیاز به کمک به مربی با حداقل سطح {0} دارید'.replace(/\{0}/,minAsisstLevel.bottom.toUpperCase())+'</div></a>');
        //}else{
        tacticManager.addDraggableToPlayer();
        tacticManager.addDroppableToCol();
        //}
      },
      callback: function (d) {
        if (!d) {
          fc.response.data['Userplayer']=originalPlayer['Userplayer'];
          fc.response.data['Teamstrategy']=originalPlayer['Teamstrategy'];
          return;
        }
        var subsDid=[];
        for(var i=0;i<tacticManager.variable.subs.playerWentToBench.length;i++){
          subsDid.push({
            in: tacticManager.variable.subs.playerWentToGame[i],
            out: tacticManager.variable.subs.playerWentToBench[i],
          })
        }
        tacticManager.variable.subs.remainingSub -= tacticManager.variable.subs.playerWentToGame.length;
        tacticManager.variable.subs.playerWentToBench=[];
        tacticManager.variable.subs.playerWentToGame=[];

        var playground = $('.playground');
        //save players line Up
        var lineUps = {};
        playground.find('.player').each(function () {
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

        // Team base strategy
        var strategyType = $('#strategy-selector-select').val();
        var strategy = {};
        strategy['strategy'] = strategyType;
        fc.response.data['Teamstrategy']['strategy']=strategy['strategy'];

        $('#strategy').find('input').each(function () {
          var value = $(this).val();
          var strategyInputType = $(this).attr('id').replace('-' + strategyType, '');

          strategy[strategyInputType] = value;
          fc.response.data['Teamstrategy'][strategyInputType]=strategy[strategyInputType];
        });

        //send data to server
        var send = 'lineUp=' + JSON.stringify(lineUps) + '&'
            + 'subAction=' + JSON.stringify(subsDid) + '&'
            + 'strategy=' + JSON.stringify(strategy) + '&'
            + 'matchId=' + fc.response.data['Match']['id'] + '&'
            + 'roundTime=' + Math.ceil(Reporter.time/10) + '&'
            + 'changed='+ tacticManager.variable.subs.hasMoved;
        tacticManager.variable.subs.hasMoved=false;
        $.ajax({
          type: "POST",
          url: fc.address + "matches/coachOrder",
          data: send,
          success: function (resp) {
            fc.showServerPrompt(true,resp);
            var t = JSON.parse(resp);
            if(t.status=='success'){
              fc.substituePlayers(subsDid);
            }else{
              fc.response.data['Userplayer']=originalPlayer['Userplayer'];
              fc.response.data['Teamstrategy']=originalPlayer['Teamstrategy'];
            }
          },
        });
      }
    }, [{}, {color: 'red'}]);
};
fc.substituePlayers = function(subsDid){
  var template = '<div class="player position-{playerPosition}" data-player-id="{playerId}" onclick="fc.openSubDialog()">' +
      '<div class="player-number">{playerShirt}</div>' +
      '<div class="player-form">' + '<img src="' + fc.address + 'img/template/fcicons/playerInfo/form{playerForm}.png">' + '</div>' +
      '</div>';
  for(var i=0;i<subsDid.length;i++) {
    var p = $('#subs').find('div[data-player-id="' + subsDid[i].in + '"]');
    if(p.length==0){
      return;
    }
    var wrapper = p.parent();
    p.remove();
    for (var j=0;j<fc.response.data['Userplayer'].length;j++) {
      var item = fc.response.data['Userplayer'][j];
      if (item.id == subsDid[i].out) {
        fc.response.data['Userplayer'][j]['subbed']=true;
        break;
      }
    }
    var player = tacticManager.getPlayerById(subsDid[i].out);
    var content = $(template.replace(/\{playerPosition}/, player.position)
        .replace(/\{playerId}/, player.id)
        .replace(/\{playerShirt}/, player['shirtnumber'])
        .replace(/\{playerForm}/, player.form)).addClass('grayscale');
    wrapper.append(content);
  }
};
fc.toolClicked = function (type) {
  if (type == 'play') {
    var elem = $('.tool-play');
    if (Reporter.gameTime == 'finish') {
      elem.removeClass('gameFinish');
      Reporter.replay();
      return;
    }
    if (elem.hasClass('play')) {
      elem.removeClass('play');
    } else {
      elem.addClass('play');
    }
    Reporter.pause();
  }
  if (type == 'pre' && Reporter.playSpeed < 400) {
    Reporter.changeSpeed(Reporter.playSpeed *= 2);
  }
  if (type == 'next' && Reporter.playSpeed > 50) {
    Reporter.changeSpeed(Reporter.playSpeed *= 0.5);
  }
  if (Reporter.playSpeed != 166) {
    $('#subs').find('.replaySpeed').html(Math.round(16600 / Reporter.playSpeed) / 100 + 'x');
  } else {
    $('#subs').find('.replaySpeed').html('');
  }
};
fc.showLiveSubMenu=function(container,template){
  var content = '';
  var iam;
  if (fc.response.data['Away']['user_id'] == fc.response.userInfo['User']['id']) {
    iam = 'Away';
  } else if (fc.response.data['Home']['user_id'] == fc.response.userInfo['User']['id']) {
    iam = 'Home';
  }
  if (iam) {
    fc.response.data['Userplayer'] = fc.response.data[iam]['Userplayer'];
    fc.response.data['Teamstrategy'] = fc.response.data[iam]['Teamstrategy'];

    const playerList = fc.response.data[iam]['Userplayer'];
    for (var i = 0; i < playerList.length; i++) {
      if (playerList[i]['location'] == 'bench') {
        content += template.player.replace(/\{playerPosition}/, playerList[i].position)
            .replace(/\{playerId}/, playerList[i].id)
            .replace(/\{playerShirt}/, playerList[i]['shirtnumber'])
            .replace(/\{playerForm}/, playerList[i].form);
      }
    }
    container.html(content);
  } else {
    container.html('<div style="height: 64px;line-height: 64px">'+lang.liveMatch+'</div>');
  }
};
fc.showSubMenu = function () {
  const template = {
    player: '<div class="player-wrapper">' +
    '<div class="player position-{playerPosition}" data-player-id="{playerId}" onclick="fc.openSubDialog()">' +
    '<div class="player-number">{playerShirt}</div>' +
    '<div class="player-form">' + '<img src="' + fc.address + 'img/template/fcicons/playerInfo/form{playerForm}.png">' + '</div>' +
    '</div></div>',
    tools: '<div class="player-wrapper tool tool-{type}" onclick="fc.toolClicked(\'{type}\')"></div>'
  };
  const container = $('#subs');
  if(fc.response.data['Match']['matchtype'] == 'tutorial'){
    fc.response.data.Match.state=1;
  }
  switch (fc.getMatchState(fc.response.data.Match, fc.response.data['serverTime'])) {
    case 2:
      var tools = ['next', 'play', 'pre'];
      var content = '';
      for (var i = 0; i < tools.length; i++) {
        content += template.tools.replace(/\{type}/gi, tools[i]);
      }
      container.append(content);
      break;
    case 1:
      fc.showLiveSubMenu(container,template);
      break;
    case 0:
      if(fc.response.data.Match.state=="1") {
        container.html('<div style="height: 64px;line-height: 64px">' +lang.gameStartIn.replace(/\{0}/,'<span></span>')+'</div>');
        var t = fc.response.data['serverTime'];
        (function untilGameStart() {
          if (fc.response.data['Match']['matchtime'] > t) {
            container.find('span').html(fc.getHumanTimeDiff(fc.response.data['Match']['matchtime'],t));
            t++;
            fc.setTimeoutInWorker(untilGameStart,1000);
          } else {
            fc.showLiveSubMenu(container,template);
          }
        })();
      }else{
        container.html('<div style="height: 64px;line-height: 64px">'+lang.longTimeRemaining+'</div>');
      }
  }
};
var Reporter;

$(function () {
  tacticManager.highlight = function () {};
  tacticManager.save = function () {};

  fc.showSubMenu();

  var stadi = new fc.Stadium($('#stadium-wrapper'), {
    home: {teamName: fc.response.data['Home']['name'], logo: fc.getTeamLogo(fc.response.data['Home'])},
    away: {teamName: fc.response.data['Away']['name'], logo: fc.getTeamLogo(fc.response.data['Away'])},
    match: fc.response.data['Match']['state']
  });
  Reporter = new fc.Reporter($('#report-wrapper'), stadi, {
    onFinish: function () {
      $('.tool-play').addClass('gameFinish');
      $.ajax({
        url: fc.address + 'matches/reportFinish',
        method: 'POST',
        data: 'matchId=' + fc.response.data['Match']['id'],
        success: function (d) {
        }
      });
    }
  }, fc.getMatchState(fc.response.data.Match, fc.response.data['serverTime']) == 1 ? fc.response.data['serverTime'] - fc.response.data.Match['matchtime'] : 0);
  var req = {
    url: fc.address + 'matches/liveReport',
    method: 'POST',
    data: 'matchId=' + fc.response.data['Match']['id'],
    success: function (data) {
      data = JSON.parse(data);
      Reporter.setData(data.data);
      Reporter.setSubstitue(fc.response.data['substitute']);
      if(fc.response.data.Match.state=="1"){
        Reporter.setMatchStops(fc.response.data['matchstop']);
      }
      if (fc.response.data['Match']['matchtype'] != 'tutorial' && parseInt(fc.response.data.Match.state)>=1) {
        var t=fc.response.data['serverTime'];
        (function runGame(){
          if(fc.response.data['Match']['matchtime']<=t) {
            Reporter.reportGame();
          }else{
            t++;
            fc.setTimeoutInWorker(runGame,1000);
          }
        })();
      }
    }
  };
  if (Tut.hasQuest('toturial')) {
    delete req.data;
  }
  $.ajax(req);
});