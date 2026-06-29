// Encoding: UTF-8

var fc=fc||{};

fc.KnockoutLevelCalculator =function(){
  var FirstLevelXp = 50;
  var Ratio = 2.0;

  this.GetMaxXpOfLevel=function(level){
    return FirstLevelXp * (Math.pow(level, Ratio));
  };

  this.GetCurrentLevel=function(xp)
  {
    var i = 1;
    var sum = 0;
    do
    {
      if (this.GetMaxXpOfLevel(i) + sum > xp)
        return i;

      sum += this.GetMaxXpOfLevel(i);
      i++;

    } while (true);
  };

  this.GetCurrentXp=function(xp){
    var i = 1;
    var sum = 0;
    do
    {
      if (this.GetMaxXpOfLevel(i) + sum > xp)
      {
        return xp - sum;
      }

      sum += this.GetMaxXpOfLevel(i);
      i++;

    } while (true);
  }
};

var sendFriendRequest=function(id,e){
  var id=id||fc.response.data['User']['id'];
  fc.confirm(lang.sendFriendRequest,false,function(){
    $.ajax({
      url:fc.address+'friends/sendFriendRequest',
      method:'POST',
      data: 'friendUserId='+id
    }).success(function(d){
      fc.showServerPrompt(false,d);
    });
  });
};
var sendUnFriendRequest=function(elem,id,e){
  var id=id||fc.response.data['User']['id'];
  fc.confirm(lang.areYouShore,true,function(){
    $.ajax({
      url:fc.address+'friends/deleteFriend',
      method:'POST',
      data: 'friendUserId='+id
    }).success(function(d){
      d=fc.parseLegacyResponse(d);
      if( d.status=='success') {
        elem.remove();
      }
    });
  });
};
var sendAcceptFriendRequest=function(elem,id,e){
  var id=id||fc.response.data['User']['id'];
  $.ajax({
    url:fc.address+'friends/acceptFriendRequest',
    method:'POST',
    data: 'requestId='+id
  }).success(function(d){
    d=fc.parseLegacyResponse(d);
    if( d.status=='success') {
      elem.find('.acceptfriend').remove();
    }
  });
};

var addToFriendList=function(data){
  var playerId = fc.response.data['User']['id'];
  var userId = fc.response['userInfo']['User']['id'];
  var userTeamName = fc.response.data['User']['teamname'];
  for(var i in data){
    var elem = $('.friend.sample-card').clone();
    var item = data[i];
    if(playerId==userId){
      if(item.state==0){
        elem.find('.friend-icon').clone().addClass('acceptfriend').click(sendAcceptFriendRequest.bind(null,elem,item['request_id'])).prependTo(elem).find('span').remove();
      }
      elem.find('.friend-icon').not('.acceptfriend').addClass('unfriend').click(sendUnFriendRequest.bind(null,elem,item.id)).find('span').html('-');
    }else{
      elem.find('.friend-icon').click(sendFriendRequest.bind(null,item.id));
    }

    elem.removeClass('sample-card').removeClass('hide');
    elem.find('.player-name').attr('href',fc.address+'users/userprofile/'+item.id).find('span').html(item['teamname']);
    loadLogoIntoDiv([{
      src: fc.getTeamLogo(item),
      div: elem.find('.avatar')
    }]);
    elem.insertBefore('.friend.sample-card');
  }
  if( data.length==0){
    elem=$('<div class="btn-wrapper text-center" style="margin-top:80px;"><button class="btn btn-lg friend-list-empty" onclick="sendFriendRequest()">'+lang.iAmAlone+'</button></div>');
    elem.insertBefore('.friend.sample-card');
  }

};

var initBuildings = function(data){
  for(var i in data){
    if(data.hasOwnProperty(i)){
      var item = data[i];
      var elem = $('.'+i);
      if(i=="Userstadium"){
        item = item["Stadium"];
      }
      if(item.level){
        elem.css('visibility','visible');
        elem.addClass('level-color-'+item.level);
        elem.find('.building-header-right span').html(item.level);
        elem.find('.building-header-right .building-img').css('background-image','url(\'{0}\')'.replace(/\{0}/,fc.getBuildingByLevel(i,item['level'])));
        elem.find('.building-header-left span.number').html(fc.getCriticalValue(i,item));
      }
    }
  }
};
var initPlayerList = function(data){
  fc.fillPlayerData(data[0]);
  $('#player-skill .top-large-header .form-group').find('input').val(data[0]['name']);
  var cont = [];
  for(var i in data){
    var item = data[i];
    var option = $('<option>', {'data-score':item['accuracy'],
    'data-position':fc.POSITIONS[item['position']],
    'data-number':item['shirtnumber'],
    'data-index':i,
    text:item['name']}).appendTo($('#select-player'));
  }

  $.widget( "custom.playerlistselect", $.ui.selectmenu, {
    _renderItem: function( ul, item ) {
      var li = $( "<li>",{'data-index':item.element.attr('data-index')});

      li.html('<div class="col-sm-2">'+item.element.attr('data-score')+'</div>'+
      '<div class="col-sm-6 no-overflow">'+item.label+'</div>'+
      '<div class="col-sm-2">'+item.element.attr('data-position')+'</div>'+
      '<div class="col-sm-2">'+item.element.attr('data-number')+'</div>');

      return li.appendTo( ul );
    }
  });
  $('#select-player').playerlistselect({
    position:{ my: "right top", at: "right bottom", collision: "none" },
    create: function( event, ui ) {
      var ul = $('#select-player-menu');
      ul.parent().addClass('nano').css('width','280');
      ul.addClass('nano-content ').css({'height':'100%','direction':'ltr'});
    },
    open: function(e,u){
      var ul = $('#select-player-menu').parent();
      setTimeout(function(){
        ul.css('left',ul.css('left')-17);
      },1000);
      ul.nanoScroller({
        alwaysVisible: true,
        preventPageScrolling: true
      });
    },
    change: function(e,u){
      fc.fillPlayerData(data[u.item.index]);
    }
  })
      .playerlistselect( "menuWidget" )
      .addClass( "ui-menu-icons" );

};

var initStats = function(){
  var data = fc.response.data['User'];
  for(var i in data) {
    if (data.hasOwnProperty(i)) {
      if(i=='score' || i=='weeklyscore'){
        $('.stat-item.'+i).find('.number').html('<span>'+fc.getHumanNumber(data[i])+'</span>');
      }else{
        $('.stat-item.'+i).find('.number').html('<span>'+data[i]+'</span>');
      }
    }
  }
  data = fc.response.data['Team']['info'];
  for(i in data) {
    if (data.hasOwnProperty(i)) {
      $('.stat-item.'+i).find('.number').html('<span>'+data[i]+'</span>');
      $('.stat-fans.'+i).find('.number').html('<span>'+data[i]+'</span>');
    }
  }
  $('.stat-item.total-game').find('.number').html(parseInt(data['win'])+parseInt(data['loss'])+parseInt(data['draw']));
  $('.stat-item.friendly').find('.number').html(parseInt(data['friendlyMatch']));
  loadLogoIntoDiv([{
    src: fc.getTeamLogo(fc.response.data['User']),
    div: $('#userInfo').find('.logo-150')
  }]);
};

var initButtons = function(){
  var playerId = fc.response.data['User']['id'];
  var userId = fc.response['userInfo']['User']['id'];
  if(playerId!=userId){
    console.log("salam");
    $('.normal-card-left').css('height',1140);

    var sendMessage = $('<button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in" style="font-size: 14px"><span class="ladda-label">'+lang.sendMessage+'</span></button>')
        .appendTo('.normal-card-left .card-narrow-footer');
    var reqFriend = $('<button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in" style="font-size: 14px"><span class="ladda-label">'+lang.friendRequest+'</span></button>')
        .appendTo('.normal-card-left .card-narrow-footer');
    var friendlyMatch = $('<button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in" style="font-size: 14px"><span class="ladda-label">'+lang.friendlyMatch+'</span></button>')
        .appendTo('.normal-card-left .card-narrow-footer');
    var report = $('<button class="btn btn-error btn-inline ladda-button" data-style="zoom-in" style="font-size: 14px"><span class="ladda-label">'+lang.crimeReport+'</span></button>')
        .appendTo('.normal-card-left .card-narrow-footer');

    reqFriend.click(sendFriendRequest.bind(null,playerId));
    var editor=null;
    sendMessage.click(function(){
      fc.dialog({
        title: lang.sendMessage,
        message: "",
        form: '<div class="form-group">' +
        '<label for="subject1">'+lang.subject+'</label>' +
        '<input class="form-control" type="text" name="subject1" id="subject1">' +
        '</div><div class="form-group"><label for="content1">'+lang.messageBody+'</label>' +
        '<textarea class="form-control" id="content1" name="content"></textarea></div>',
        callback: function (data) {
          if(!data){
            return;
          }
          var bod = tinyMCE.get('content1').getContent();
          tinyMCE.get('content1').remove();
          var sub = data['subject1'];
          $.ajax({
            url: fc.address + 'Messages/sendMessage',
            method: 'POST',
            data: 'userIdReceiver=' + playerId + '&subject=' + sub + '&content=' + bod
          }).success(function (d) {
            d = fc.parseLegacyResponse(d);
            fc.inform(d);
          });
        }, afterOpen: function () {
          editor = tinymce.init({
            selector: "#content1",
            theme: "modern",
            statusbar : false,
            directionality:'rtl',
            plugins: [
              "autolink link charmap preview hr anchor pagebreak",
              "visualblocks visualchars",
              "nonbreaking contextmenu directionality",
              "emoticons paste textcolor colorpicker textpattern"
            ],
            toolbar1: "undo redo | styleselect bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link",
            toolbar2: "forecolor backcolor emoticons",
            menubar: false,
            toolbar_items_size: 'small'

          });
        }
      },[{},{color:'red'}]);
    });
    report.click(function(){
      fc.dialog({
        title: lang.crimeReport,
        message: lang.crimeReportReason,
        form: '<div class="form-group">' +
        '<label for="category">'+lang.reason+'</label>' +
        '<select class="form-control" id="category" name="category" style="height: auto !important;">' +
            '<option value="2">'+lang.badWord+'</option>'+
            '<option value="3">'+lang.cheatReport+'</option>'+
            '<option value="4">'+lang.other+'</option>'+
        '</select></div>'+
        '<div class="form-group">' +
        '<label for="content2">'+lang.subject+'</label>' +
        '<input type="text" class="form-control" id="subject2" name="content"></div>'+
        '<div class="form-group">' +
        '<label for="content2">'+lang.description+'</label>' +
        '<textarea class="form-control" id="content2" name="content"></textarea></div>',
        callback: function (data) {
          if(!data){
            return;
          }
          var sub = data['subject2'];
          var content = data['content2'];
          var cat = data['category'];
          $.ajax({
            url: fc.address+'issues/submitNewIssueByUser',
            method: 'POST',
            data: 'userid='+fc.response.data['User']['id']+'&teamname='+fc.response.data['User']['teamname']+
            '&explaination=' + content + '&issuecategoryid='+cat+'&subject='+sub
          }).success(function (d) {
            d = fc.parseLegacyResponse(d);
            fc.inform(d);
          });
        }
      },[{},{color:'red'}]);
    });
    friendlyMatch.click(function(){
      fc.dialog({
        title: lang.friendlyMatch,
        message: lang.friendlyMatchRequestBody,
        callback: function (data) {
          if(data){
            $.ajax({
              url: fc.address+'friendlymatches/newRequest',
              method: 'POST',
              data: 'invitedTeamId=' + fc.response.data['Team']['info']['id']
            }).success(function (d) {
              d = fc.parseLegacyResponse(d);
              fc.inform(d);
            });
          }
        }
      },[{},{color:'red'}]);
    });
  }
};
var initLastGames=function(){
  var lastGames = $('#last-game-table').dataTable({
    "paging":false,
    "order": [[ 1, "asc" ]],
    "info":false,
    "language":{
      emptyTable:lang.noGamesYet
    },
    "data":fc.response.data['Team']['Match'].map(function(data){
      return [
        data['matchtype'],
        data['Home']['User']['teamname']  || "unknown",
        data['goalshome']+' : '+data['goalsaway'],
        data['Away']['User']['teamname'] || "unknown",
        data['state'],
        data
      ];
    }),
    "scrollY":"200px",
    "columns":[
      { "title":lang.MatchType,"width": "40px" },
      { "title":lang.home,"width": "180px" },
      { "title":" ","width": "80px" },
      { "title":lang.away,"width": "180px" },
      { "title":" ","width": "40px" }
    ],
    "rowCallback": function( row, data ) {
      var content = "";
      const cupClass ={
        league:'bazihayelig-icon',
        knockout:'jamehazfi-icon',
        friendly:'bazidoostaneh-icon'
      };
      content='<div class="cup-small-icon '+cupClass[data[0]]+'"></div>';
      $(row).find("td:eq(0)").html(content);
      $(row).find("td:eq(4)").html('<a href="'+fc.address+'matches/index/'+data[5]['id']+'" class="header-info" style="top:4px;"></a>');
    },
    initComplete: function () {
      $('#last-game-table_filter').remove();
      $('#last-game-table_wrapper .dataTables_scrollBody').css('width',481);
      $('#last-game-table_wrapper .dataTables_scrollHeadInner').css({'padding-left':0,'padding-right':15,width:449});
      $('#last-game-table_wrapper .dataTables_scrollHeadInner table').css({width:'100%'});

      $('#last-game-table_wrapper .dataTables_scroll').addClass('nano');
      $('#last-game-table_wrapper .dataTables_scrollBody').addClass('nano-content');
      $('#last-game-table_wrapper .dataTables_scroll').nanoScroller({
        alwaysVisible: true,
        preventPageScrolling: true
      });

    },
    drawCallback: function () {
      $('#last-game-table_filter').remove();
      $('#last-game-table_wrapper .dataTables_scrollBody').css('width',481);
      $('#last-game-table_wrapper .dataTables_scrollHeadInner').css({'padding-left':0,'padding-right':15,width:449});
      $('#last-game-table_wrapper .dataTables_scrollHeadInner table').css({width:'100%'});
    }
  });

  $('.dataTables_scroll').bind('scrollend',function(){
    $.ajax({
      url: fc.address+'matches/getRecentMatch',
      method: 'POST',
      data: 'start='+fc.response.data['Team']['Match'].length+'&length=6'
    }).success(function(data){
      data = fc.parseLegacyResponse(data);
      data=data.data;
      var start = fc.response.data['Team']['Match'].length;
      fc.response.data['Team']['Match']=fc.response.data['Team']['Match'].concat(data);
      lastGames.api().rows.add(data.map(function(d){
        d['id']=d['Match']['id'];
        return [ d['Match']['matchtype'],
          d['Home']['User']['teamname']  || "unknown",
          d['Match']['goalshome']+' : '+d['Match']['goalsaway'],
          d['Away']['User']['teamname'] || "unknown",
          d['Match']['state'],
          d];
      }),false).draw();

      //$("#last-game-table_wrapper .dataTables_scroll").nanoScroller();
      $('#last-game-table_wrapper .dataTables_scroll').nanoScroller({
        alwaysVisible: true,
        preventPageScrolling: true,
        scroll: 'bottom',
        scrollTop: (start)*40
      });

    });
  });

};

fc.showTrophies=function(trop) {
  const tropType = {
    'league-first': trop['league_first_place'],
    'league-sec': trop['league_second_place'],
    'league-third': trop['league_third_place'],
    'total-winner': trop['league_winner_of_winner'],
    'friendly-tour': trop['league_friendly'],
    'tour-winner': trop['knockout'],
  };
  for(var i in tropType){
    if(!tropType.hasOwnProperty(i)){
      continue;
    }
    var item = tropType[i];
    var elem = $('.achievement.'+i);
    if(item!=0){
      elem.find('.achievement-number').html(item);
    }else{
      elem.addClass('grayscale light-overlay');
    }
  }
};
var initSponsor=function(sponsor){
  var cont = $('.sponsor-wrapper');
  const contractInfo={
    '1':{logo: 'noa-games.png',sign: 'Sign1.png'},
    '2':{logo: 'virajlogo.png',sign: 'Sign2.png'},
    '3':{logo: 'profclogo.png',sign: 'Sign3.png'},
    '4':{logo: 'fifa_logo.png',sign: 'Sign4.png'}
  };
  if(sponsor && sponsor['sponsor_id']  ) {
    cont.find('.sponsor-button').hide();
    cont.find('.sponsor-desc').show();
    loadLogoIntoDiv([{
      src: fc.address + 'img/template/fcicons/contract/'+contractInfo[sponsor['sponsor_id']].logo,
      div: cont.find('.sponsor-logo')
    }]);
  }else{
    cont.find('.sponsor-logo').html(lang.sponsorContractFinished);
    cont.find('.sponsor-button').show();
    cont.find('.sponsor-desc').hide();
  }
};

$(function(){
  fc.showTrophies(fc.response.data.Team.info);
  $('.achievement').click(function(){
    if($(this).hasClass('grayscale')){
      return;
    }
    fc.showCupPopUp();
  });
  var headerName = $('#userInfo');
  headerName.find('.top-header:eq(1) span').html(fc.response.data['User']['teamname']);

  var levelCal = new fc.KnockoutLevelCalculator();
  var currentLevel = levelCal.GetCurrentLevel(fc.response.userInfo['User']['score']);
  var maxXp = levelCal.GetMaxXpOfLevel(currentLevel);
  var minXp = levelCal.GetMaxXpOfLevel(currentLevel-1);
  var currentXp =levelCal.GetCurrentXp(fc.response.userInfo['User']['score']);

  headerName.find('.prog-bar').progressbar({
    value: currentXp,
    min: minXp,
    max: maxXp
  });
  headerName.find('.progress-name').html(currentXp);
  headerName.find('.progress-level').html(currentLevel);

  initLastGames();

  addToFriendList(fc.response.data['friends']);
  var num=1;
  $('.friend-list').parent().nanoScroller({
    alwaysVisible: true,
    preventPageScrolling: true
  }).bind('scrollend',function(){
    $.ajax({
      url: fc.address+'friends/getFriends',
      method: 'POST',
      data: 'start='+ num*8+ '&length=8'
    }).success(function(data){
      data = fc.parseLegacyResponse(data);
      const elem = $('.friend-list');
      if(!data.data.length){
        elem.parent().nanoScroller({}).unbind('scrollend');
        return;
      }
      num++;
      data=data.data;
      var obj={
        'Friendrequesteruser':[],
        'Friendseconduser':[]
      };
      for(var i in data) {
        var item = data[i];
        if (item['Requesteruser']['id'] == fc.response.userInfo.User['id']) {
          obj['Friendseconduser'].push(item['Seconduser']);
        } else {
          obj['Friendrequesteruser'].push(item['Requesteruser']);
        }
      }

      addToFriendList(obj);
      elem.parent().nanoScroller({});
      elem.parent().nanoScroller({
        alwaysVisible: true,
        preventPageScrolling: true,
        scrollBottom: 75
      });
    });
  });

  var chart=fc.response.data['Userranking'];
  var userRankingchart = [{
    name: 'ranking', data: [], color: '#22ff22',
    dataLabels: {
      enabled: true,
      backgroundColor: '#22ff22',
      borderColor: "#fff",
      borderRadius: 12,
      borderWidth: 2,
      crop: false,
      overflow: "none",
      color: "#fff",
      y: 15
    }
  }];
  for (var i in chart) {
    if(!chart.hasOwnProperty(i)){
      continue;
    }
    userRankingchart[0].data.push([(parseInt(chart[i]['time']) * 1000), parseInt(chart[i]['rank'])]);
  }
  fc.initChart($('#c3-chart')[0],userRankingchart,{inverted:true});

  initBuildings(fc.response.data['Userbuilding']);

  initStats();

  initPlayerList(fc.response.data['Team']['Userplayer']);

  initButtons();

  initSponsor(fc.response.data['Usersponsor']);
});
