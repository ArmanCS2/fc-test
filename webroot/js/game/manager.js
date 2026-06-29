/**
 * Created by speedUP on 2/1/2015.
 */
var DATA={
  league:{hasData:1,height:768,nextMatch:0,currentMatch:0},
  subleague:{hasData:1,height:768,nextMatch:0,currentMatch:0},
  tutorial:{hasData:1,height:768,nextMatch:0,currentMatch:0},
  knockout:{hasData:0,height:897,nextMatch:0,currentMatch:0},
  friendly:{hasData:1,height:850,nextMatch:0,currentMatch:0},
};
var table;
fc.showSponsorPopUp = function(){
  if(Tut.hasQuest()){
    return;
  }
  $.ajax({
    url: fc.address + 'usersponsors/getContract',
    method: 'POST',
    success:function (d) {
      d = JSON.parse(d).data;
      if(d.Show==0){
        return;
      }
      const contractName={
        '1':{'name':'نوآ گیمز'},
        '2':{'name':'ویراژ'},
        '3':{'name':'proFC'},
        '4':{'name':'Fifa'}
      };
      var desc = lang.contractFinish + '<br>' + lang.contractRenew;
      Tut.dialog({
        quest:{description:desc.replace(/\{0}/gi,contractName[d.contract.Sponsor.id].name),state:'other'},
        giver:{'photo':'artin'}
      },{
        closable:true,
        state: 'other',
        className:' vex-sponsor',
        callback:function(d){
          if(d){
            location.href=fc.address+'sponsors';
          }
        }
      });
    }
  });
};
fc.drawFriendlyMatch = function(container,data){
  if(table){
    table.fnDestroy();
  }
  var tableRows = data.map(function(item){
    return [item['Friendlymatch']['state'],
      item['FromTeam']['name'],
      item['FromTeam'],
      " ",
      item['ToTeam'],
      item['ToTeam']['name'],
      (item['Friendlymatch']['match_id'] ? fc.convertFromTimeStamp(item['Match']['matchtime']): lang.unknown),
      fc.convertFromTimeStamp(item['Friendlymatch']['time']),
      item
    ]
  });
  table = $(container).dataTable( {
    "paging":false,
    "order": [[ 1, "asc" ]],
    "info":false,
    "scrollY":"355px",
    "data":tableRows,
    "columns": [
      { "title":lang.state,"width": "145px" },
      { "title":lang.home,"width": "175px" },
      { "title":" ","width": "45px" },
      { "title":" ","width": "45px" },
      { "title":" ","width": "45px" },
      { "title":lang.away,"width": "175px" },
      { "title":lang.MatchTime,"width": "145px" },
      { "title":lang.requestTime,"width": "145px" }
    ],
    "rowCallback": function( row, data ) {
      var firstCol = $(row).find("td:eq(0)");
      firstCol.addClass(firstCol.html());

      var tmp = $('<div class="avatar"></div>');
      loadLogoIntoDiv([{
        src: fc.getTeamLogo(data[2]),
        div: tmp
      }]);
      $(row).find("td:eq(2)").html(tmp);
      tmp = $('<div class="avatar"></div>');
      loadLogoIntoDiv([{
        src: fc.getTeamLogo(data[4]),
        div: tmp
      }]);
      $(row).find("td:eq(4)").html(tmp);

      if(firstCol.html()=='pending' && data[8]['ToTeam']['user_id'] == fc.response.userInfo['User']['id']){
        var accept = $('<button class="btn btn-ok btn-center ladda-button" data-style="zoom-in"><span class="ladda-label">'+lang.ok+'</span></button>');
        accept.ladda();
        var reject = $('<button class="btn btn-error btn-center ladda-button" data-style="zoom-in"><span class="ladda-label">'+lang.cancel+'</span></button>');
        reject.ladda();
        firstCol.html("").append(accept).append(reject);

        accept.click(function(id){
          var btn = $(this);
          btn.ladda("start");
          $.ajax({
            url: fc.address + 'friendlymatches/approveRequest',
            method: 'POST',
            data: 'friendlymatchId='+id,
            success: function(d){
              d = JSON.parse(d);
              if(d.status=='success') {
                ga('send', 'event', 'friend','accept','Match'+data[2].name);
                btn.parent().html(lang.approved).removeClass('pending').addClass('approved');
              }
            },
            complete:function(){
              btn.ladda("stop");
            }
          });
        }.bind(accept,data[8]['Friendlymatch']['id']));

        reject.click(function(id){
          var btn = $(this);
          btn.ladda("start");
          $.ajax({
            url: fc.address + 'friendlymatches/rejectRequest',
            method: 'POST',
            data: 'targetTeamId='+id,
            success: function(d){
              d = JSON.parse(d);
              if(d.status=='success') {
                ga('send', 'event', 'friend','reject','Match'+data[2].name);
                btn.parent().html(lang.rejected).removeClass('pending').addClass('rejected');
              }
            },
            complete:function(){
              btn.ladda("stop");
            }
          });
        }.bind(reject,data[8]['Friendlymatch']['id']));
      }else if(firstCol.html()=='pending'){
        firstCol.html(lang.waiting);
      }else if(firstCol.html()=='approved'){
        firstCol.html(lang.approved);
      }else if(firstCol.html()=='rejected'){
        firstCol.html(lang.rejected);
      }

    },
    initComplete: function () {
      api = this.api();
      $(container+'_filter').remove();

      $('#last-game-table_filter').remove();
      $(container+'_wrapper .dataTables_scrollBody').css('width',977);
      $(container+'_wrapper .dataTables_scrollHeadInner').css({'padding-left':0,'padding-right':15,width:945});
      $(container+'_wrapper .dataTables_scrollHeadInner table').css({width:'100%'});

      $(container+'_wrapper .dataTables_scroll').addClass('nano').css('height',380);
      $(container+'_wrapper .dataTables_scrollBody').addClass('nano-content');
      $(container+'_wrapper .dataTables_scrollBody').addClass('nano-content').css('overflow-y','scroll');
      $(container+'_wrapper .dataTables_scroll').nanoScroller({
        alwaysVisible: true,
        preventPageScrolling: true
      });
    },
    drawCallback:function(){
      $(container+'_wrapper .dataTables_scrollBody').css('width',977);
      $(container+'_wrapper .dataTables_scrollHeadInner').css({'padding-left':0,'padding-right':15,width:945});
      $(container+'_wrapper .dataTables_scrollHeadInner table').css({width:'100%'});

      $(container+'_wrapper .dataTables_scroll').addClass('nano').css('height',380);
      $(container+'_wrapper .dataTables_scrollBody').addClass('nano-content').css('overflow-y','scroll');

      $(container+'_wrapper .dataTables_scroll').nanoScroller({
        alwaysVisible: true,
        preventPageScrolling: true
      });
    }
  });
};

var redraw = function(){
  var arr = [];
  var liveMatch=[];

  DATA.league.nextMatch=0;
  DATA.subleague.nextMatch=0;
  DATA.tutorial.nextMatch=0;
  DATA.knockout.nextMatch=0;
  DATA.friendly.nextMatch=0;
  DATA.league.currentMatch=0;
  DATA.subleague.currentMatch=0;
  DATA.tutorial.currentMatch=0;
  DATA.knockout.currentMatch=0;
  DATA.friendly.currentMatch=0;

  for (var i = 0; i < fc.response.data['teamTodayMatch'].length; i++) {
    var item = fc.response.data['teamTodayMatch'][i];
    var objy={};
    var uteamname = fc.response['userInfo']['User']['teamname'];
    if(parseInt(item['Match']['state'])!=2){  //means not finished
      if(item['Home']['User']['teamname']!= uteamname && item['Away']['User']['teamname']!=uteamname) {

        continue;
      }
      var d = new Date(parseInt(item['Match']['matchtime'])*1000);

      objy={
        Teams: {
          home: {Img: fc.getTeamLogo(item['Home']['User']), Name: item['Home']['User']['teamname']},
          guest: {Img:  fc.getTeamLogo(item['Away']['User']), Name: item['Away']['User']['teamname']}
        },
        time: d.getHours() +':' + ('0' + d.getMinutes()).slice(-2),
        matchState: parseInt(item['Match']['state']),
        matchType: item['Match']['matchtype'],
        matchId: item['Match']['id']
      };
      arr.push(objy);
      DATA[item['Match']['matchtype']].nextMatch++;
    }else {
      if(item['Home']['User']['teamname']!= uteamname && item['Away']['User']['teamname']!=uteamname) {
        continue;
      }
      d = new Date(parseInt(item['Match']['matchtime'])*1000);
      d.setTime( d.getTime() + d.getTimezoneOffset()*60*1000 );

      var lm ={
        Teams: {
          home: {Img: fc.getTeamLogo(item['Home']['User']), Name: item['Home']['User']['teamname'],
            BallKeep: lang.ballKeep.replace(/\{0}/,item['Match']['homekeepball']),Score: item['Match']['goalshome']},
          guest: {Img: fc.getTeamLogo(item['Away']['User']), Name: item['Away']['User']['teamname'],
            BallKeep: lang.ballKeep.replace(/\{0}/,item['Match']['awaykeepball']),Score: item['Match']['goalsaway']}
        },
        ballKeep: {
          homeKRate: item['Match']['homekeepball'],
          guestKRate: item['Match']['awaykeepball']
        },
        matchType: item['Match']['matchtype'],
        matchId: item['Match']['id'],
        matchState: parseInt(item['Match']['state']),
        Events: []
      };
      var MatchIndex = {};
      MatchIndex[item['Home']['id']] ='home';
      MatchIndex[item['Away']['id']]= 'guest';

      for (var j=0;j<item['Matchevent'].length;j++){
        lm.Events.push({
          minute: item['Matchevent'][j]['time'],
          team: MatchIndex[ item['Matchevent'][j]['team_id'] ],
          playerName: item['Matchevent'][j]['Userplayer']['name'],
          icon: item['Matchevent'][j]['type']
        });
      }
      liveMatch.push(lm);
      DATA[item['Match']['matchtype']].currentMatch++;
    }
  }

  if(liveMatch.length) {
    var element = $('.lastMatchInf');
    element.show();
    fc.gameInfo.call(element, liveMatch, {type: 'detail'});
  }else{
    $('.lastMatchInf').hide();
  }


  if(DATA.subleague.nextMatch ){
    $('#league-future-num').html((DATA.subleague.nextMatch?'('+DATA.subleague.nextMatch+')':''));
  }else if(DATA.league.nextMatch){
    $('#league-future-num').html((DATA.league.nextMatch?'('+DATA.league.nextMatch+')':''));
  }else {
    $('#league-future-num').html((DATA.tutorial.nextMatch?'('+DATA.tutorial.nextMatch+')':''));
  }


  $('#knockout-future-num').html((DATA.knockout.nextMatch?'('+DATA.knockout.nextMatch+')':''));
  $('#friendly-future-num').html((DATA.friendly.nextMatch?'('+DATA.friendly.nextMatch+')':''));

  fc.gameInfo.call($('.futureMatchesInf'), arr);

  var target = $('.match-item.selected').attr('data-target') || 'league';
  const height = DATA[target].height+
      DATA[target].currentMatch*280+
      DATA[target].nextMatch*100+10;
  $('.animation-height').height(height);
  $('.content').height(height+80);
  $('.content-body').hide();
  setTimeout(function(){
    $('.content-body.'+target).show();
    $('.'+target+'-game').show();
  },300);

  var list = fc.response.data['leagueTable'];
  fc.drawLeagueTable.call($('#info-table'),list.map(function (d, index) {
        return [index + 1, d['Team']['User']['teamname'], d['Leaguetable']['play'], d['Leaguetable']['points'],
          d['Leaguetable']['win'], d['Leaguetable']['draw'], d['Leaguetable']['loss'], parseInt(d['Leaguetable']['goalsfor']) - parseInt(d['Leaguetable']['goalsagainst']),d['Team']['User']['id']];
      }));

  var arrGame1 = [];
  var arrGame2 = [];
  var g=0;
  for(i in fc.response.data['teamTodayMatch']){
    item = fc.response.data['teamTodayMatch'][i];
    var teamname = fc.response['userInfo']['User']['teamname'];
    if(item['Match']['matchtype']!='league' && item['Match']['matchtype']!='subleague'&& item['Match']['matchtype']!='tutorial'){
      continue;
    }
    var res = '';
    var selected = false;
    if(item['Match']['goalsaway']) {
      res = item['Match']['goalsaway'] + ':' + item['Match']['goalshome'];
    }else{
      res = 'VS';
    }
    if(teamname==item['Home']['User']['teamname'] || teamname==item['Away']['User']['teamname']){
      selected=true;
    }
    if(g<7) {
      arrGame1.push({
        hometeam: item['Home']['User']['teamname'],
        teamhomeid: item['Home']['User']['id'],
        result: res,
        awayteam: item['Away']['User']['teamname'],
        teamAwayid: item['Away']['User']['id'],
        selected : selected,
        matchId: item['Match']['id']
      });
    }else{
      arrGame2.push({
        hometeam: item['Home']['User']['teamname'],
        teamhomeid: item['Home']['User']['id'],
        result: res,
        awayteam: item['Away']['User']['teamname'],
        teamAwayid: item['Away']['User']['id'],
        selected : selected,
        matchId: item['Match']['id']
      });
    }
    g++;
  }
  $('.game-raft').html(' ');
  $('.game-bargasht').html( ' ');
  if(arrGame1.length>0) {
    fc.drawLeagueGame.call($('.game-raft'), lang.awayMatches, arrGame1);
  }
  if(arrGame2.length>0) {
    fc.drawLeagueGame.call($('.game-bargasht'), lang.homeMatches,arrGame2);
  }

};

fc.drawLeagueGame = function(header , data){
  var Temps = {
    list: "<ul class='teamList'><li class='header'>{header} </li>{content}</ul>",
    item: '<li class="clearfix {isselect}"><div class="teamHome"><a class="inline-link" href="'+fc.address+'users/userprofile/{teamhomeid}">{teamhome}</a></div>' +
    '<div class="result"><a class="inline-link" href="'+fc.address+'matches/index/{matchId}">{result}</a></div>' +
    '<div class="teamAway"><a class="inline-link" href="'+fc.address+'users/userprofile/{teamAwayid}">{teamAway}</a></div> </li>'
  };
  var list = '';
  for(var i in data){
    var item = data[i];
    list += Temps.item.replace(/\{teamhome}/gi,item.hometeam)
      .replace(/\{teamhomeid}/gi,item.teamhomeid)
      .replace(/\{result}/gi,item.result)
      .replace(/\{teamAway}/gi,item.awayteam)
      .replace(/\{teamAwayid}/gi,item.teamAwayid)
      .replace(/\{matchId}/gi,item.matchId)
      .replace(/\{isselect}/gi,item.selected?'selected':'');
  }
  var tt = Temps.list.replace(/\{header}/gi,header)
      .replace(/\{content}/gi,list);
  $(this).append(tt);
};

$(function () {
  fc.setSelectedTab(0,0);
  //setTimeout(function(){ // database filler.!!!
  //  fc.createRandomImageForDb();
  //},2000);
  fc.showSponsorPopUp();

  fc.showLiveMatches($('.title'),fc.response['userInfo']['todayMatch']);

  fc.teamHeader.apply($('.teamInfo'), [{
    id: fc.response['userInfo']['User']['id'],
    name: fc.response['userInfo']['User']['teamname'],
    notification: fc.response.data['clubNotification'],
    stdInfos: {
      fanPercent: fc.response.data['teamInfo']['Team']['fanhappiness'],
      fanNo: fc.response.data['teamInfo']['Team']['fanclub']
    }
  }]);
  var arr = [];
  for (var i = 0; i < fc.response.data['leagueTableTime']['timeTable'].length; i++) {
    var stamp = fc.response.data['leagueTableTime']['timeTable'][i]['firsttime'];
    var obj = {};
    if (i == fc.response.data['leagueTableTime']['calendarInfo']['today']) {
      obj.isCurrent = true;
    }
    var d = new Date(parseInt(stamp) * 1000);
    obj.Number = d.getJalaliDate();
    obj.Name = d.getJalaliDay();
    obj.stamp = stamp;
    obj.match={
      friendly:fc.response.data['leagueTableTime']['timeTable'][i]['friendly'],
      knockout:fc.response.data['leagueTableTime']['timeTable'][i]['knockout'],
      league:fc.response.data['leagueTableTime']['timeTable'][i]['league']
    };
    arr.push(obj);
  }
  var num=0;
  fc.gamesCalendar.call($('.calenderSection'), arr, function (i,stamp) {
    if(num==0){
      num++;
      return;
    }
    $.ajax({
      url: fc.address+'leaguetables/getLeagueTable',
      method:'POST',
      data: 'leagueId='+fc.response.data['leagueTable'][0]['Leaguetable']['league_id']+
        '&leagueDayTime='+stamp
    }).success(function(data){
      data = JSON.parse(data);
      fc.response.data['leagueTable']=data.data['leagueTable'];
      fc.response.data['teamTodayMatch']=data.data['teamTodayMatch'];
      redraw();
    })
  });
  var leagueName =  lang.leagueTab.replace(/\{0}/,(fc.response.data['leagueInfo']['type']=='subleague'?
      lang.trainingly:lang.leagueGroup.replace(/\{0}/,fc.response.data['leagueInfo']['division'])));
  var initial =0;
  if(location.search) {
    var tab = location.search.split('=')[1];

    if(tab=='friendly'){
      initial = 2;
    }else if(tab=='knockout'){
      initial = 1;
    }else{
      initial=0
    }
  }
  fc.tabContentBuilder.call($('.tabAndContents'), [
    {name: leagueName+'<span id="league-future-num"></span>', btnImgClass: 'tab-icon bazihayelig-icon', target: fc.response.data['leagueInfo']['type']=='subleague'?'subleague':'league'},
    {name: lang.knockout+'<span id="knockout-future-num"></span>', btnImgClass: 'tab-icon jamehazfi-icon', target: 'knockout'},
    {name: lang.friendly+'<span id="friendly-future-num"></span>', btnImgClass: 'tab-icon bazidoostaneh-icon', target: 'friendly'}
  ],{initial:initial}, function (target) {
    const height = DATA[target].height+$('.myfcGIDetailedItem.'+target+'-game').length*280+$('.myfcGINormalItem.'+target+'-game').length*100+10;
    $('.animation-height').height(height);
    $('.content').height(height+76);

    $('.content-body').hide();
    $('.myfcGINormalItem').hide();
    $('.myfcGIDetailedItem').hide();

    setTimeout(function(){
      $('.content-body.'+target).show();
      $('.'+target+'-game').show();
    },300);
    if(DATA[target].hasData==0 ){
      $.ajax({
        url: fc.address + 'Knockouts/getKnockoutTable',
        method: 'POST',
        data: 'leagueId='+ fc.response.data['leagueTable'][0]['Leaguetable']['league_id']
      }).success(function(data){
        data = JSON.parse(data);
        if(!data.data.length){
          var div = $('<div>',{
            css: {
              position: 'absolute',
              'z-index':2000,
              top:180,
              right:350,
              height:50,
              'line-height':'50px',
              width:300,
              background:'rgba(255,255,255,0.9)',
              'text-align':'center',
              'border-radius':8
            }
          }).html(lang.noKnockout);
          $('.tree').addClass('dark-overlay').append(div);
          return;
        }
        var arr=[];
        var soonestMatch=-1;
        for(var i in data.data){
          var obj = {
            home:{team:'----',id:-1,logo:''},
            away:{team:'----',id:-1,logo:''},
            result:['-- : --']
          };
          var item = data.data[i];
          var key = '';
          if(item['Knockout']['away_match_id']){
            key='AwayMatch';
          }else if(item['Knockout']['home_match_id']){
            key='HomeMatch';
          }else{
            if(item['Knockout']['home_team_id']){
              obj.home={team:item['Home']['User']['teamname'],id:item['Home']['User']['id'],logo:fc.getTeamLogo(item['Home'])};
            }
            if(item['Knockout']['away_team_id']){
              obj.away={team:item['Away']['User']['teamname'],id:item['Away']['User']['id'],logo:fc.getTeamLogo(item['Away'])};
            }
            arr.push(obj);
            continue;
          }
          if(item[key]['Home']['user_id']==fc.response.userInfo.User.id || item[key]['Away']['user_id']==fc.response.userInfo.User.id){
            if(soonestMatch==-1 || soonestMatch<parseInt(item[key]['matchtime'])){
              soonestMatch=parseInt(item[key]['matchtime']);
            }
          }
          obj={
            home:{team:item[key]['Home']['User']['teamname'],id:item[key]['Home']['user_id'],logo:fc.getTeamLogo(item[key]['Home'])},
            away:{team:item[key]['Away']['User']['teamname'],id:item[key]['Away']['user_id'],logo:fc.getTeamLogo(item[key]['Away'])},
            id:item[key]['id']
          };
          if(item[key]['goalsaway']){
            obj['result']=[parseInt(item[key]['goalshome']), parseInt(item[key]['goalsaway'])];
          }else{
            obj['result']=[item[key]['state']=="1"?'LIVE':'VS'];
          }
          if(item[key]['penaltiesaway']) {
            obj['penalti']=[parseInt(item[key]['penaltieshome']), parseInt(item[key]['penaltiesaway'])]
          }
          arr.push(obj)
        }
        fc.fillTree.call($('.tree .tree-text'),arr);
        var time = data.serverTime || 0;
        //console.log(soonestMatch);
        setInterval(function(){
          time+=1;
          if(soonestMatch > parseInt(time)) {
            $('.remaining-time').html(fc.getHumanTimeDiff(soonestMatch, parseInt(time)));
          }else{
            $('.remaining-time').html();
          }
        },1000);
        $('.league-info').html(lang.leagueGroup.replace(/\{0}/,data.data[0]['Knockout']['level']));
      });
      DATA[target].hasData=1;
    }
  });

  redraw();

  $('#search-users').click(function(event) {
    event.preventDefault();
    var elem = $('#search-field');
    $.ajax({
      url: fc.address + 'users/searchUser',
      method: 'POST',
      data: 'start=0&length=10&userIdentifier='+elem.val(),
      success: function (data) {
        data = JSON.parse(data);
        if(data.status=='fail'){
          return;
        }
        fc.searchResult.call($('#search-field'),data['data']);
      }
    });
  });
  $('#friendly-match').ladda().click(function(event){
    event.preventDefault();
    var username = $('#search-field').attr('data-id');
    var elem = $(this);
    elem.ladda("start");
    $.ajax({
      url: fc.address + 'friendlymatches/newRequest',
      method: 'POST',
      data: 'invitedTeamId='+username,
      success: function (data) {
        fc.showServerPrompt(false,data);
        data = JSON.parse(data);
        $('#friendly-list').trigger('click');
      },
      complete: function(){
        elem.ladda("stop");
      }
    });
  });
  fc.drawFriendlyMatch('#match-list',fc.response.data['teamTodayFriendlyMatch']);
  var len=0;
  for(i=0;i<fc.response.data['teamTodayFriendlyMatch'].length;i++){
    if(fc.response.data['teamTodayFriendlyMatch'][i]['Friendlymatch']['state']=='pending'
        && fc.response.data['teamTodayFriendlyMatch'][i]['ToTeam']['user_id'] == fc.response.userInfo['User']['id']){
      len++;
    }
  }
  if(len!=0){
    var elem = $('#friendly-future-num');
    var temp = elem.html();
    elem.html(temp + '*');
  }
});
