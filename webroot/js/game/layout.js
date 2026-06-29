// Encoding: UTF-8

var fc = fc || {};

fc.buyRdPack = function(id){
  var temp = parseInt(id);

  vex.close();

  if(id==1){
    var currency="coin";
    var pack=1;
  }else if(id==2){
    currency="diamond";
    pack="pack1";
  }else{
    currency="diamond";
    pack="pack2";
  }
  $.ajax({
    url: fc.address + 'users/rndBuy',
    method: 'POST',
    data: 'currency='+currency+'&pack='+pack,
    success: function(d){
      if(d.status=='success'){
        ga('send', 'event', 'randd', 'buy', pack);
      }else{
        fc.showNotEnoughCoinDialog(currency);
      }
    }
  });
};

fc.showRdPopUp = function(){
  $.ajax({
  url: fc.address + 'users/rndCoinPrice',
  method: 'POST',
  success: function(d){
    d=JSON.parse(d);

    var cardTemplate ='<div class="rd-item-card drop-light-shadow" onclick="fc.buyRdPack({id})">' +
        '<div class="rd-top-inc"><div class="curr-icon topbar-rnd-icon icon-40"></div><span class="number">{addedRD}</span></div>'+
        '<div class="rd-inc-icon" style="background-image:url(\''+fc.address+'img/template/others/{photo}.png\')"></div>'+
        '<div class="card-narrow-footer" style="color:#fff;background-color:#29a147;padding:8px; border-bottom-right-radius: 8px; border-bottom-left-radius: 8px;">' +
        '<button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in" style="width: 75px;"><span class="ladda-label">خرید</span></button>' +
        '<div class="rd-price" style="float: left"><div class="curr-icon {icon} icon-20" style="margin-right:0"></div><span class="number" style="vertical-align:bottom; font-size:20px;">{priceRD}</span></div>'+
        '</div>'+
        '</div>';

    var content='';
    content += cardTemplate.replace(/\{addedRD}/gi,"10+")
        .replace(/\{id}/gi,"3")
        .replace(/\{icon}/gi,"Diamond-icon")
        .replace(/\{priceRD}/gi,"70")
        .replace(/\{photo}/gi,"RD3");
    content += cardTemplate.replace(/\{addedRD}/gi,"1+")
        .replace(/\{id}/gi,"2")
        .replace(/\{icon}/gi,"Diamond-icon")
        .replace(/\{photo}/gi,"RD2")
        .replace(/\{priceRD}/gi,"10");
    content += cardTemplate.replace(/\{addedRD}/gi,"1+")
        .replace(/\{id}/gi,"1")
        .replace(/\{icon}/gi,"coin-icon")
        .replace(/\{photo}/gi,"RD1")
        .replace(/\{priceRD}/gi, fc.getHumanNumber(d.data.coinPrice));

    fc.dialog({
      className: 'vex-theme-default vex-inc',
      title:lang.increaseResearch,
      message: '<div>'+lang.increaseResearchBody+'</div>'+content,
    });
    }
  });
};

fc.updateUserInfo = function (data) {
  //console.log(data);
  var elem1 = $('header .message');
  var value = parseInt(data['messages']) + parseInt(data['issue']);
  if (value) {
    elem1.find('.mail span').html(value).css('visibility', 'visible');
  } else {
    elem1.find('.mail span').css('visibility', 'hidden')
  }
  if (data['notification'])
    elem1.find('.msg span').html(data['notification']).css('visibility', 'visible');
  else {
    elem1.find('.msg span').css('visibility', 'hidden');
  }

  var elem2 = $('header .details');

  elem2.find('.name:eq(0) span').html(data['User']['teamname']).click(function (e) {
    window.location = fc.address + 'users/userprofile/' + data['User']['id'];
  });

  loadLogoIntoDiv([{
          src: fc.getTeamLogo(data['User']),
          div: elem2.find('.name:eq(0) .avatar')
        }]);
  elem2.find('.name:eq(0) .avatar').click(function (e) {
    window.location = fc.address + 'users/userprofile/' + data['User']['id'];
  });
  fc.changeValue(elem2.find('.name:eq(1)'),data['User']['coin'],'coin');
  fc.changeValue(elem2.find('.name:eq(2)'),data['User']['diamond'],'Diamond');
  fc.changeValue(elem2.find('.name:eq(3)'), data['User']['rndpoints'], 'randd');
  if(data['User']['password']===null){
    $('#getPassword').show();
  }
};

fc.changeValue=function(div,value,type){
  const wait={
    coin:0,
    Diamond:1000,
    randd:2000
  };
  var val = parseInt(div.attr('data-realvalue'));
  val=val||0;

  if(val!=value && val!=0 && val!=value){
    setTimeout(function(){
      fc.animateIncrease(value-val,{type:type});
      div.html(fc.getHumanNumber(value)).attr('data-realvalue',value);
    },1000+wait[type]);
  }else {
    div.html(fc.getHumanNumber(value)).attr('data-realvalue',value);
  }
};

fc.goToUserProfile = function (id) {
  window.location = fc.address + 'users/userprofile/' + id
};

fc.fillRankingTable = function (ranking) {
  var item = '<article onclick="fc.goToUserProfile({id})" style="height:{vali}px;">' +
      '<span class="arm"><div class="team-avatar"></div></span>' +
      '<div class="player-rank no-overflow">{name}</div>' +
      '<div class="star">{star}</div></article>';

  var g=0;
  for (var i in ranking) {
    if(g>=1) {
      var tmp = $(item.replace(/\{name}/gi, ranking[i]['User']['teamname'])
          .replace(/\{star}/gi, fc.getHumanNumber(ranking[i]['User']['score']))
          .replace(/\{id}/gi, ranking[i]['User']['id'])
          .replace(/\{vali}/gi, 40));
      loadLogoIntoDiv([
        {
          src: fc.getTeamLogo(ranking[i]['User']),
          div: tmp.find('.arm div')
        }
      ]);
      $(this).append(tmp);
    }else{
      tmp = $(item.replace(/\{name}/gi, ranking[i]['User']['teamname'])
          .replace(/\{star}/gi, fc.getHumanNumber(ranking[i]['User']['score']))
          .replace(/\{id}/gi, ranking[i]['User']['id'])
          .replace(/\{vali}/gi, 80));
      loadLogoIntoDiv([
        {
          src: fc.getTeamLogo(ranking[i]['User']),
          div: tmp.find('.arm div')
        }
      ]);
      $(this).append(tmp);
    }
    g++;
  }
};

fc.fillSelectedMatch = function(matches){
  var item = '<article><div class="rightBox" style="height: 36px;line-height: 36px"><div class="no-overflow" style="width: 80px;display: inline-block;">{awayTeam}</div><span class="arm">' +
      '<div class="team-avatar away-logo"></div></span></div>' +
      '<div class="center">{result}</div>' +
      '<div class="leftBox" style="height: 36px;line-height: 36px"><div class="no-overflow" style="width: 80px;display: inline-block;">{homeTeam}</div><span class="arm">' +
      '<div class="team-avatar home-logo"></div></span></div></article>';
  for (var i in matches) {
    var tmp = $(item.replace(/\{awayTeam}/gi, matches[i]['Away']['User']['teamname'])
        .replace(/\{homeTeam}/gi, matches[i]['Home']['User']['teamname'])
        .replace(/\{result}/gi, matches[i].Match.goalshome+':'+matches[i].Match.goalsaway));

    loadLogoIntoDiv([
      {
        src: fc.getTeamLogo(matches[i]['Home']['User']),
        div: tmp.find('.arm .home-logo')
      }
    ]);
    loadLogoIntoDiv([
      {
        src: fc.getTeamLogo(matches[i]['Away']['User']),
        div: tmp.find('.arm .away-logo')
      }
    ]);
    $(this).append(tmp);
  }
};

fc.changeNotifState=function(id,newState) {
  newState = newState || 2;
  $.ajax({
    url: fc.address + 'usernotifications/changeState',
    method: 'POST',
    data: 'id=' + id +
    '&state='+newState
  });
  if(newState==2) {
    var ids = id.split(',');
    for (var i = 0; i < ids.length; i++) {
      $('.notification-item[data-id=' + ids[i] + ']').remove();
    }
  }
};
var changeAvialableNotifStates=function(){
  var ids=[];
  $('#notif-list .notification-item').each(function(index,item){
    ids.push($(item).attr('data-id'));
  });
  fc.changeNotifState(ids.join(','),1);
};
var notificationMechanic = function () {
  var notifMes = '<a href="{href}" class="notification-item" data-id="{id}"><div class="btn btn-close" onclick="fc.changeNotifState({id})"><div class="icon-18 close-icon"></div></div><span>{content}</span></a>';
  var notifdefault = '<a class="notification-item"><span>{content}</span></a>';

  var data = fc.response.userInfo.notification;
  var content='';
  for (var i=0;i<data.length;i++){
    var item = data[i];
    var href = "";
    if(item.event=="2 yellow cards" || item.event=="red card" || item.event=="energy" || item.event=="spirit"
        || item.event=="age" || item.event=="injury" || item.event=="suspended" || item.event=="transfer player"){
      href = fc.address+'userplayers/index/'+item['userplayer_id'];
    }else if(item.event=="fans satisfaction"){
      href = fc.address+'leaguetables/result';
    }else if(item.event=="friend request"){
      href = fc.address+'users/userprofile/'+fc.response['userInfo']['User']['id'];
    }else if(item.event=="economic problem"){
      href = fc.address+'finance';
    }else if("friendly match request"){
      href = fc.address+'managment?tab=friendly';
    }

    content += notifMes.replace(/\{id}/gi,item.id)
      .replace(/\{content}/,item.text)
      .replace(/\{href}/,href);
  }
  if(data.length==0){
    content = notifdefault.replace(/\{content}/,lang.noMessage);
  }
  $('.notification-list').append(content);

  var notifOpen = false;
  var isOpening = false;
  var elem = $('#notif-wrapper');
  var inner = $('#notif-list').css('visibility','visible');
  var mech = function () {
    if (isOpening) {
      return;
    }
    if (notifOpen) {
      isOpening = true;
      elem.css('height', 0);
      setTimeout(function () {
        elem.hide();
        isOpening = false;
        notifOpen = false;
      }, 300);
    } else {
      changeAvialableNotifStates();
      isOpening = true;
      elem.css('display', 'block');
      setTimeout(function () {   //added this because it takes time to show div
        var h=0;
        $('.notification-item').each(function(){
          h+=$(this).height()+10;
        });
        elem.css('height',h+10);
        setTimeout(function () {
          inner.nanoScroller({
            preventPageScrolling: true,
          });
          isOpening = false;
          notifOpen = true;
        }, 300);
      }, 40);
    }
  };
  $('body').click(function(event){
    if(notifOpen){
      var tar = $(event.target);
      if(!tar.hasClass('close-icon') && !tar.parent().hasClass('notification-item') && !tar.hasClass('notification-item')){
        console.log(tar);
        mech();
      }
    }
  });
  $('#notif-btn').click(mech);
};

var slide=function(){

  var elem =$('.rank-container');
  var left=elem.css('left');
  var visual = '';
  var text = '';
  if(parseInt(left)==0){
    state = 'weekly-ranking';
    elem.css('left',-286);
    visual='● ◌';
    text=lang.weeklyRanking;
  }else{
    state = 'total-ranking';
    elem.css('left',0);
    visual='◌ ●';
    text=lang.totalRanking;
  }
  $('.rank .currentTop span').html(text);
  $('.rank .currentTop .toggle-rank').html(visual);
};

$(function () {
  if(fc.response) {
    fc.updateUserInfo(fc.response['userInfo']);
    fc.fillRankingTable.call($('.rank .total-ranking'), fc.response['userInfo']['ranking']['total']);
    fc.fillRankingTable.call($('.rank .weekly-ranking'), fc.response['userInfo']['ranking']['weekly']);
    fc.fillSelectedMatch.call($('.nowGame section'), fc.response['userInfo']['selectedMatch']);
  }
  var elem = $('#activated-email');
    if(elem.length){
        fc.animateIncrease(20,{type:'Diamond'});
    }
  notificationMechanic();
  $('#user-rd').click(function(){
    fc.showRdPopUp();
  });

  $('#getPassword a').click(function(e){
    e.preventDefault();
    window.ParsleyValidator
      .addValidator('sameas', function (value, same) {
        var val = $('#'+same).val();
        return val === value;
      }, 32);
    fc.dialog({
      title:lang.newPass,
      message: lang.newPassBody,
      hasValidation: true,
      form:
      '<div class="form-group form-validation-relative">'+
      '<label for="passNew">'+lang.password+':</label>'+
      '<input type="password" class="form-control" id="passNew" name="passNew"'+
      'data-parsley-required data-parsley-required-message="'+lang.passwordHint+'">'+
      '<div class="error-sign" title="">!'+
      '<div class="validation-mes"></div>'+
      '</div></div>'+
      '<div class="form-group form-validation-relative">'+
      '<label for="passNewRepeat">'+lang.passwordRepeat+':</label>'+
      '<input type="password" class="form-control" id="passNewRepeat" name="passNewRepeat"'+
      'data-parsley-required data-parsley-required-message="'+lang.passwordRepeatReq+'"'+
      'data-parsley-sameas="passNew" data-parsley-sameas-message="'+lang.passwordRepeatSame+'">'+
      '<div class="error-sign" title="">!'+
      '<div class="validation-mes"></div>'+
      '</div></div>',
      callback:function(e){
        if(!e || e.passNewRepeat!=e.passNew){
          return;
        }
        $('#getPassword').hide();
        $.ajax({
          url: fc.address + 'users/setPasswordGoogle',
          method: 'POST',
          data: 'newPassword=' + e['passNew'],
          success: fc.showServerPrompt
        });

      }
    },[{},{color:'red'}])
  });
  $(document).ajaxComplete(function (e, jqxhr) {
    jqxhr.fail(function( jqXHR, textStatus,er){
      if(er=="Forbidden") {
        location.reload();
      }
    });
    jqxhr.done(function (data) {
      data = JSON.parse(data);
      if(data['status']=='not enough resource' && data.data){
        fc.showNotEnoughCoinDialog(data.data);
      }
      if (data['userInfo']) {
        fc.response['userInfo']=data['userInfo'];
        fc.updateUserInfo(data['userInfo']);
      }
      if(data['tasks']){
        delete data['tasks']['viewed'];
        delete data['tasks']['accepted'];
        console.log(data);
        Tut.showTutorial(data['tasks']);
      }
    });
  });
  var state = 'total-ranking';
  var timer = setInterval(slide,10000);
  $('.toggle-rank').click(
      function() {
        clearTimeout(timer);
        slide();
      });

  var transition = false;
  $('.message>.search').click(function () {
    var elem = $('.message>.search-box');
    if (transition) {
      return;
    }
    if (elem.hasClass('box-thin')) {
      transition = true;
      elem.css('visibility','visible');
      elem.css({'width': 125,'margin':5,'padding':'2px 8px 2px 8px'}).removeClass('box-thin');
      setTimeout(function () {
        transition = false;
      }, 300);
    } else {
      var username = elem.val();
      $('.message>.search').css('background-image','url('+fc.address+'img/template/fcicons/loading/loadinfo.gif'+')');
      $.ajax({
        type: "POST",
        url: fc.address + "users/searchUser",
        data: 'start=0&length=10&userIdentifier=' + username,
        success: function (response) {
          $('.message>.search').css('background-image','url('+fc.address+'img/template/fcicons/topbar/topbar-search-w.png'+')');
          response = fc.parseLegacyResponse(response);
          if (response.status !== 'success' || !response.data) {
            fc.searchResult.call($('.message>.search-box'), {count: 0, list: []}, function(id){
              if(id==-1){ return; }
              window.location.href = fc.address+'users/userprofile/'+id;
            });
            return;
          }
          fc.searchResult.call($('.message>.search-box'),response['data'],function(id){
            if(id==-1){
              return;
            }
            window.location.href = fc.address+'users/userprofile/'+id;
          });
        }
      })
    }
  });
  $('.message>.search-box').bind('keyup', function(e)
  {
    if (e.keyCode === 13)
    {
      e.preventDefault();
      $('.message>.search').trigger('click');
    }
  });
  setTimeout(function(){
    $('[title]').tooltip();
  },1000);

  var elements = document.querySelectorAll('input[data-price-beauty="true"]');
  for(var i=0;i<elements.length;i++){
    elements[i].addEventListener('input', function(i)
    {
      elements[i].value = fc.beautyPrice(parseInt(elements[i].value.replace(/,/gi,'')) || '');
    }.bind(null,i));
  }
});
