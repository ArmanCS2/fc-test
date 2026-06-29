// Encoding: UTF-8
var fc = fc || {};
var playerCirlcles=[];
fc.fillPlayerData = function (data, type) {
  //console.log(data);
  var elem = $('#player-skill');
  elem.removeClass('grayscale light-overlay');
  elem.find('.card-narrow-footer').empty();
  if (type == 'buy') {
    if (data.state == '2') {
      var buyBtn = $('<button class="btn btn-ok btn-inline ladda-button buy-player-btn" data-style="zoom-in"><span class="ladda-label">'+lang.employ+'</span></button>');
      elem.find('.card-narrow-footer').append(buyBtn);
      buyBtn.ladda().click(function () {
        var btn = $(this);
        btn.ladda('start');
        $.ajax({
          url: fc.address + 'Userplayers/transferPlayer',
          method: 'POST',
          data: 'userplayerId=' + data.id,
          success: function(d){
            fc.showServerPrompt(false,d);
            d=fc.parseLegacyResponse(d);
            if(d.status=='success'){
              ga('send', 'event', 'userplayer', 'buy', data.id);
            }
            if(d.status=='success') {
              data.state = '1';
              fc.fillPlayerData(data, type);
            }
          },
          complete: function () {
            btn.ladda('stop');
          }
        });
      });
    }
  } else if (type == 'sell') {
    if (data.state == '2') {
      var cancelCell = $('<button class="btn btn-ok btn-inline ladda-button cancel-sell-player-btn" data-style="zoom-in"><span class="ladda-label">'+lang.cancelSellPlayer+'</span></button>');
      elem.find('.card-narrow-footer').append(cancelCell);
      cancelCell.ladda().click(function () {
        var btn = $(this);
        btn.ladda('start');
        $.ajax({
          url: fc.address + 'Userplayers/cancelSellPlayer',
          method: 'POST',
          data: 'userplayerId=' + data.id,
          complete: function () {
            btn.ladda('stop');
            fc.redrawPlayerInfo();
          }
        }).success(function (resp) {
          fc.showServerPrompt(true, resp);
          resp = fc.parseLegacyResponse(resp);
          if (resp.status == 'success') {
            if(typeof sellPlayerListTable !=='undefined'){
              sellPlayerListTable.api().row($('[data-id='+data.id+']')).remove().draw();//.add(['-',fc.POSITIONS[data.position], data.name, data.coin_price, data.diamond_price,data]).draw(false);
            }
            if ($('#player-list_wrapper').length) {
              fc.updateTable({id: data.id, state: '1'});
            }else{
              var key='coin_price';
              if(c=='diamond'){
                key='diamond_price'
              }
              fc.response.data['Userplayer']['state']='1';
              fc.response.data['Userplayer']['coin_price']="0";
              fc.response.data['Userplayer']['diamond_price']="0";
            }
          }
        });
      });
    } else {
      var sellPlayer = $('<button class="btn btn-ok btn-inline ladda-button sell-player-btn" data-style="zoom-in"><span class="ladda-label">'+lang.sell+'</span></button>');
      var ridPlayer = $('<button class="btn btn-ok btn-inline ladda-button riddance-player-btn" data-style="zoom-in"><span class="ladda-label">'+lang.fire+'</span></button>');

      window.ParsleyValidator
          .addValidator('parsprice', function (value) {
            value = value.replace(/,/gi,'');
            var type = $('#priceType').val();
            var min=$('#minCoin').html().replace(/,/gi,'');
            var max=$('#maxCoin').html().replace(/,/gi,'');
            if(type=='diamond'){
              min=$('#minDiamond').html().replace(/,/gi,'');
              max=$('#maxDiamond').html().replace(/,/gi,'');
            }
            return (parseInt(min) <= parseInt(value) && parseInt(value) <= parseInt(max));
          }, 32);

      elem.find('.card-narrow-footer').append(sellPlayer).append(ridPlayer);
      sellPlayer.ladda().click(function () {
        var btn = $(this);
        btn.ladda('start');
        $.ajax({
          url: fc.address + 'Userplayers/sellPlayer',
          method: "POST",
          data: 'userplayerId=' + data.id + '&minmaxCalculaor=true',
          success: function (resp) {
            fc.showServerPrompt(true,resp);
            resp = fc.parseLegacyResponse(resp);
            if(resp.status!='success') {
              return;
            }
            resp = resp.data;
            fc.dialog(
              {
                title: lang.sell,
                message: lang.insertSellPrice,
                hasValidation: true,
                ValidationPosition:{my: "right", at: "left-50"},
                form: '<div class="clearfix" style="width: 100%;margin-top:10px">' +
                  '<div class="form-group form-validation-relative clearfix" style="line-height: 35px">'+
                  '<label for="price" style="float: right">'+lang.sellPrice+':</label>'+
                  '<input id="price" type="text" class="form-control" name="price" style="float:right; width:60%" data-price-beauty="true"'+
                  'data-parsley-required data-parsley-required-message="'+lang.sellPriceReq+'"'+
                  'data-parsley-parsprice="nothing" data-parsley-parsprice-message="'+lang.sellPriceFormat+'">'+
                  '<input name="priceType" id="priceType" type="hidden" value="coin">' +
                  '<div class="coin-icon icon-20 icon-toggle selected" data-target="coin" style="float:right;margin-top: 5px;"></div>' +
                  '<div class="Diamond-icon icon-20 icon-toggle" data-target="diamond" style="float:right;margin-top: 5px;"></div>' +
                  '<div class="error-sign" title="">!'+
                  '<div class="validation-mes"></div>'+
                  '</div></div>'+
                  '<div>'+lang.playerSellRangeMessage.replace(/\{0}/,'<span id="minCoin">' + fc.beautyPrice(resp['minCoinPrice']) + '</span>')
                    .replace(/\{1}/,'<span id="maxCoin">' + fc.beautyPrice(resp['maxCoinPrice']) + '</span>')
                    .replace(/\{2}/,lang.coin)+'</div>'+
                  '<div>'+lang.playerSellRangeMessage.replace(/\{0}/,'<span id="minCoin">' + fc.beautyPrice(resp['minDiamondPrice']) + '</span>')
                    .replace(/\{1}/,'<span id="maxCoin">' + fc.beautyPrice(resp['maxDiamondPrice']) + '</span>')
                    .replace(/\{2}/,lang.diamond)+'</div>'+
                  '<div>'+lang.forSellPrice+'</div>',
                afterOpen:function(){
                  fc.toggleItems($('.icon-toggle'), function () {
                    $('#priceType').val($(this).attr('data-target'));
                  });
                  $('#price')[0].addEventListener('input', function()
                  {
                    $(this)[0].value = fc.beautyPrice(parseInt($(this)[0].value.replace(/,/gi,'')) || '');
                  });
                },
                callback: function (d) {
                  var c = 'diamond';
                  if(!d){
                    return;
                  }
                  if (d['priceType'].match('coin')) {
                    c = 'coin';
                  }
                  $.ajax({
                    url: fc.address + 'Userplayers/sellPlayer',
                    method: "POST",
                    data: 'userplayerId=' + data.id + '&minmaxCalculaor=false' + '&amount=' + d['price'].replace(',','') + '&currency=' + c
                  }).success(function (resp) {
                    fc.showServerPrompt(false,resp);
                    resp=fc.parseLegacyResponse(resp);
                    if(resp.status=='success') {
                      ga('send', 'event', 'userplayer', 'sell', data.id, d['price']);
                      var key = 'coin_price';
                      var ukey = 'diamond_price';
                      if (c == 'diamond') {
                        key = 'diamond_price';
                        ukey = 'coin_price';
                      }
                      if(typeof sellPlayerListTable !=='undefined'){
                        setTimeout(function(){
                          data[key]=d['price'];
                          data[ukey]=0;
                          var temp = sellPlayerListTable.api().rows($('#player-for-sell tr:last-child')).data()[0];
                          sellPlayerListTable.api().row.add([temp[0]+1,fc.POSITIONS[data.position], data.name, data.coin_price, data.diamond_price,data]).draw(false);
                        },10);
                      }
                      if ($('#player-list_wrapper').length) {
                        var obj ={
                          id: data.id,
                          state: '2',
                        };
                        obj[key]=d['price'];
                        fc.updateTable(obj);
                      } else {
                        fc.response.data['Userplayer']['state'] = '2';
                        fc.response.data['Userplayer'][key] = d['price'];
                        fc.redrawPlayerInfo();
                      }
                    }
                  });
                }
              }, [{}, {color:'red'}]);
          }, complete: function () {
            btn.ladda('stop');
          }
        });
      });

      ridPlayer.ladda().click(function () {
        var btn = $(this);
        btn.ladda('start');
        fc.dialog(
          {
            type: 'error',
            title: lang.alert,
            message: lang.firePlayerAreYourShure,
            hasValidation: false,
            callback: function (d) {
              btn.ladda('stop');
              if(!d){
                return;
              }
              $.ajax({
                url: fc.address + 'Userplayers/riddancePlayer',
                method: 'POST',
                data: 'userplayerId=' + data.id,
                success: function (resp) {
                  fc.showServerPrompt(false, resp);
                  resp = fc.parseLegacyResponse(resp);
                  if (resp.status == 'success') {
                    fc.removePlayer(data.id);
                    ga('send', 'event', 'userplayer', 'riddance', data.id);
                    if ($('#player-list_wrapper').length) {
                      var obj ={
                        id: data.id,
                        state: '3',
                      };
                      fc.updateTable(obj);
                    } else {
                      fc.response.data['Userplayer']['state'] = '3';
                      fc.redrawPlayerInfo();
                    }
                  }
                }, complete: function () {
                  btn.ladda('stop');
                }
              });
            }
          }, [{}, {color:'red'}]);
      });
    }
  }
  var colorClass = 'color-' + fc.POSITIONS[data['position']];
  d = elem.find(".card-header").attr('class');
  elem.find(".card-header").removeClass(d.match(/color-../i)[0]).addClass(colorClass);

  elem.find('.top-large-header > span').html(data['name']);
  elem.find('.right-header .type').html(data['shirtnumber']);

  var kit = data['kit'];
  if(!kit && fc.response.data['Team']) {
    kit = fc.response.data['Team']['homekit'];
    if(!kit){
      kit = fc.response.data['Team']['info']['homekit'];
    }
  }
  loadImageIntoDiv({
    parent: elem.find('.right-header .player-face-container'),
    images:[
      {src:fc.getPlayerFace(data),div:elem.find('.right-header .player-face')},
      {src:fc.address+'img/template/fcicons/FaceMaker/Shirt/'+kit,div:elem.find('.right-header .player-kit')}
    ]
  });
  if(fc.showFaceDesignDialog && data['team_id']==fc.response['userInfo']['User']['team_id']) {
    function showPopUpFace() {
      $.ajax({
        url: fc.address + 'Userplayerlogos/getUserplayerFace',
        method: 'POST',
        data: 'userplayerId=' + data.id,
        success: function (d) {
          var info = fc.parseLegacyResponse(d);
          fc.showFaceDesignDialog(data['id'], fc.response.data['Team']['homekit'].split('.')[0], JSON.parse(atob(info.data)), null, {
            onFinish: function (img, kit) {
              data['hasphoto'] = Math.floor(Math.random() * 1000);
              elem.find('.right-header .player-face')
                  .css('background-image', 'url(' + img + ')');
              fc.response.data['Team']['homekit'] = kit;
              elem.find('.right-header .player-kit')
                  .css('background-image', 'url(' + fc.address + 'img/template/fcicons/FaceMaker/Shirt/' + kit + ')');
            }
          });
        }
      });
    }
    elem.find('.right-header .player-face-container').unbind('click').click(showPopUpFace);
  }
  elem.find('.header-info').attr('href',fc.address+'userplayers/index/'+data['id']);

  var cbtn = elem.find('.make-capitan');
  if(cbtn.length) {
    cbtn.remove();
  }

  if(type=="tactic" && data['location']=='in' && data['iscaptain']==false) {
    cbtn = $('<button class="btn make-capitan">C</button>');
    elem.find('.left-header .top-large-header').append(cbtn);
    cbtn.show();
    cbtn.click(function(){
      data['iscaptain']=true;
      fc.updateTable(data,true);
    });
  }
  var body = elem.find('.card-body');
  colorClass = 'for-color-' + fc.POSITIONS[data.position];
  body.find('.section-special-skills .skill:eq(0) .skill-body div').html(fc.POSITIONS[data.position]);
  d = body.find('.section-special-skills .skill:eq(0) .skill-body div').attr('class');
  body.find('.section-special-skills .skill:eq(0) .skill-body div').removeClass(d.match(/for-color-../i)[0]).addClass(colorClass);
  var foot = null;
  body.find('.section-special-skills .skill:eq(1) .skill-body').find('.right-leg-black').show();
  body.find('.section-special-skills .skill:eq(1) .skill-body').find('.left-leg-black').show();
  if (data.foot == 'r') {
    body.find('.section-special-skills .skill:eq(1) .skill-body').find('.right-leg-black').hide();
    foot = body.find('.section-special-skills .skill:eq(1) .skill-body').find('.left-leg-black');
  } else {
    body.find('.section-special-skills .skill:eq(1) .skill-body').find('.left-leg-black').hide();
    foot = body.find('.section-special-skills .skill:eq(1) .skill-body').find('.right-leg-black');
  }
  foot.css('height', Math.floor((100 - parseInt(data['wfusage'])) / 100.0 * 44));
  body.find('.section-special-skills .skill:eq(2) .skill-body div').html(fc.calculatePlayerPower(data));
  var playerState = '';
  body.find('.player-play-info .player-age').html(data['age']);
  body.find('.player-play-info .player-play-count').html(data['howmanytimeplayed']);
  if (parseFloat(data['injury']) > 0) {
    var text=lang.injuredTakesTime.replace(/\{0}/,fc.getHumanTimeDiff(data['endinjurytime'],fc.response.data['serverTime']));
    playerState += '<div class="state-top-left injured-icon" title="'+text+'" style="background-image: url(' + fc.address + 'img/template/fcicons/playerInfo/Salib.png);"></div>';
  } else {
    playerState += '<div class="state-top-left" title="'+lang.ready+'" style="background-image: url(' + fc.address + 'img/template/fcicons/playerInfo/tikready.png);"></div>';
  }
  if (data['iscaptain'] > '0') {
    playerState += '<div class="state-bottom-left" title="'+lang.captain+'" style="background-image: url(' + fc.address + 'img/template/fcicons/playerInfo/CaptainIcon.png);"></div>';
  }
  if (data['suspended'] == true) {
    playerState += '<div class="state-bottom-right" title="'+lang.suspended+'" style="background-image: url(' + fc.address + 'img/template/fcicons/playerInfo/suspended.png);"></div>';
  }
  if (data['state'] == '2') {
    playerState += '<div class="state-center" title="'+lang.playerForSell+'" style="background-image: url(' + fc.address + 'img/template/fcicons/playerInfo/forSale.png);"></div>';
  }
  if (data['Userplayercard'] && data['Userplayercard'].length > 0) {
    playerState += '<div class="state-top-right">';
    for (var c in data['Userplayercard']) {
      if(!data['Userplayercard'].hasOwnProperty(c)){
        continue;
      }
      if (data['Userplayercard'][c]['card'] == "yellowcard") {
        playerState += '<div class="yellow-card"></div>';
      } else {
        playerState += '<div class="red-card"></div>';
      }
    }
    playerState += '</div>';
  }

  var tmp = $(playerState);
  tmp.tooltip();
  if($(tmp[0]).hasClass('injured-icon')) {
    $(tmp[0]).click(fc.showInjuryPopUp.bind(null,data));
  }
  body.find('.section-special-skills .skill:eq(3) .skill-body').html('').append(tmp);
  if(!playerCirlcles || !playerCirlcles[0]) {
    playerCirlcles[0] = fc.createCircle('knob-input-1', {colors: ['#e6e6e6', '#f5821e'],radius:28});
    playerCirlcles[1] = fc.createCircle('knob-input-2', {colors: ['#e6e6e6', '#00aaaa'],radius:28});
    playerCirlcles[2] = fc.createCircle('knob-input-3', {colors: ['#e6e6e6', '#eb1e23'],radius:28});
    playerCirlcles[3] = fc.createCircle('knob-input-4', {colors: ['#e6e6e6', '#73be46'],radius:28});
  }
  playerCirlcles[0].update(data['cond']);
  playerCirlcles[1].update(data['confidence']);
  playerCirlcles[2].update(data['amenity']);
  playerCirlcles[3].update(parseInt(data['form']) / 5 * 100);

  var inputFormElm = $('.form-input');
  var d = inputFormElm.attr('class');
  if (d.match(/form-\d/i)) {
    inputFormElm.removeClass(d.match(/form-\d/i)[0]).addClass('form-' + data['form']);
  } else {
    inputFormElm.addClass('form-' + data['form']);
  }


  var items = fc.getPlayerGeneralTalents(data,true);
  items = items.concat(fc.getPlayerSpecialTalents(data));
  body.find('.section-general-skills').html("");
  for (var i in items) {
    if(!items.hasOwnProperty(i)){
      continue;
    }
    var item = items[i];
    var className = 'progress-normal';
    if(item.isSpecial){
      className+=' progress-darker';
    }

    var bar = $(
      '<div class="skill-progress ' + className + '">' +
      '<div class="progress-value">' +
      item.value +
      '</div>' +
      '<div class="progress-name">' +
      item.name +
      '</div>' +
      '<div class="prog-bar"></div>' +
      '</div>');
    body.find('.section-general-skills').append(bar);
    var min = 0;
    var max = 100;
    if (item.key == "talent") {
      min = 0;
      max = 10;
    }
    bar.find('.prog-bar').progressbar({
      value: parseInt(item.value),
      min: min,
      max: max
    });
  }

  // tutorial section of player info
  elem.attr({'data-intro': lang.playerTutStep1,
    'data-position': "left", 'data-step':"1", 'data-pres': "playerInfo"});
  elem.find('.section-special-skills .skill:eq(0)').attr({'data-intro': lang.playerTutStep2,
    'data-position': "left", 'data-step':"2", 'data-pres': "playerInfo"});
  elem.find('.section-special-skills .skill:eq(1)').attr({'data-intro': lang.playerTutStep3,
    'data-position': "left", 'data-step':"3", 'data-pres': "playerInfo"});
  elem.find('.section-special-skills .skill:eq(2)').attr({'data-intro': lang.playerTutStep4,
    'data-position': "left", 'data-step':"4", 'data-pres': "playerInfo"});
  elem.find('.section-special-skills .skill:eq(3)').attr({'data-intro': lang.playerTutStep5,
    'data-position': "left", 'data-step':"5", 'data-pres': "playerInfo"});

  elem.find('.general-skill-knob:eq(0)').attr({'data-intro': lang.playerTutStep6,
    'data-position': "left", 'data-step':"6", 'data-pres': "playerInfo"});
  elem.find('.general-skill-knob:eq(1)').attr({'data-intro': lang.playerTutStep7,
    'data-position': "left", 'data-step':"7", 'data-pres': "playerInfo"});
  elem.find('.general-skill-knob:eq(2)').attr({'data-intro': lang.playerTutStep8,
    'data-position': "left", 'data-step':"8", 'data-pres': "playerInfo"});
  elem.find('.general-skill-knob:eq(3)').attr({'data-intro': lang.playerTutStep9,
    'data-position': "left", 'data-step':"9", 'data-pres': "playerInfo"});

  elem.find('.player-play-info').attr({'data-intro': lang.playerTutStep10,
    'data-position': "left", 'data-step':"10", 'data-pres': "playerInfo"});

  elem.find('.player-face-container').attr({'data-intro':lang.playerTutStep11,
    'data-position': "left", 'data-step':"11", 'data-pres': "playerInfo"});

  elem.find('.section-general-skills').attr({'data-intro': lang.playerTutStep12,
    'data-position': "top", 'data-step':"12", 'data-pres': "playerInfo"});

  elem.find('.sell-player-btn').attr({'data-intro': lang.playerTutStep13,
    'data-position': "top", 'data-step':"13", 'data-pres': "playerInfo"});
  elem.find('.riddance-player-btn').attr({'data-intro': lang.playerTutStep14,
    'data-position': "top", 'data-step':"14", 'data-pres': "playerInfo"});
};
