var table=null;
var api =null;

fc.fitResultTableScroll=function(container){
  var list=$(container).closest('.match-list');
  var scrollW=list.width()||928;
  var headW=scrollW-15;
  var $wrapper=$(container+'_wrapper');
  $wrapper.find('.dataTables_scrollBody').css('width',scrollW);
  $wrapper.find('.dataTables_scrollHeadInner').css({'padding-left':0,'padding-right':15,width:headW});
  $wrapper.find('.dataTables_scrollHeadInner table').css({width:'100%'});
  $wrapper.find('.dataTables_scroll').addClass('nano');
  $wrapper.find('.dataTables_scrollBody').addClass('nano-content').css('overflow-y','scroll');
  $wrapper.find('.dataTables_scroll').nanoScroller({
    alwaysVisible: true,
    preventPageScrolling: true
  });
};

fc.drawCalender=function(){
  var leagueTable = fc.response.data['leagueTable'];
  if (!leagueTable || !leagueTable.length || !leagueTable[0]['Leaguetable']) {
    return;
  }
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
      data = fc.parseLegacyResponse(data);
      if (data.status !== 'success' || !data.data) {
        return;
      }
      fc.response.data['teamTodayMatch']=data.data['teamTodayMatch'];
      fc.drawTable(fc.response.data['teamTodayMatch'],'#match-list');
      var column = api.column( 0 );
      column.search( target.join('|') ,true).draw();
    }).fail(function(){
      fc.inform({status: 'fail', message: lang.error || 'error'});
    })
  });
};
fc.drawTable=function(data,container){
  if(table != null)table.fnDestroy();
  var tableRows = data.map(function(item){
    var me='goalsaway';
    var enemy='goalshome';
    var matchRes=null;
    if(fc.getMatchState(item.Match, fc.response.data['serverTime'])==2){
      if(item.Home.user_id==fc.response['userInfo']['User']['id']){
        me='goalshome';
        enemy='goalsaway';
      }
      if(parseInt(item.Match[me])>parseInt(item.Match[enemy])){
        matchRes="win";
      }else if(parseInt(item.Match[me])==parseInt(item.Match[enemy])){
        matchRes="draw";
      }else{
        matchRes="loose";
      }
      item.Result=matchRes;
    }

    var d = new Date(parseInt(item.Match.matchtime)*1000);
    d.setTime( d.getTime() + d.getTimezoneOffset()*60*1000 );

    return [item.Match.matchtype,
      item.Home.User.teamname,
      item.Home.User,
      item.Match.goalshome+' - '+item.Match.goalsaway,
      item.Away.User,
      item.Away.User.teamname,
      "",
      d.getHours() +':' + d.getMinutes(),
      item
    ];
  });
  $(container).html('');
  table = $(container).dataTable( {
    "paging":false,
    "order": [[ 1, "asc" ]],
    "info":false,
    "language":{
      "zeroRecords": lang.noGamesFound,
    },
    "scrollY":"355px",
    "data":tableRows,
    "columns": [
      { "title":lang.MatchType,"width": "182px" },
      { "title":lang.home,"width": "150px" },
      { "title":" ","width": "45px" },
      { "title":" ","width": "80px" },
      { "title":" ","width": "45px" },
      { "title":lang.away,"width": "150px" },
      { "title":lang.weather,"width": "85px" },
      { "title":lang.matchTime,"width": "140px" }
    ],
    "rowCallback": function( row, data ) {
      if(data[0]=='league'){
        $(row).find("td:eq(0)").addClass(data[0]).html(lang.leagueTable).append('<div style="display:none">league</div>');
      }else if(data[0]=='friendly'){
        $(row).find("td:eq(0)").addClass(data[0]).html(lang.friendlyTable).append('<div style="display:none">friendly</div>');
      }else{
        $(row).find("td:eq(0)").addClass(data[0]).html(lang.knockoutTable).append('<div style="display:none">knockout</div>');
      }
      var gameResult=null;
      if(data[8].Match['goalshome']==data[8].Match['goalsaway'] && data[8].Match['penaltieshome']){
        gameResult=data[8].Match.goalshome+'(0)'.replace('0',data[8].Match['penaltieshome'])+
            ' - '+'(0)'.replace('0',data[8].Match['penaltiesaway'])+data[8].Match.goalsaway;
      }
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

      $(row).find("td:eq(6)").html('<div class="weather-info '+data[8]['Match']['weather']+'-weather-icon"></div>');

      var tempState = fc.getMatchState(data[8].Match, fc.response.data['serverTime']);
      if(tempState==0) {
        $(row).find("td:eq(3)").html('<div class="game-result not-started">'+lang.notStarted+'</div>');
      }else if(tempState==1) {
        $(row).find("td:eq(3)").html('<div class="game-result in-progress">زنده</div>');
      }else {
        if(data[8]['Home']['User']['id']==fc.response.userInfo['User']['id']) {
          if (fc.whoIsWinner(data[8].Match) == 'Home') {
            $(row).find("td:eq(3)").html('<div class="game-result win">' + (gameResult?gameResult:data[3]) + '</div>');
          } else if (fc.whoIsWinner(data[8].Match) == 'Away') {
            $(row).find("td:eq(3)").html('<div class="game-result loose">' + (gameResult?gameResult:data[3]) + '</div>');
          }else{
            $(row).find("td:eq(3)").html('<div class="game-result draw">' + (gameResult?gameResult:data[3]) + '</div>');
          }
        }else if(data[8]['Away']['User']['id']==fc.response.userInfo['User']['id']) {
          if (fc.whoIsWinner(data[8].Match) == 'Away') {
            $(row).find("td:eq(3)").html('<div class="game-result win">' + (gameResult?gameResult:data[3]) + '</div>');
          } else if (fc.whoIsWinner(data[8].Match) == 'Home') {
            $(row).find("td:eq(3)").html('<div class="game-result loose">' + (gameResult?gameResult:data[3]) + '</div>');
          } else{
            $(row).find("td:eq(3)").html('<div class="game-result draw">' + (gameResult?gameResult:data[3]) + '</div>');
          }
        }
        else {
          $(row).find("td:eq(3)").html('<div class="game-result">'+(gameResult?gameResult:data[3])+'</div>');
        }
      }
      var $timeTd = $(row).find("td:eq(7)");
      var timeText = $timeTd.text().trim();
      $timeTd.empty();
      var $wrap = $('<div class="match-time-wrap"></div>');
      $wrap.append('<span class="match-time-text">' + timeText + '</span>');
      var $actions = $('<span class="match-time-actions"></span>');
      if((tempState===0 || tempState===1) &&
          (data[8]['Home']['User']['id']==fc.response.userInfo['User']['id'] ||
           data[8]['Away']['User']['id']==fc.response.userInfo['User']['id'])) {
        $actions.append('<a class="tactic-icon icon-20" href="' + fc.address + 'tactic/'+data[8].Match.id+'"></a>');
      }
      $actions.append('<a class="header-info icon-20" href="' + fc.address + 'matches/index/'+data[8].Match.id+'"></a>');
      $wrap.append($actions);
      $timeTd.append($wrap);
    },
    initComplete: function () {
      api = this.api();
      $(container+'_filter').remove();
      $('#last-game-table_filter').remove();
      fc.fitResultTableScroll(container);
    },
    drawCallback:function(){
      fc.fitResultTableScroll(container);
    }
  });
};
var target=[];
$(function() {
  fc.setSelectedTab(4);

  fc.showLiveMatches($('.title'),fc.response['userInfo']['todayMatch']);

  var s_elem = $('#season_select');
  for (var i in fc.response['data']['leagueSeason']) {
    var num = fc.response['data']['leagueSeason'].length-parseInt(i);
    var opt = '<option value="' + fc.response['data']['leagueSeason'][i]['league_id'] + '">' + lang.seasonNum.replace(/\{0}/,num) + '</option>';
    s_elem.append(opt);
    if(i==0){
      s_elem.val(fc.response['data']['leagueSeason'][i]['league_id']);
    }
  }
  s_elem.selectmenu({
    width: 110
  });
  //add event listener to elector
  s_elem.on('selectmenuselect', function () {
    var value = $(this).val();
    $.ajax({
      url: fc.address+'leaguetables/resultSeasonInfo',
      method:'POST',
      data: 'leagueId='+value
    }).success(function(data){
      data = fc.parseLegacyResponse(data);
      if (data.status !== 'success' || !data.data) {
        return;
      }
      fc.response.data['leagueTableTime']=data.data['leagueTableTime'];
      fc.response.data['teamTodayMatch']=data.data['teamTodayMatch'];
      fc.response.data['leagueTable']=data.data['leagueTable'];
      fc.drawCalender();
      fc.drawTable(data.data['teamTodayMatch'],'#match-list');
    }).fail(function(){
      fc.inform({status: 'fail', message: lang.error || 'error'});
    });
  });

  fc.drawCalender();
  fc.drawTable(fc.response.data['teamTodayMatch'],'#match-list');

  $('#showTable').click(function(event){
    event.preventDefault();
    var leagueTable = fc.response.data['leagueTable'];
    if (!leagueTable || !leagueTable.length) {
      fc.inform({status: 'fail', message: lang.noGamesFound || 'no data'});
      return;
    }
    fc.dialog({
      title:lang.leagueTable,
      message:'<div id="info-table"></div>',
      afterOpen: function() {
        fc.drawLeagueTable.call($('#info-table'), fc.response.data['leagueTable'].map(function (d, index) {
          return [index + 1, d['Team']['User']['teamname'], d['Leaguetable']['play'], d['Leaguetable']['points'],
            d['Leaguetable']['win'], d['Leaguetable']['draw'], d['Leaguetable']['loss'], parseInt(d['Leaguetable']['goalsfor']) - parseInt(d['Leaguetable']['goalsagainst']), d['Team']['User']['id']];
        }),false);
      }
    },[]);
  });

  $('.filter').click(function(){
    var _but=$(this);
    if(_but.hasClass('selected')){
      _but.removeClass('selected');
      target.splice(target.indexOf(_but.attr('data-target')),1);
    }else{
      _but.addClass('selected');
      target.push(_but.attr('data-target'));
    }
    var column = api.column( 0 );
    column.search( target.join('|') ,true).draw();
  });

});