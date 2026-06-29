// Encoding: UTF-8

var fc = fc || {};
var playerTrainCharts = {};
var userTrainingData = {playerId: 0, ability: "", duration: 0};
var teamTraining = {ability: "", duration: 0};
var MAX = 0;
var playerSkillCircle = [];
var trainCircles = [];
var abilityID={
  pacc: 0,
  dexterity:1,
  stamina:2,
  balance:3,
  wfusage:4
};
var fillPlayerTrain = function (data, chart) {
  var elemDiv =$('#player-train');
  var optionsDiv = elemDiv.find('.train-options');
  var errorDiv =elemDiv.find('.train-error');
  if(data['istrained']==true){
    optionsDiv.hide();
    errorDiv.html(lang.playerAllreadyTrained).show();
  }else{
    optionsDiv.show();
    errorDiv.hide();
  }
  var colorClass = 'color-' + fc.POSITIONS[data.position];
  var d = elemDiv.find(".card-header").attr('class');
  elemDiv.find(".card-header").removeClass(d.match(/color-../i)[0]).addClass(colorClass);
  elemDiv.find('.header-info').attr('href',fc.address+'userplayers/index/'+data['id']);

  loadImageIntoDiv({
    parent: elemDiv.find('.right-header .player-face-container'),
    images:[
      {src:fc.getPlayerFace(data),div:elemDiv.find('.right-header .player-face')},
      {src:fc.address+'img/template/fcicons/FaceMaker/Shirt/'+fc.response.data['Team'].homekit,div:elemDiv.find('.right-header .player-kit')}
    ]
  });

  elemDiv.find('.right-header .player-face-container').unbind('click').click(function () {
    $.ajax({
      url: fc.address + 'Userplayerlogos/getUserplayerFace',
      method: 'POST',
      data: 'userplayerId=' + data.id,
      success: function (d) {
        var info = fc.parseLegacyResponse(d);
        fc.showFaceDesignDialog(data['id'], fc.response.data['Team'].homekit.split('.')[0], JSON.parse(atob(info.data)), null, {
          onFinish: function (img, kit) {
            data['hasphoto']=Math.floor(Math.random()*1000);
            elemDiv.find('.right-header .player-face')
                .css('background-image', 'url(' + img + ')');
            fc.response.data['Team'].homekit = kit;
            elemDiv.find('.right-header .player-kit')
                .css('background-image', 'url(' + fc.address + 'img/template/fcicons/FaceMaker/Shirt/' + kit + ')');
          }
        });
      }
    });
  });

  elemDiv.find(".top-large-header span").html(data.name);
  elemDiv.find(".right-header span.type").html(data['shirtnumber']);
  var res = fc.getPlayerSpecialTalents(data);
  var NUMBERS = {0: "first", 1: "secound", 2: "third", 3: "forth"};
  $('.player-skill').removeClass('selected');
  playerTrainCharts = {};
  for (var i=0;i<chart.length;i++) {
    if (!playerTrainCharts[chart[i].ability]) {
      playerTrainCharts[chart[i].ability] = {name: chart[i].ability, data: [], color: fc.colorDB[chart[i].ability],
        dataLabels: {
          enabled: true,
          backgroundColor: fc.colorDB[chart[i].ability],
          borderColor: "#fff",
          borderRadius:12,
          borderWidth:2,
          crop:false,
          overflow : "none",
          allowOverlap:true,
          color:"#fff",
          y: 15
        }
      };
    }
    playerTrainCharts[chart[i].ability].data.push([(parseInt(chart[i]['time']) * 1000),parseInt(chart[i]['newvalue'])]);
  }
  for (i=0;i<res.length;i++) {
    playerSkillCircle[i].update(res[i].value);
    abilityID[res[i].key]=i;
    $("#player-train ." + NUMBERS[i] + " .text").html(res[i].name).data("type", res[i].key);
  }

  userTrainingData.duration = $('#player-increase').val();
  $(".player-skill:eq(0)").trigger('click');
};

var updateChart = function (chartElem, key , errorElem, chartDB) {
  chartDB = chartDB || playerTrainCharts;
  var type = key;
  var series = chartElem.highcharts().series[0];
  errorElem.hide();
  if(!series){
    if(chartDB[type]) {
      chartElem.highcharts().addSeries(chartDB[type]);
    }else{
      errorElem.show();
    }
  }else{
    if(chartDB[type]) {
      chartElem.highcharts().series[0].remove();
      chartElem.highcharts().addSeries(chartDB[type]);
    }else{
      series.remove();
      errorElem.show();
    }
  }
};
var tick = function (amount,check) {
  var bought = buyInputNew.getValue();
  var time = freeInputNew.getValue();

  if (bought-amount > 0) {
    if(!check) {
      buyInputNew.update(bought - amount);
    }
    return true;
  }else{
    var diff = bought-amount;
    if(time+diff>=0) {
      if(!check) {
        buyInputNew.update(0);
        freeInputNew.update(time + diff);
      }
      return true;
    }
  }
  return false;
};

var showBuyTime = function(mes){
  var t='';
  if(mes){
    t= mes +'<br>';
  }
  t+= lang.trainDiamondPrice;
  const tempel = '<div class="form-group form-validation-relative clearfix" style="line-height: 35px">'+
  '<label for="date" style="float: right">'+lang.time+'</label>'+
  '<select name="date" id="date" class="form-control" style="float:right; width:30%">' +
      '<option value="8">8</option>' +
      '<option value="16">16</option>' +
      '<option value="24">24</option>' +
  '</select>' +
  '<span style="float: right"> '+lang.isEqual+' </span>' +
      '<div style="float:right; width: 70px" class="highlight">' +
          '<div id="dia-amount"></div>' +
          '<div class="icon-20 Diamond-icon" style="float: left;margin-top:5px;"></div>' +
      '</div>'+
  '<div class="error-sign" title="">!' +
  '<div class="validation-mes"></div></div></div>';

  fc.dialog({
    title: lang.buyTime, message: t,
    form: tempel,
    afterOpen: function(){
      $('#date').change(function(){
        $('#dia-amount').html(Math.ceil($(this).val() / 8));
      }).trigger('change');
    },
    callback: function (data) {
      if(!data){
        return;
      }
      $.ajax({
        url: fc.address + 'users/buyExtraTrainingTime',
        method: 'POST',
        data: 'extraTime=' + data.date
      }).success(function (serverResp) {
        serverResp = fc.parseLegacyResponse(serverResp);
        if(serverResp.status!="success"){
          fc.inform({message:serverResp.message});
          return;
        }
        var value = parseFloat(buyInputNew.getValue()) + parseFloat(data.date);
        MAX = MAX + parseFloat(data.date);

        buyInputNew = fc.createCircle( 'time-buy-circle',{
          maxValue:            MAX,
          width:               7,
          text:                function(value){return parseInt(value) + '"';},
          colors:              ['#e6e6e6', '#73be46'],
        });

        buyInputNew.update(value);
      });
    }
  },[{}, {color:'red'}]);
};
var gettingPlayerData = false;
var playerTrain = function (update) {
  if(gettingPlayerData){
    return;
  }
  var playerDiv =$('#player-train');
  var btn = playerDiv.find('.btn');
  if(userTrainingData.ability!="" && userTrainingData.duration!=0 && userTrainingData.playerId!=0) {
    var date = parseFloat(userTrainingData.duration);
    if (update || tick(date, true)) {
      btn.ladda('start');
      gettingPlayerData=true;
      $.ajax({
        url: fc.address + 'Userplayers/playerTraining',
        method: 'POST',
        data: 'ability=' + userTrainingData.ability + '&playerId=' + userTrainingData.playerId + '&duration=' + userTrainingData.duration + '&getPointsOnly=' + update
      }).success(function (data) {
        data = fc.parseLegacyResponse(data);
        if (data.status == "success") {
          playerDiv.find('.train-options').show();
          playerDiv.find('.train-error').hide();
          playerDiv.find('.card-narrow-footer .highlight .number').html(data.data.ResultIncrease);
          if (!update) {
            if(Tut.hasQuest('training')){
              _quest['Usertask'][1]['seen']=true;
              Tut.showSeventh(_quest);
            }
            var val = playerSkillCircle[abilityID[userTrainingData.ability]].getValue();
            var ability = userTrainingData.ability;
            playerSkillCircle[abilityID[userTrainingData.ability]].update(data.data.ResultIncrease+val);
            var toUpdate = {id:userTrainingData.playerId};
            toUpdate[userTrainingData.ability]=data.data.ResultIncrease+val;
            fc.updateTable(toUpdate);
            if(!playerTrainCharts[ability]){
              playerTrainCharts[ability] = {
                name: ability, data: [], color: fc.colorDB[ability],
                dataLabels: {
                  enabled: true,
                  backgroundColor: fc.colorDB[ability],
                  borderColor: "#fff",
                  borderRadius: 12,
                  borderWidth: 2,
                  crop: false,
                  overflow: "none",
                  allowOverlap: true,
                  color: "#fff",
                  y: 15
                }
              };
            }
            playerTrainCharts[ability].data.push([new Date(),data.data.ResultIncrease+val]);

            updateChart($('#playerChart'), userTrainingData.ability, playerDiv.find('.no-train'));
            playerDiv.find('.train-options').hide();
            playerDiv.find('.train-error').html(lang.playerIsTraining).show();
            tick(parseFloat(date), false);
            ga('send', 'event', 'train',userTrainingData.ability,'userplayer',data.data.ResultIncrease);
          }
        }
        else  {
          playerDiv.find('.train-options').hide();
          playerDiv.find('.train-error').html(data.message || lang.error || 'error').show();
        }
      }).fail(function(){
        gettingPlayerData=false;
        btn.ladda('stop');
        playerDiv.find('.train-error').html(lang.error || 'error').show();
      }).complete(function(){
        gettingPlayerData=false;
        btn.ladda('stop');
      });
    }else{
      showBuyTime(lang.notEnoughTime)
    }
  }
};
var gettingTeamTraining=false;
var teamTrain = function(update){
  if(gettingTeamTraining){
    return;
  }
  var trainDiv=$('#ground-train');
  var btn =trainDiv.find('.btn');
  if(teamTraining.ability!="" && teamTraining.duration!=0) {
    var date = parseFloat(teamTraining.duration);
    if (update || tick(date, true)) {
      btn.ladda('start');
      gettingTeamTraining = true;
      $.ajax({
        url: fc.address + 'Userplayers/teamTraining',
        method: 'POST',
        data: 'ability=' + teamTraining.ability + '&duration=' + teamTraining.duration + '&getPointsOnly=' + update
      }).success(function (data) {
        data = fc.parseLegacyResponse(data);
        var optionsd = trainDiv.find('.train-options');
        var errord =trainDiv.find('.train-error');
        if (data.status == "fail") {
          optionsd.hide();
          errord.html(data.message).show();
        }else{
          errord.hide();
          optionsd.show();
          trainDiv.find('.card-narrow-footer .highlight .number').html(data.data.ResultIncrease);
          if (!update) {
            var val = trainCircles[abilityID[teamTraining.ability]].getValue();
            var newValue = parseFloat(data.data.ResultIncrease)+parseFloat(val);
            trainCircles[abilityID[teamTraining.ability]].update(Math.round(newValue*10)/10);
            optionsd.hide();
            errord.html(lang.teamIsTraining).show();
            tick(parseFloat(date), false);
            ga('send', 'event', 'train',teamTraining.ability,'teamtrain',data.data.ResultIncrease);
          }
        }
      }).fail(function(){
        gettingTeamTraining=false;
        btn.ladda('stop');
        trainDiv.find('.train-error').html(lang.error || 'error').show();
      }).complete(function(){
        gettingTeamTraining=false;
        btn.ladda('stop');
      });
    }else{
      showBuyTime(lang.notEnoughTime)
    }
  }
};
var buyInputNew;
var initTrainer = function(){
  var time = 0;
  var data = fc.response.data['Trainer'];
  var trainer =$('#trainer');
  if (!data) {
    trainer.find('.top-header span').html('-');
    return;
  }
  trainer.find('.card-header').addClass('level-color-'+data.level);
  trainer.find('.top-header span').html(data['name']);
  trainer.find('.right-header span').html(data['level']);
  loadImageIntoDiv(
    [
      {src:fc.getStaffByLevel('Trainer',data['level']),div:trainer.find('.right-header .staff-card-avatar')}
    ]);
  trainer.find('.bot-header span span').html(data['train_time']);
  time += parseFloat(data['train_time']);

  data = fc.response.data['trainingGround'];
  if(data) {
    trainer.find('.card-footer').addClass('level-color-'+data['level']);
    trainer.find('.left-footer span').html(data['level']);
    trainer.find('.left-footer .image-container').css('background-image', 'url('+fc.getBuildingByLevel('Trainingground',data['level'])+')');
    trainer.find('.bot-footer span span').html(data['train_time']);
    time += parseFloat(data['train_time']);
  }

  freeInputNew = fc.createCircle('time-free-circle',{
    radius:              55,
    maxValue:            time,
    width:               5,
    text:                function(value){return parseInt(value) + '"';},
    colors:              ['#e6e6e6', '#73be46'],
  });

  var boughtTime = fc.response.data['boughtTrainTime'];
  MAX = parseFloat(boughtTime);

  buyInputNew = fc.createCircle('time-buy-circle', {
    maxValue:            MAX,
    width:               7,
    text:                function(value){return parseInt(value) + '"';},
    colors:              ['#e6e6e6', '#73be46'],
  });

  $('.buy-time-img').click(showBuyTime.bind(null,null));

  var trained = parseFloat(fc.response.data['Team']['team_trained_time'])+parseFloat(fc.response.data['Team']['player_trained_time']);
  if(boughtTime>=trained){
    freeInputNew.update(time);
    buyInputNew.update(boughtTime-trained);
  }else{
    freeInputNew.update(time-trained);
    buyInputNew.update(0);
  }

};
var initUserPlayerTrain=function(){
  var playerDiv=$('#player-train');
  playerDiv.find('.btn').ladda();
  var playerChart = fc.initChart($('#playerChart')[0]);
  var trainer = fc.response.data['Trainer'];
  if (!trainer || !trainer['time_per_person']) {
    playerDiv.find('.train-error').html(lang.noTrainer || 'no trainer').show();
    return;
  }
  var items = trainer['time_per_person'].split(',');
  var selectInput=playerDiv.find('select');
  for (var i=0;i<items.length;i++) {
    var display = items[i];
    var value = parseFloat(items[i]) / 2;
    selectInput.append('<option value="' + value + '">' + display + '</option>');
  }

  selectInput.selectmenu({
    width: 50
  }).on('selectmenuselect',function () {
    userTrainingData.duration = $(this).val();
    playerTrain(true);
  });
  userTrainingData.duration = selectInput.val();
  playerTrain(true);

  $('#player-train-form').submit(function (e) {
    e.preventDefault();
    playerTrain(false);
  });

  playerSkillCircle[0]=fc.createCircle('playerskill-circle-1',{colors: ['#e6e6e6', '#335c1a'],radius: 27});
  playerSkillCircle[1]=fc.createCircle('playerskill-circle-2',{colors: ['#e6e6e6', '#77191c'],radius: 27});
  playerSkillCircle[2]=fc.createCircle('playerskill-circle-3',{colors: ['#e6e6e6', '#095555'],radius: 27});
  playerSkillCircle[3]=fc.createCircle('playerskill-circle-4',{colors: ['#e6e6e6', '#9e4f0b'],radius: 27});

  $('.player-skill').on('click', function () {
    if($(this).hasClass('selected')){
      return;
    }
    userTrainingData.ability = $(this).find('.text').data('type');
    playerTrain(true);
    $(this).addClass('selected').siblings().removeClass('selected');
    playerDiv.find('.card-narrow-footer .highlight .text ').html($(this).find('.text').html());
    setTimeout(function(){
      updateChart($('#playerChart'), userTrainingData.ability, playerDiv.find('.no-train'));
    },300);
  });
};
var initTeamTrain=function(){
  var trainDiv =$('#ground-train');
  trainDiv.find('.btn').ladda();
  var groundChart = fc.initChart($('#groundChart')[0]);
  var keys=['pacc','dexterity','stamina','balance','wfusage'];
  for(i=0;i<5;i++) {
    trainCircles[i] = fc.createCircle('teamskill-circle-'+(i+1),{colors: ['#e6e6e6', '#335c1a'],radius: 27});
    $('.team-skill:eq('+(i)+') .text').data("type", keys[i]);
  }
  var data = fc.response.data['teamSkill'];
  trainDiv.find('.top-large-header span').html(fc.response['userInfo']['User']['teamname']);
  loadImageIntoDiv(
      [
        {src:fc.getTeamLogo(),div:trainDiv.find('.right-header .logo-150')}
      ]);


  trainCircles[0].update(data['pacc']);
  trainCircles[1].update(data['dexterity']);
  trainCircles[2].update(data['stamina']);
  trainCircles[3].update(data['balance']);
  trainCircles[4].update(data['wfusage']);

  var clickedTrain = false;
  trainDiv.find('.team-skill').click(function(){
    if($(this).hasClass('selected')){
      return;
    }
    if(clickedTrain){
      return;
    }
    clickedTrain=true;
    var ability = $(this).find('.text').data('type');
    teamTraining.ability=ability;
    teamTrain(true);
    $(this).addClass('selected').siblings().removeClass('selected');
    trainDiv.find('.card-narrow-footer .text').html($(this).find('.text').html());
    $.ajax({
      url: fc.address+'teams/teamAbilityChart',
      method: 'POST',
      data: 'ability='+ability
    }).success(function(data){
      var chart = fc.parseLegacyResponse(data)['data'];
      var teamTrainChart={};
      for (var i=0;i<chart.length;i++) {
        if (!teamTrainChart[chart[i].ability]) {
          teamTrainChart[chart[i].ability] = {name: chart[i].ability, data: [], color:'#335c1a',
            dataLabels: {
              enabled: true,
              backgroundColor: '#335c1a',
              borderColor: "#fff",
              borderRadius:12,
              borderWidth:2,
              crop:false,
              overflow : "none",
              allowOverlap:true,
              color:"#fff",
              y: 15
            }
          };
        }
        teamTrainChart[chart[i].ability].data.push([parseInt(chart[i]['time'])*1000,parseInt(chart[i]['newvalue'])]);
      }
      setTimeout(function() {
        clickedTrain=false;
        console.log(teamTrainChart);
        updateChart($('#groundChart'), ability, trainDiv.find('.no-train'), teamTrainChart);
      },300);
    });
  });

  $('.team-skill:eq(0)').trigger('click');
  var teamTrainer = fc.response.data['Trainer'];
  if (!teamTrainer || !teamTrainer['time_team']) {
    trainDiv.find('.train-error').html(lang.noTrainer || 'no trainer').show();
    return;
  }
  var items = teamTrainer['time_team'].split(',');
  var selectInput=trainDiv.find('select');
  for (var i=0;i<items.length;i++) {
    selectInput.append('<option value="' + items[i] + '">' + items[i] + '</option>');
  }

  selectInput.selectmenu({
    width: 50
  }).on('selectmenuselect',function () {
    teamTraining.duration = $(this).val();
    teamTrain(true);
  });
  teamTraining.duration = selectInput.val();
  teamTrain(true);

  $('#team-train-form').submit(function (e) {
    e.preventDefault();
    teamTrain(false);
  });

};



$(function () { // initializes knobs
// first do initialization.
  fc.setSelectedTab(1);  // select top menu

  fc.showLiveMatches($('.title'),fc.response['userInfo']['todayMatch']);

  fc.drawUserPlayerList(fc.response.data['userPlayer'], function (e, d) {  //user
    var ab ="";
    userTrainingData = {playerId: 0,
      ability: ab,
      duration: 0};
    userTrainingData.playerId = d.id;

    playerTrain(true);
    $.ajax({
      url: fc.address + "Userplayers/userPlayerInfo",
      method: "POST",
      data: "userplayerId=" + d.id
    }).success(function (data) {
      data = fc.parseLegacyResponse(data);
      fillPlayerTrain(data.data['Userplayer'], data.data['Userplayertrainchart']);
    });
  });

  initTrainer();
  initUserPlayerTrain();
  initTeamTrain();

});

