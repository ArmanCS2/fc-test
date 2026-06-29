// Encoding: UTF-8

var fillStaffBody = function(type,b,elem,isMine){
  var price ='';
  if(b['fee_coin']!='0'){
    price ='<div class="highlight">'+
    '<div class="icon-20 coin-icon" style="float: left"></div><div>'+fc.beautyPrice(b['fee_coin'])+'</div></div>';
  }else{
    price ='<div class="highlight">'+
    '<div class="icon-20 Diamond-icon" style="float: left"></div><div>'+b['fee_diamond']+'</div></div>';
  }
  switch (type){
    case "Trainer":
      elem.html('<div class="row" style="position: absolute;top:0; left:15px; width: 265px;">'+
    '<div class="col-sm-6 item-small" style="color: green">'+lang.trainPerDay.replace(/\{0}/,'<span>'+b['train_time']+'</span>') +
    '</div><div class="col-sm-6 text-left item-small">'+lang.trainTime+': </div>'+
    '<div class="col-sm-6 item-small" style="color: green">'+lang.trainMinute.replace(/\{0}/,'<span>'+b['time_per_person'].split(',').slice(-1)[0]+'</span>')+
    '</div><div class="col-sm-6 text-left item-small">'+lang.eachPlayer+': </div></div>'+
    '<div class="row" style="position: absolute;bottom:-85px; left:15px; width: 265px;">'+
    '<div class="col-sm-6 item">'+price+'</div>'+
    '<div class="col-sm-6 text-left item"><span class="media-middle">'+lang.monthlySalary+': </span></div></div>');
      return;
    case "Assistantcoach":
        elem.html('<div class="row" style="position: absolute;top:0; left:15px; width: 265px;">'+
      '<div class="col-sm-6 item-small" style="color: green">'+b['ability']+
      '</div><div class="col-sm-6 text-left item-small">'+lang.ability+': </div></div>'+
      '<div class="row" style="position: absolute;bottom:-85px; left:15px; width: 265px;">'+
      '<div class="col-sm-6 item">'+price+'</div>'+
      '<div class="col-sm-6 text-left item"><span class="media-middle">'+lang.monthlySalary+': </span></div></div>');
      return;
    case "Doctor":
      elem.html('<div class="row" style="position: absolute;top:0; left:15px; width: 265px;">'+
      '<div class="col-sm-6 item-small" style="color: green"><span>'+b['reduce_injury']+'</span> %'+
      '</div><div class="col-sm-6 text-left item-small">'+lang.decreaseInjury+': </div></div>'+
      '<div class="row" style="position: absolute;bottom:-85px; left:15px; width: 265px;">'+
      '<div class="col-sm-6 item">'+price+'</div>'+
      '<div class="col-sm-6 text-left item"><span class="media-middle">'+lang.monthlySalary+': </span></div></div>');
      return;
    case "Bodybuildingtrainer":
      elem.html('<div class="row" style="position: absolute;top:0; left:-30px; width: 300px;">'+
      '<div class="col-sm-6 item-small" style="color: green"><span>'+b['reduce_injury']+'</span> %'+
      '</div><div class="col-sm-6 text-left item-small">'+lang.decreaseInjuryProbability+':</div>'+
      '<div class="col-sm-6 item-small" style="color: green"><span>'+b['increase_energy']+'</span> %'+
      '</div><div class="col-sm-6 text-left item-small">'+lang.increaseEnergy+': </div></div>'+
      '<div class="row" style="position: absolute;bottom:-85px; left:15px; width: 265px;">'+
      '<div class="col-sm-6 item">'+price+'</div>'+
      '<div class="col-sm-6 text-left item"><span class="media-middle">'+lang.monthlySalary+': </span></div></div>');
      return;
    case "Transfermanager":
      elem.html('<div class="row" style="position: absolute;top:0; left:15px; width: 265px;">'+
      '<div class="col-sm-6 item-small" style="color: green">'+lang.transferPlayerNumber.replace(/\{0}/,'<span>'+b['max_transfer']+'</span>')+
      '</div><div class="col-sm-6 text-left item-small">'+lang.totalTransfers+': </div></div>'+
      '<div class="row" style="position: absolute;bottom:-85px; left:15px; width: 265px;">'+
      '<div class="col-sm-6 item">'+price+'</div>'+
      '<div class="col-sm-6 text-left item"><span class="media-middle">'+lang.monthlySalary+': </span></div></div>');
      return;
    case "Coachacademy":
      elem.html('<div class="row" style="position: absolute;top:0; left:15px; width: 265px;">'+
      '<div class="col-sm-6 item-small" style="color: green">'+lang.academyPlayers.replace(/\{0}/,'<span>'+b['train_person']+'</span>')+
      '</div><div class="col-sm-6 text-left item-small">'+lang.academyTrainAbility+': </div></div>'+
      '<div class="row" style="position: absolute;bottom:-85px; left:15px; width: 265px;">'+
      '<div class="col-sm-6 item">'+price+'</div>'+
      '<div class="col-sm-6 text-left item"><span class="media-middle">'+lang.monthlySalary+': </span></div></div>');
      return;
  }
};
var upgradeStaff = function(staff,type,fire){
  var id=staff['id'];
  var src ='';
  if(fire==true){
    src = fc.address+'Userstaffs/fireStaff';
  }else{
    src = fc.address+'Userstaffs/upgradeStaff';
  }
  var btn = this;
  btn.ladda('start');
  var price = '';
  if(staff['fee_coin']!='0'){
    price = '<div class="highlight">'+
        '<div>'+fc.beautyPrice(staff['fee_coin'])+'</div>'+
        '<div class="icon-20 coin-icon" style="float: left"></div>'+
        '</div>';
  }else{
    price = '<div class="highlight">'+
        '<div>'+staff['fee_diamond']+'</div>'+
        '<div class="icon-20 Diamond-icon" style="float: left"></div>'+
        '</div>';
  }
  var message = lang.staffUpgradeMessage.replace(/\{0}/,staff['name']).replace(/\{1}/,price);
  if(fire===true){
    message = lang.staffDowngradeMessage.replace(/\{0}/,staff['name']);
  }
  fc.confirm(message,fire,function(d){
    if(!d){
      btn.ladda('stop');
      return;
    }
    $.ajax({
      url: src,
      method: 'POST',
      data: 'staffId='+id+'&staffType='+type
    }).success(function(data){
      var d = JSON.parse(data);
      //print('here success');
      if(d.status=="success") {
        var Type = type.charAt(0).toUpperCase() + type.slice(1);
        if(fire===true) {
          ga('send', 'event', 'staff', 'fire', type);
        }else if(!fc.response.data.userStaff[Type] || fc.response.data.userStaff[Type].level>staff.level) {
          ga('send', 'event', 'staff', 'upgrade', type);
        }else{
          ga('send', 'event', 'staff', 'downgrade', type);
        }
        $.ajax({
          url: fc.address + 'Userstaffs/userStaff',
          method: 'GET'
        }).success(function (data) {
          data = JSON.parse(data);

          console.log(data);
          fc.response.data.userStaff = data.data.userStaff;
          fc.response.data.servertime = data.data.servertime;
          initStaffNavBar(false);
        })
      }else{
        fc.showServerPrompt(true,data);
      }
    }).complete(function(){
      //print('2dad');
      btn.ladda('stop');
    });
  },true)
};
var getStaffGeneralInfoDiv = function(type){
  const template = '<a class="help-info drop-light-shadow" href="'+fc.address+'pages/help?topic=staffmanager">' +
      '<div class="help">{content}</div>' +
      '</a>';
  switch (type){
    case "Trainer":
      return $(template.replace(/\{content}/gi,lang.trainerGeneralInfo));
    case "Assistantcoach":
      return $(template.replace(/\{content}/gi,lang.assistantCoachGeneralInfo));
    case "Doctor":
      return $(template.replace(/\{content}/gi,lang.doctorGeneralInfo));
    case "Bodybuildingtrainer":
      return $(template.replace(/\{content}/gi,lang.bodyBuildingGeneralInfo));
    case "Transfermanager":
      return $(template.replace(/\{content}/gi,lang.transferManagerGeneralInfo));
    case "Coachacademy":
      return $(template.replace(/\{content}/gi,lang.coachAcademyGeneralInfo));
  }
};

var showStaffs = function(type){
  $('.staff-body').fadeOut(300,function() {
    var element=$('.staff-body');
    element.empty();
    var g=0;
    for (var i in fc.response.data.staff[type]) {
      g++;
      var b = fc.response.data.staff[type][i];
      var elem = $('.staff-card-item.sample-card').clone();
      elem.removeClass('sample-card').removeClass('hide');
      elem.find('.top-large-header span').html(b['name']);
      elem.find('.right-header span').html(b['level']);
      elem.find('.right-header .staff-card-avatar').css('background-image','url(\'{0}\')'.replace(/\{0}/,fc.getStaffByLevel(type,b['level'])));
      elem.find('.card-header').addClass('level-color-' + b['level']);
      elem.find('.btn').ladda();
      if ((fc.response.data.userStaff[type] && fc.response.data.userStaff[type]['id'] == b['id'])) {
        elem.find('.tik').removeClass('invisible');
        fillStaffBody(type, fc.response.data.userStaff[type], elem.find('#stats-wrapper'), true);
        if(type=='Assistantcoach' || type =='Trainer'){
          elem.find('.btn').hide();
        }else {
          elem.find('.btn').addClass('btn-error').html(lang.fireStaff).click(upgradeStaff.bind(elem.find('.btn'), b, type.toLowerCase(),true));
        }
      } else {
        fillStaffBody(type, b, elem.find('#stats-wrapper'), false);
        elem.find('.btn').addClass('btn-ok').click(upgradeStaff.bind(elem.find('.btn'),b,type.toLowerCase()));
      }

      $('.staff-body').prepend(elem);
    }
    element.prepend(getStaffGeneralInfoDiv(type));
    element.css('height',(Math.ceil(g/2))*168+70);
    element.fadeIn(300,function(){
      $('.content').height($('.main-window').outerHeight() + 76);
    });
  });
};

var initStaffNavBar = function (isInit) {
  const cards = $('.staff-type-card');
  calculateSalaries();
  for( var j=0;j<cards.length;j++){
    var i = cards.eq(j).attr('data-staff');
    var elem =cards.eq(j);
    if(fc.response.data['userStaff'].hasOwnProperty(i) && fc.response.data['userStaff'][i]['id']!=null) {
      var item = fc.response.data['userStaff'][i];
      elem.removeClass('buyStaff');
      elem.find('.default-icon').hide();
      if(elem.length){
        if (item['fee_coin'] != '0') {
          elem.find('.staff-price').html('<div class="level">'+item.level+'</div>'+
          '<div class="price"><div class="icon-20 coin-icon-dark"></div><div>'+fc.beautyPrice(item['fee_coin'])+'</div></div>');
        } else {
          elem.find('.staff-price').html('<div class="level">'+item.level+'</div>'+
          '<div class="price"><div class="icon-20 Diamond-icon-dark"></div><div>'+item['fee_diamond']+'</div></div>');
        }
        elem.find('.avatar-icon').show().css('background-image','url(\''+fc.getStaffByLevel(i,item.level)+'\')');

        elem.find('.staff-info').html('<div class="staff-title">'+item.name+
        '</div><div class="staff-subtitle no-overflow">'+lang.staffContractFinish+': '+
        '<span>'+fc.getHumanTimeDiff(fc.response.data['userStaff']['Userstaff'][i.toLocaleLowerCase()+'_salary_time'],fc.response.data['servertime'])+'</span></div>');
      }
    }else{
      elem.find('.avatar-icon').hide();
      elem.find('.default-icon').show();
      if(i=='Doctor')
        elem.find('.staff-price').html(lang.doctorAbility);
      if(i=='Bodybuildingtrainer')
        elem.find('.staff-price').html(lang.bodyBuildingAbility);
      if(i=='Transfermanager')
        elem.find('.staff-price').html(lang.transferManagerAbility);
      if(i=='Coachacademy')
        elem.find('.staff-price').html(lang.coachAcademyAbility);
      elem.find('.staff-info').html('<button class="btn btn-ok" style="margin-top:6px;">'+lang.acceptStaff+'</button>');
    }
  }
  if(isInit) {
    fc.toggleItems($('.staff-type-card'), function () {
      var className = $(this).attr('data-staff');
      showStaffs(className);
    });
    if(location.search) {
      var staff = location.search.split('=')[1];
      $('.staff-type-card.'+staff).trigger('click');
    }else {
      $('.staff-type-card.Trainer').trigger('click');
    }
  }else{
    $('.staff-type-card.selected').trigger('click');
  }
};
var calculateSalaries = function(){
  var coin=0;
  var diamond=0;
  for(var i in fc.response.data.userStaff){
    if(fc.response.data.userStaff.hasOwnProperty(i) && i!= 'Userstaff'){
      coin += parseInt(fc.response.data.userStaff[i].fee_coin);
      diamond += parseInt(fc.response.data.userStaff[i].fee_diamond);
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
  fc.setSelectedTab(0,1);

  initStaffNavBar(true);
});
