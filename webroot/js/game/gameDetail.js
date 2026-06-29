const TABHEIGHT={
  'stadium-state':{height:294},
  'tactic':{height:416},
  'player-list':{height:374},
  'game-statics':{height:300}
};
fc.drawStadiumTable = function(percent){
  var d = '';
  var g=0;
  var max = Math.floor(20*50*percent);
  for( var i=0;i<20;i++){
    d+='<tr>';
    for(var j=0;j<60;j++){
      if(g<max){
        d+='<td style="background-color: #32b852">';
      }else{
        d+='<td>';
      }
      g++;
      d+='</td>';
    }
    d+='</tr>';
  }
  $(this).html(d);
};
fc.initGameInfoHeader = function(){
  const cupClass ={
    league:'bazihayelig-icon',
    knockout:'jamehazfi-icon',
    friendly:'bazidoostaneh-icon',
  };
  const match = fc.response.data['Match'];
  const elem = $('.match-general-info');
  if(match.state=="2" || match.state=="1") {
    $('#reportLink').show().attr('href', fc.address + 'matches/report/' + match['id']).find('span').html(match.state=="1"?lang.live:lang.recorded);
  }else{
    $('#reportLink').hide();
  }
  elem.find('.match-head span').html(fc.getHumanTime(match['matchtime']));
  elem.find('.league-info span').html(lang[match['matchtype']]);
  elem.find('.league-info .cup-icon').addClass(cupClass[match['matchtype']]);
  elem.find('.weather-info span').html(lang[match['weather']]);
  elem.find('.weather-info .cup-icon').addClass(match['weather']+'-weather-icon');
  elem.find('.team-name').html(fc.response.data['Home']['User']['teamname']);
  const ground = fc.response.data['Stadium'];
  if(ground) {
    elem.find('.stadium-info .level').html(ground.level);
    elem.find('.stadium-info .ground-cap').html(ground.capacity);
    elem.find('.stadium-info img').attr('src', fc.getBuildingByLevel('Stadium', ground.level));
  }else{
    elem.find('.stadium-info').css('visibility','hidden');
  }
};
fc.initTeamInfos=function(){
  const away = $('.away-team-info');
  const home = $('.home-team-info');
  away.find('.team-name').html(fc.response.data['Away']['User']['teamname']);
  home.find('.team-name').html(fc.response.data['Home']['User']['teamname']);

  away.find('img').attr('src',fc.getTeamLogo(fc.response.data['Away']['User']));
  home.find('img').attr('src',fc.getTeamLogo(fc.response.data['Home']['User']));
};
fc.initStadiumSection=function(){
  const sta = fc.response.data['Stadium'];
  const match = fc.response.data['Match'];
  var elem = $('.stadium-image');
  if(sta) {
    elem.find('img').attr('src', fc.getBuildingByLevel('Stadium', sta.level));
    elem.find('.stadium-teamname').html(sta.name);
    elem.find('.stadium-capacity').html(sta.capacity);
    elem = $('.section-footer');
    var totalSpec = parseInt(match.homespectator) + parseInt(match.awayspectator);
    elem.find('.ticketSold').html(totalSpec);
    elem.find('.ticketPrice').html(sta.ticket_price);
    elem.find('.team-name').html(fc.response.data['Home']['User']['teamname']);
    elem.find('.total-income').html(totalSpec * parseInt(sta.ticket_price));
    $('.home-team-info .seat-val').html(Math.floor(parseInt(sta.capacity) * 0.9));
    $('.away-team-info .seat-val').html(Math.floor(parseInt(sta.capacity) * 0.1));

    $('.home-sold-seat').html(match.homespectator);
    $('.away-sold-seat').html(match.awayspectator);
  }
};
$(function () {
  fc.showLiveMatches($('.title'),fc.response['userInfo']['todayMatch']);

  fc.initGameInfoHeader();
  fc.initTeamInfos();

  var tabsType = [
    {name: lang.stadiumState, btnImgClass: 'tab-icon vaziat-icon', target: 'stadium-state'},
    {name: lang.tactic, btnImgClass: 'tab-icon menu-tactic-icon', target: 'tactic'},
    {name: lang.playerList, btnImgClass: 'tab-icon player-list-icon', target: 'player-list'},
    {name: lang.gameStatic, btnImgClass: 'tab-icon recent-game-icon', target: 'game-statics'}
  ];
  if(fc.response.data.Match.state!="2"){
    tabsType = [
      {name: lang.tactic, btnImgClass: 'tab-icon menu-tactic-icon', target: 'tactic'},
      {name: lang.playerList, btnImgClass: 'tab-icon player-list-icon', target: 'player-list'},
    ];
  }
  fc.tabContentBuilder.call($('.section-tabs'), tabsType, {before:false},function (target) {
    $('.animation-height').height(TABHEIGHT[target].height);
    $('.content').height(620+TABHEIGHT[target].height);
    $('.info-section').hide();

    setTimeout(function(){
      $('.info-section.'+target).show();
    },300);

  });

  var item = fc.response.data;
  var d = new Date(parseInt(item['Match']['matchtime'])*1000);
  var liveMatch = {
    Teams: {
      home: {Img: fc.BASE_URL + 'img/template/icons/TeamLogoMedium.png', Name: item['Home']['User']['teamname'],
        BallKeep: lang.ballKeep.replace(/\{0}/,item['Match']['homekeepball']),Score: item['Match']['goalshome']},
      guest: {Img: fc.BASE_URL + 'img/template/icons/TeamLogoMedium.png', Name: item['Away']['User']['teamname'],
        BallKeep: lang.ballKeep.replace(/\{0}/,item['Match']['awaykeepball']),Score: item['Match']['goalsaway']}
    },
    ballKeep: {
      homeKRate: item['Match']['homekeepball'],
      guestKRate: item['Match']['awaykeepball']
    },
    matchType: item['Match']['matchtype'],
    matchId: item['Match']['id'],
    time: d.getHours() +':' + d.getMinutes(),
    matchState: parseInt(item['Match']['state']),
    Events: []
  };
  var MatchIndex = {};
  MatchIndex[item['Home']['id']] ='home';
  MatchIndex[item['Away']['id']]= 'guest';

  var matchStats={};
  for (var j=0;j<item['Matchevent'].length;j++){
    liveMatch.Events.push({
      minute: item['Matchevent'][j]['time'],
      team: MatchIndex[ item['Matchevent'][j]['team_id'] ],
      playerName: item['Matchevent'][j]['Userplayer']['name'],
      icon: item['Matchevent'][j]['type']
    });
    var key = item['Matchevent'][j]['type'];
    if(!matchStats[key]){
      matchStats[key]={'name':key,'homeScore':0,'awayScore':0};
    }
    if(MatchIndex[ item['Matchevent'][j]['team_id'] ]=='home') {
      matchStats[key]['homeScore']++;
      if(key=='owngoal'){
        if(!matchStats['goal']){
          matchStats['goal']={'name':'goal','homeScore':0,'awayScore':0};
        }
        matchStats['goal']['homeScore']++;
      }
    }else{
      matchStats[key]['awayScore']++;
      if(key=='owngoal'){
        if(!matchStats['goal']){
          matchStats['goal']={'name':'goal','homeScore':0,'awayScore':0};
        }
        matchStats['goal']['awayScore']++;
      }
    }
  }
  fc.initStadiumSection();

  if(parseInt(item['Match']['state'])==2) {
    fc.gameInfo.call($('.lastMatchInf'), [liveMatch], {type: 'detail'});
  }else{
    fc.gameInfo.call($('.futureMatchesInf'), [liveMatch]);
  }
  $('.lastMatchInf .myfcGIDetailedItem').show();

  if(fc.response.data['Stadium']) {
    fc.drawStadiumTable.call($('.stadium-seat-home'), parseInt(fc.response.data['Match'].homespectator) / parseInt(fc.response.data['Stadium'].capacity));
    fc.drawStadiumTable.call($('.stadium-seat-away'), parseInt(fc.response.data['Match'].awayspectator) / parseInt(fc.response.data['Stadium'].capacity));
  }

  fc.drawUserPlayerList(fc.response.data['Away']['Userplayer'],null,'#player-list-away');
  fc.drawUserPlayerList(fc.response.data['Home']['Userplayer'],null,'#player-list-home');

  tacticManager.drawPitch($('#home-tactic'),fc.response.data['Home']['Userplayer'],true);
  tacticManager.drawPitch($('#away-tactic'),fc.response.data['Away']['Userplayer'],true);

  fc.gameStatics.call($('.game-result-statics'),matchStats);
});