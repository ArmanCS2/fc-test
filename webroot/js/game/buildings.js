// Encoding: UTF-8
var getBuildingTitle = function(type,b,temp){
  switch(type){
    case "Stadium":
      return lang.stadiumAbility1.replace(/\{0}/,parseInt(b['capacity'])+parseInt(temp['Seat'][3]['number']))+ '<br>' +
          lang.stadiumAbility2.replace(/\{0}/,b['ticket_price']);
    case "Hospital":
      return lang.hospitalAbility1.replace(/\{0}/,b['injury_recovery']) + '<br>'+
          lang.hospitalAbility2.replace(/\{0}/,b['preparation_recovery']);
    case "Managebuilding":
      return lang.manageAbility1.replace(/\{0}/,b['reputation']) + '<br>' +
          lang.manageAbility2.replace(/\{0}/,b['produce_coin_per_day']);
    case "Rnd":
      return lang.rndAbility1.replace(/\{0}/,b['capacity'])+ '<br>' +
          lang.rndAbility2.replace(/\{0}/,b['generate_per_day']);
    case "Transferbuilding":
      return lang.transAbility1.replace(/\{0}/,b['transfer_tax']);
    case "Trainingground":
      return lang.trainAbility1.replace(/\{0}/,b['train_time']);
    case "Transport":
      return lang.transportAbility1.replace(/\{0}/,b['satisfaction']) + '<br>' +
          lang.transportAbility2.replace(/\{0}/,b['capacity']);
    case "Youthacademy":
      return lang.academyAbility.replace(/\{0}/,b['transfer_youth_player']);
    case "Dressing":
      return lang.dressingAbility.replace(/\{0}/,b['recover_energy']);
    case "Museum":
      return lang.museumAbility.replace(/\{0}/,b['income']);
    case "Parking":
      return lang.parkingAbility1.replace(/\{0}/,b['income'])+'<br>' +
          lang.parkingAbility2.replace(/\{0}/,b['capacity']);
    case "Restaurant":
      return lang.restaurantAbility1.replace(/\{0}/,b['income']);
    case "Seat":
      return lang.seatAbility.replace(/\{0}/,b['number']);
    case "Scoreboard":
      return lang.boardAbility.replace(/\{0}/,b['distance_view']);
    case "Pitchgrass":
      return lang.pitchAbility.replace(/\{0}/,b['reduce_injury']);
    default :
    break;
  }
};
var upgradeBuilding = function(b,type){
  var btn=this;
  var price = '';
  if(b['fee_coin']!='0'){
    price = '<div class="highlight">'+
    '<div>'+fc.beautyPrice(b['fee_coin'])+'</div>'+
    '<div class="icon-20 coin-icon" style="float: left"></div>'+
    '</div>';
  }else if(b['fee_diamond']!='0'){
    price = '<div class="highlight">'+
    '<div>'+b['fee_diamond']+'</div>'+
    '<div class="icon-20 Diamond-icon" style="float: left"></div>'+
    '</div>';
  }else{
    price = '<div class="highlight">'+
        '<div>'+lang.nothing+'</div>'+
        '</div>';
  }
  fc.generalDialog({body:lang.buildingUpgradePopupBody.replace(/\{0}/,b['level']).replace(/\{1}/,type).replace(/\{2}/,price),
    header: lang.buildingUpgradePopupHeader.replace(/\{0}/,type)},false,null,
      function(){
        console.log(btn);
        btn.ladda('start');
    $.ajax({
      url: fc.address+'Userbuildings/upgradeBuilding',
      method: 'POST',
      data: 'buildingId='+b['id']+'&buildingType='+type
    }).success(function(data){
      var d = JSON.parse(data);
      if(d.status=="success") {
        var Type = type.charAt(0).toUpperCase() + type.slice(1);
        var isStadium = false;
        if(fc.response.data.userBuilding[Type]) {
          var buildLevel = fc.response.data.userBuilding[Type].level;
        }else{
          isStadium = true;
          buildLevel = fc.response.data.userBuilding['Userstadium'][Type] && fc.response.data.userBuilding['Userstadium'][Type].level;
        }
        if(buildLevel && buildLevel>b.level) {
          ga('send', 'event', 'building', 'upgrade', type);
        }else{
          ga('send', 'event', 'building', 'downgrade', type);
        }
        $.ajax({
          url: fc.address + 'Userbuildings/userBuilding',
          method: 'GET'
        }).success(function (data) {
          data = JSON.parse(data);
          console.log(data);
          fc.response.data.userBuilding = data.data.userBuilding;
          fc.response.data.servertime = data.data.servertime;
          initBuildingNavBar(false);
          isStadium && showSubmenuNav(false);
        });
      }else{
        fc.showServerPrompt(true,data);
      }
    }).complete(function(){
      btn.ladda('stop');
    });
  });
};
var upgradeStadiumBuilding = function(id,type){
  $.ajax({
    url: fc.address+'Userstadia/upgradeStadiumBuilding',
    method: 'POST',
    data: 'buildingId='+id+'&buildingType='+type
  }).success(function(data){
    var d = JSON.parse(data);
    if(d.status=="success") {
      $.ajax({
        url: fc.address + 'Userbuildings/userBuilding',
        method: 'GET'
      }).success(function (data) {
        data = JSON.parse(data);
        console.log(data);
        fc.response.data.userBuilding = data.data.userBuilding;
        fc.response.data.servertime = data.data.servertime;
        showSubmenuNav(false);
      });
    }else{
      fc.showServerPrompt(true,data);
    }
  });
};
var fillBuildingBody = function(type,b,elem,isMine){
  elem.empty();
  var addedAmount=0;
  if(type == "Stadium"){
    if(isMine){
      addedAmount = parseInt(b[type]['capacity'])+((b['Seat'] &&b['Seat'].length!=0) ?parseInt(b['Seat']['number']):0);
      b = b[type];
    }
  }
  if(!isMine){
    elem.append('<div class="col-sm-6 item">'+
    '<div class="highlight">'+
    '<div>'+b['rnd']+'</div>'+
    '<div class="icon-20 randd-icon" style="float: left"></div>'+
    '</div> </div>'+
    '<div class="col-sm-6 text-left item"><span class="media-middle">R&D</span></div>');
    if(b['fee_coin']!='0') {
      elem.append('<div class="col-sm-6 item">' +
      '<div class="highlight">' +
      '<div>' + fc.beautyPrice(b['fee_coin']) + '</div>' +
      '<div class="icon-20 coin-icon" style="float: left"></div>' +
      '</div> </div>' +
      '<div class="col-sm-6 text-left item"><span class="media-middle">'+lang.buy+'</span></div>');
    }else{
      elem.append('<div class="col-sm-6 item">' +
      '<div class="highlight">' +
      '<div>' + b['fee_diamond'] + '</div>' +
      '<div class="icon-20 Diamond-icon" style="float: left"></div>' +
      '</div> </div>' +
      '<div class="col-sm-6 text-left item"><span class="media-middle">'+lang.buy+'</span></div>');
    }
  }
  if(b['maintenance_coin']!='0') {
    elem.append('<div class="col-sm-6 item">' +
    '<div class="highlight">' +
    '<div>' + fc.beautyPrice(b['maintenance_coin']) + '</div>' +
    '<div class="icon-20 coin-icon" style="float: left"></div>' +
    '</div> </div>' +
    '<div class="col-sm-6 text-left item"><span class="media-middle">'+lang.maintenance+'</span></div>');
  }else{
    elem.append('<div class="col-sm-6 item">' +
    '<div class="highlight">' +
    '<div>' + b['maintenance_diamond'] + '</div>' +
    '<div class="icon-20 Diamond-icon" style="float: left"></div>' +
    '</div> </div>' +
    '<div class="col-sm-6 text-left item"><span class="media-middle">'+lang.maintenance+'</span></div>');
  }
  if(addedAmount!=0){
    elem.append('<div class="col-sm-6 item">'+
        '<div class="highlight">'+
        '<div>'+addedAmount+'<span> نفر</span></div>'+
        '</div> </div>'+
        '<div class="col-sm-6 text-left item"><span class="media-middle">'+lang.currentCapacity+'</span></div>');
  }
};
var getBuildingGeneralInfoDiv = function(type){
  const template = '<a class="help-info drop-light-shadow" href="'+fc.address+'pages/help?topic=buildingmanager">' +
      '<div class="help">{content}</div>' +
      '</div>';
  switch (type){
    case "Stadium":
      return $(template.replace(/\{content}/gi,lang.stadiumGeneralInfo));
    case "Hospital":
      return $(template.replace(/\{content}/gi,lang.hospitalGeneralInfo));
    case "Managebuilding":
      return $(template.replace(/\{content}/gi,lang.manageGeneralInfo));
    case "Rnd":
      return $(template.replace(/\{content}/gi,lang.rndGeneralInfo));
    case "Transferbuilding":
      return $(template.replace(/\{content}/gi,lang.transferGeneralInfo));
    case "Trainingground":
      return $(template.replace(/\{content}/gi,lang.trainingGeneralInfo));
    case "Transport":
      return $(template.replace(/\{content}/gi,lang.transportGeneralInfo));
    case "Youthacademy":
      return $(template.replace(/\{content}/gi,lang.academyGeneralInfo));
    case "Dressing":
      return $(template.replace(/\{content}/gi,lang.dressingGeneralInfo));
    case "Museum":
      return $(template.replace(/\{content}/gi,lang.museumGeneralInfo));
    case "Parking":
      return $(template.replace(/\{content}/gi,lang.parkingGeneralInfo));
    case "Restaurant":
      return $(template.replace(/\{content}/gi,lang.restaurantGeneralInfo));
    case "Seat":
      return $(template.replace(/\{content}/gi,lang.seatGeneralInfo));
    case "Scoreboard":
      return $(template.replace(/\{content}/gi,lang.scoreBoardGeneralInfo));
    case "Pitchgrass":
      return $(template.replace(/\{content}/gi,lang.pitchGeneralInfo));
  }
};
var showBuildings = function(type){
  $('.building-body').fadeOut(300,function() {
    $('.building-body').empty();
    var g=0;
    for (var i in fc.response.data.building[type]) {
      g++;
      var b = fc.response.data.building[type][i];
      if(type=='Stadium'){
        b=b[type];
      }
      var elem = $('.building-card-item.sample-card').clone();
      elem.removeClass('sample-card').removeClass('hide');
      elem.find('.top-large-header span').html(getBuildingTitle(type, b,fc.response.data.building[type][i]));
      elem.find('.right-header span').html(b['level']);
      loadImageIntoDiv(
          [
            {src:fc.getBuildingByLevel(type,b['level']),
              div:elem.find('.right-header .building-avatar-icon')}
          ]);
      elem.find('.card-header').addClass('level-color-' + b['level']);
      elem.find('.btn').ladda();
      if ((fc.response.data.userBuilding[type] && fc.response.data.userBuilding[type]['id'] == b['id'])) {
        elem.find('.tik').removeClass('invisible');
        fillBuildingBody(type, fc.response.data.userBuilding[type], elem.find('.card-body .row .col-sm-6 .row'), true);
        elem.find('.btn').addClass('btn-error').click(function(){
          window.open(fc.address+'users/map?center='+type,'_blank');
        }).find('span').html(lang.position);
      } else if (fc.response.data.userBuilding['User' + type.toLowerCase()] && fc.response.data.userBuilding['User' + type.toLowerCase()][type]['id'] == b['id']) {
        elem.find('.tik').removeClass('invisible');
        fillBuildingBody(type, fc.response.data.userBuilding['User' + type.toLowerCase()], elem.find('.card-body .row .col-sm-6 .row'), true);
        elem.find('.btn').addClass('btn-error').click(function(){
          window.open(fc.address+'users/map?center='+type,'_blank');
        }).find('span').html(lang.position);
      } else {
        fillBuildingBody(type, b, elem.find('.card-body .row .col-sm-6 .row'), false);
        elem.find('.btn').addClass('btn-ok').click(upgradeBuilding.bind(elem.find('.btn'),b,type.toLowerCase()));
        if((fc.response.data.userBuilding[type] && fc.response.data.userBuilding[type]['level'] < b['level']) ||
            (fc.response.data.userBuilding['User' + type.toLowerCase()] && fc.response.data.userBuilding['User' + type.toLowerCase()][type]['level'] < b['level'])){
          elem.find('.btn span').html(lang.downgrade);
        }else if((fc.response.data.userBuilding[type] && fc.response.data.userBuilding[type]['level'] > b['level']) ||
            (fc.response.data.userBuilding['User' + type.toLowerCase()] && fc.response.data.userBuilding['User' + type.toLowerCase()][type]['level'] < b['level'])){
          elem.find('.btn span').html(lang.upgrade);
        }else{
          elem.find('.btn span').html(lang.buy);
        }
      }

      $('.building-body').prepend(elem);
    }
    $('.building-body').prepend(getBuildingGeneralInfoDiv(type));
    $('.building-body').css('height',(Math.ceil(g/2))*168+65);
    var number =76 + 70 + 360;
    if(type=='Stadium'){
      number+=52;
    }
    $('.content').height((Math.ceil(g/2))*168+5 + number);
    $('.building-body').fadeIn(300);
  });
};
var showSubBuildings = function(type,stadiumId){
  stadiumId = parseInt(stadiumId)-1;
  var items = fc.response.data.building.Stadium[stadiumId][type];
  $('.building-body').fadeOut(300,function() {
    $('.building-body').empty();
    var g=0;
    for (var i in items) {
      g++;
      var b = items[i];
      var elem = $('.building-card-item.sample-card').clone();
      elem.removeClass('sample-card').removeClass('hide');
      elem.find('.top-large-header span').html(getBuildingTitle(type, b));
      elem.find('.right-header span').html(b['level']);
      loadImageIntoDiv(
          [
            {src:fc.getBuildingByLevel(type,b['level']),
              div:elem.find('.right-header .building-avatar-icon')}
          ]);
      elem.find('.right-header .building-avatar-icon').addClass('avatar-sub-icon');
      elem.find('.card-header').addClass('level-color-' + b['level']);
      if ((fc.response.data['userBuilding']['Userstadium'][type] && fc.response.data['userBuilding']['Userstadium'][type]['level']==b['level'])) {
        elem.find('.tik').removeClass('invisible');
        elem.find('.card-body .row .col-sm-3 .absolute-down').html('<span class="text-left">'+lang.bought+'</span>');
      }else if ((fc.response.data['userBuilding']['Userstadium'][type] && fc.response.data['userBuilding']['Userstadium'][type]['level']<b['level'])) {
        elem.addClass('grayscale');
        elem.find('.card-body .row .col-sm-3 .absolute-down').html(' ');
      }else{
        elem.find('.card-body .row .col-sm-6 .row').append('<div class="col-sm-6 item">' +
        '<div class="highlight">' +
        '<div>' + fc.beautyPrice(b['fee_coin']) + '</div>' +
        '<div class="icon-20 coin-icon" style="float: left"></div>' +
        '</div> </div>' +
        '<div class="col-sm-6 text-left item"><span class="media-middle">'+lang.buy+'</span></div>');
        elem.find('.btn').addClass('btn-ok');
        elem.find('.btn span').html(lang.buy);
        if(fc.response.data['userBuilding']['Userstadium'][type] && fc.response.data['userBuilding']['Userstadium'][type]['level']){
          elem.find('.btn span').html(lang.upgrade);
        }
      }
      elem.find('.btn').click(upgradeStadiumBuilding.bind(null,b['id'],type.toLowerCase()));
      $('.building-body').prepend(elem);
    }
    $('.building-body').prepend(getBuildingGeneralInfoDiv(type));

    $('.building-body').css('height',Math.ceil(g/2)*168+65);
    $('.content').height(Math.ceil(g/2)*168+5 + 76 + 70 + 52 + 360);
    $('.building-body').fadeIn(300);
  });
};
var showSubmenuNav = function(isInit){
  $('.building-tab-nav').fadeIn(600).css('height',40);
  elems = $('.building-tab').each(function(index, item){
    var elem = $(item);
    var classes = $(item).attr('class').split(' ');
    var otherClass = classes.filter(function(item){ return item!='building-tab'});
    if(fc.response.data['userBuilding']['Userstadium'].hasOwnProperty(otherClass)){
      elem.children().first().html(fc.response.data['userBuilding']['Userstadium'][otherClass]['level'] || ' ');
    }else{
      elem.children().first().html(' ');
    }
  });
  for ( var i in fc.response.data['userBuilding']['Userstadium']){
    if(fc.response.data['userBuilding']['Userstadium'].hasOwnProperty(i)){
      var elem = $('.building-tab.'+i);
      if(elem.length>0){
        elem.children().first().html(fc.response.data['userBuilding']['Userstadium'][i]['level'] || ' ');
      }
    }
  }
  if(isInit) {
    fc.toggleItems($('.building-tab'), function () {
      var temp = $(this).attr('class');
      var className = null;
      var parts = temp.split(' ');
      for (var i in parts) {
        if (parts[i] != 'building-tab' && parts[i] != 'selected') {
          className = parts[i];
        }
      }
      if (className == 'Stadium') {
        showBuildings(className);
      } else {
        showSubBuildings(className, fc.response.data['userBuilding']['Userstadium']['Stadium']['id']);
      }
    });
    $('.building-tab.Stadium').trigger('click');
  }else{
    $('.building-tab.selected').trigger('click');
  }
};
var initBuildingNavBar = function(isInit){
  calculateSalaries();
  for( var i in fc.response.data['userBuilding']){
    if(fc.response.data['userBuilding'].hasOwnProperty(i) && i!='Userbuilding') {
      var item = fc.response.data['userBuilding'][i];
      if($('.' + i).length || i=='Userstadium'){
        var elem =$('.' + i);
        if(!item || !item['id']){
          continue;
        }
        if($('.' + i).length==0){
          elem = $('.Stadium');
          item = item['Stadium']
        }
        if(i=="Youthacademy"){
          elem.find('.level').removeClass('hide');
          elem.find('.building-price').html('<div><span></span> '+lang.toPayment+'</div>'
          +'<div class="price"><div>250</div><div class="icon-20 coin-icon-dark"></div></div>');
          elem.find('.building-info').html('      <span></span>'+lang.youthPlayerTransfer);
        }
        elem.find('.level').html(item.level);
        elem.find('.building-image .avatar-icon').css('background-image','url(\''+fc.getBuildingByLevel(i,item.level)+'\')');
        elem.find('.building-price span').html(fc.getHumanTimeDiff(fc.response.data['userBuilding']['Userbuilding'][i.toLocaleLowerCase()+'_maintenance_time'],fc.response.data['servertime']));
        if(item['maintenance_coin']!='0') {
          elem.find('.building-price .price').html('<div>'+fc.beautyPrice(item['maintenance_coin'])+'</div><div class="icon-20 coin-icon-dark"></div>');
        }else{
          elem.find('.building-price .price').html('<div>'+item['maintenance_diamond']+'</div><div class="icon-20 Diamond-icon-dark"></div>');
        }
        elem.find('.building-info span').html(fc.getCriticalValue(i,item));
      }
    }
  }

  if(isInit) {
    fc.toggleItems($('.building-type-card'),function(){
      $('.building-tab-nav').css('height',0).fadeOut(600);
      var temp = $(this).attr('class');
      var className = $(this).attr('data-building');

      if(className=='Stadium'){
        showSubmenuNav(true);
      }else{
        showBuildings(className);
      }
    });
    if(location.search) {
      var building = location.search.split('=')[1];
      $('.building-type-card.'+building).trigger('click');
      if(building=='Transferbuilding'){
        $('.building-left-handler').trigger('click');
      }
    }else {
      $('.building-type-card.Stadium').trigger('click');
    }
  }else{
    $('.building-type-card.selected').trigger('click');
  }
};
var calculateSalaries = function(){
  var coin=0;
  var diamond=0;
  for(var i in fc.response.data['userBuilding']){
    if(fc.response.data['userBuilding'].hasOwnProperty(i) && i!= 'Userbuilding'){
      var item = fc.response.data['userBuilding'][i];
      if(i=='Userstadium'){
        item = fc.response.data['userBuilding'][i]['Stadium'];
      }
      if(!item || !item.id){
        continue;
      }
      coin += parseInt(item.maintenance_coin);
      diamond += parseInt(item.maintenance_diamond);
    }
  }
  const coinElem =$('#fee_coin_price');
  const diamondElem = $('#fee_diamond_price');
  if(coin>0) {
    coinElem.parent().show();
    coinElem.html(fc.beautyPrice(coin));
  }else{
    coinElem.parent().hide();
  }
  if(diamond>0) {
    diamondElem.parent().show();
    diamondElem.html(fc.beautyPrice(diamond));
  }else{
    diamondElem.parent().hide();
  }
  if(diamond>0 && coin>0) {
    $('.diamond-plus').show();
  }else{
    $('.diamond-plus').hide();
  }
};
$(function () {
  fc.setSelectedTab(0,2);
  var isMoving=false;
  function showHideHandle(r){
    if(r==0){
      $('.building-right-handler').hide();
    }else{
      $('.building-right-handler').show();
    }
    if(r==-322){
      $('.building-left-handler').hide();
    }else{
      $('.building-left-handler').show();
    }
  }
  $('.building-right-handler').click(function(){
    if(isMoving){
      return;
    }
    var r = parseInt($('.inner-scroller').css('right'))+161;
    if(r<=0){
      isMoving=true;
      $('.inner-scroller').css('right',r);
      setTimeout(function(){
        showHideHandle(r);
        isMoving=false;
      },400);
    }
  });
  $('.building-left-handler').click(function(){
    if(isMoving){
      return;
    }
    var r = parseInt($('.inner-scroller').css('right'))-161;
    if(r>=-322){
      isMoving=true;
      $('.inner-scroller').css('right',r);
      setTimeout(function(){
        showHideHandle(r);
        isMoving=false;
      },400);
    }
  });

  initBuildingNavBar(true);
});
