// Encoding: UTF-8

var Tut={};
var _quest=null;
Tut.Intro = function(skipable){
  return introJs().setOptions({
    showStepNumbers: false,
    keyboardNavigation: true,
    showButtons: skipable||false,
    showBullets: false,
    showProgress: false,
    exitOnEsc:false,
    exitOnOverlayClick:false,
    tooltipClass: 'fc-intro',
    prevLabel: lang.prevLabel,
    nextLabel: lang.nextLabel,
    doneLabel: lang.ok
  });
};

Tut.dialog=function(obj,settings){
  const reward = '<div class="highlight" style="display:block;width: 100px;margin:4px;">' +
      '<div class="number">{amount}</div><div class="icon-20 {type}" style="float: left"></div>' +
      '</div>';
  const avatrValue={
    'welcome':1,
    'task':2,
    'reward':3,
    'other':4
  };
  var def = {
    closable:true,
    canReject:false,
    callback:null,
    hasValidation:false,
    sendViewToServer:false,
    afterOpen:null,
    state: 'task',
    afterClose:null,
    overlayCSS:{},
    className:''
  };
  settings = $.extend({}, def, settings);
  var eventE=null;
  var isValid=false;
  var diaE=null;
  var waitSomeTime=0;
  var butarr = [$.extend({}, vex.dialog.buttons.YES, {text: lang.ok})];
  if(settings.canReject){
    butarr.push($.extend({}, vex.dialog.buttons.NO, {text: lang.cancel}));
  }
  var inner = obj['quest']['description'];
  if(settings.state=='reward'){
    inner=obj.quest['description_passed'];
    for(var i=0;i<obj.reward.length;i++){
      inner+= reward.replace(/\{type}/gi,obj.reward[i].reward=='diamond'?'Diamond-icon':'coin-icon')
          .replace(/\{amount}/gi,obj.reward[i].rewardamount);
    }
    if(obj.reward.length>0){
      $("html, body").animate({scrollTop:0}, '150');
      waitSomeTime=150;
    }
  }
  if(settings.text){
    inner = settings.text;
  }
  var dia={
    className: 'vex-theme-default vex-tut'+settings.className,
    message: '<div class="tut-pop-container clearfix"><div class="tut-agent" ' +
      'style="background-image: url('+fc.address+'img/template/avatar/'+obj.giver['photo']+avatrValue[settings.state]+'.png);"></div>' +
      '<div class="tut-task"><div class="tut-info">'+inner+'</div><div class="tut-form">'+(obj['input']||'')+'</div>' +
      '</div></div>',
    buttons: butarr,
    overlayCSS:settings.overlayCSS,
    overlayClosesOnClick: settings.closable,
    showCloseButton:true,
    afterOpen: function() {
      const hei = parseInt($('.tut-pop-container').css('height'));
      $('.tut-task').css('height',hei-24);
      if(settings.hasValidation) {
        fc.initParsleyForm($('.vex-dialog-form')).subscribe('parsley:form:success', function () {
          isValid = true;
          dia.onSubmit.call(diaE);
        });
      }
      if(settings.sendViewToServer){
        $.ajax({
          url: fc.address+'quests/viewQuest',
          method: 'post',
          data: 'questid='+obj['task']['quest_id']
        })
      }
      if(settings.afterOpen){
        settings.afterOpen.call(null);
      }
    }
  };
  if(settings.callback){
    dia['callback']= settings.callback;
  }
  if(settings.hasValidation){
    dia['onSubmit']= function(event){
      if(!event){
        event=eventE;
      }else {
        eventE = event;
      }
      var $form, $vexContent;
      $form = $(this);
      diaE=$(this);
      $vexContent = $form.parent();
      event.preventDefault();
      event.stopPropagation();
      $vexContent.data().vex.value = fc.formToObject($form);
      if(isValid) {
        return vex.close($vexContent.data().vex.id);
      }else{
        return false;
      }
    }
  }
  if(settings.afterClose){
    dia['afterClose']=settings.afterClose;
  }
  setTimeout(function(){
  vex.dialog.open(dia);
  },waitSomeTime);
};
function showWelcome(cb,quest){
  if(!quest){
    quest=cb;
    cb=null;
  }
  Tut.dialog({
    giver: quest['Quest']['Questgiver'],
    quest: quest['Quest'],
    tasks: quest['Questtask'],
  }, {
    overlayCSS:{opacity:'0.4'},
    closable: false,
    state: 'welcome',
    sendViewToServer:false,
    afterOpen:function(){
      $.ajax({
        url: fc.address+'quests/acceptQuest',
        method: 'post',
        data: 'questid='+quest['Quest']['id']
      });
    }, callback:cb || function(){}
  });
}
function giveReward(text,quest){
  if(!quest){
    quest = text;
    text = null;
  }
  Tut.dialog({
    giver: quest['Quest']['Questgiver'],
    quest: quest['Quest'],
    tasks: quest['Questtask'],
    reward: quest['Quest']['Questreward']
  }, {
    text:text||null,
    state: 'reward',
    closable: false,
    callback: function(data) {
      if(data) {
        $.ajax({
          url: fc.address + 'quests/getReward',
          method: "POST",
          data: 'questid='+quest['Quest']['id'],
          success: function (d) {
            fc.showServerPrompt(true, d);
          }
        })
      }
    }
  });
}
Tut.showFirst = function(quest){
  var _showWelcome = showWelcome.bind(this,function() {
    if (fc.response.userInfo.User.teamname) {
      $.ajax({
        url: fc.address + 'Users/settingChangeTeamname',
        method: 'post',
        data: 'tutorial=1'
      });
    }else{
      setTimeout(
        showTeamName.bind(null,quest)
      ,1000);
    }
  });
  function showTeamName(quest){
      var input = {
          text:quest['Questtask'][0]['description'],
          closable: false,
          sendViewToServer:false,
          hasValidation:true,
          afterOpen:function(){
        $.ajax({
          url: fc.address+'quests/acceptQuest',
          method: 'post',
          data: 'questid='+quest['Quest']['id']
        });
      }, callback:function(data) {
        if(!data){
          return;
        }
          Tut.teamname=data['teamname'];
        $.ajax({
          url: fc.address + 'users/settingChangeTeamname',
          method: "POST",
          data: 'teamName=' + data['teamname'],
          success: function(d){
            fc.showServerPrompt(true,d);
            //window.location.href=fc.address+'/users/setting'
          }
        })
      }
    };
    Tut.dialog({
      giver: quest['Quest']['Questgiver'],
      quest: quest['Quest'],
      tasks: quest['Questtask'],
      input: '<div class="form-group form-validation-relative clearfix" style="line-height: 35px">'+
      '<label for="teamname" style="float: right">'+lang.newName+':</label>'+
      '<input id="teamname" type="text" class="form-control" name="teamname" style="float:right; width:60%"'+
      'data-parsley-required data-parsley-required-message="'+lang.newNameReq+'"'+
      'data-parsley-pattern ="^.{3,25}$" data-parsley-pattern-message="'+lang.newNameLen+'">'+
      '<div class="error-sign" title="">!'+
      '<div class="validation-mes"></div></div>'
    },input );
  }
  var _giveReward = giveReward.bind(this,quest['Quest']['description_passed'].replace(/\{0}/gi,Tut.teamname));

  switch(parseInt(quest['Quest']['state'])){
    case 0:
      _showWelcome(quest);
      break;
    case 1:
      if(fc.response.userInfo.User.teamname){
        _showWelcome(quest);
      }else {
        showTeamName(quest);
      }
      break;
    case 2:
      if(fc.response.userInfo.User.teamname){
        _showWelcome(quest);
      }else {
        showTeamName(quest);
      }
      break;
    case 3:
      _giveReward(quest);
      break;
  }
};

Tut.showSecound = function(quest){
  var _showWelcome = showWelcome.bind(this,function() {
      location.href = fc.address + 'matches/report';
  });

  switch(parseInt(quest['Quest']['state'])){
    case 0:
    case 1:
    case 2:
      _showWelcome(quest);
      break;
    case 3:
      giveReward(quest);
      break;
  }
};

Tut.showThird = function(quest){
  if(location.href.indexOf("matches/report")==-1) {
    location.href = fc.address + 'matches/report';
    return;
  }
  var _showWelcome=showWelcome.bind(this,function(){
    showWhatToDo.call(null,quest);
  });
  function showWhatToDo(quest){
    for(var i =0;i<quest['Questtask'].length;i++){
      if(parseInt(quest['Questtask'][i]['id'])==4 && !quest['Usertask'][i]['seen']){
        $('#live-report').attr('data-intro', quest['Questtask'][i]['description']).attr('data-position', 'right')
            .attr('data-step', '1').attr('data-pres', 'tutorial');
        Tut.Intro(true).oncomplete(function(i){
          quest['Usertask'][i]['seen']=true;
          showWhatToDo(quest);
        }.bind(null,i)).start("tutorial");
        break;
      }else if(parseInt(quest['Questtask'][i]['id'])==5 && quest['Usertask'][i]['state']!=3){
        Tut.dialog({
          giver: quest['Quest']['Questgiver'],
          quest: quest['Quest'],
          tasks: quest['Questtask']
        }, {
          text:quest['Questtask'][i]['description'],
          closable: false,
          sendViewToServer:false,
          callback:function(){
            Reporter.reportGame(null,true);
          }
        });
      }
    }
  }

  switch(parseInt(quest['Quest']['state'])){
    case 0:
      _showWelcome(quest);
      break;
    case 1:
    case 2:
        setTimeout(showWhatToDo.bind(null,quest),1000);
      break;
    case 3:
      introJs().exit();
      giveReward(quest);
      break;
  }
};

Tut.showFourth = function(quest){
  var _showWelcome = showWelcome.bind(this,function(){
    if(location.href.indexOf("tactic")==-1) {
      $('.tab-item:eq(2)').attr('data-intro', quest['Questtask'][0]['description']).attr('data-position', 'left')
          .attr('data-step', '1').attr('data-pres', 'switch-4');
      Tut.Intro().start("switch-4");
    }else{
      location.href = fc.address + 'tactic';
    }
  });

  switch(parseInt(quest['Quest']['state'])){
    case 0:
    case 1:
    case 2:
      _showWelcome(quest);
      break;
    case 3:
      giveReward(quest);
      break;
  }
};

Tut.showFifth = function(quest){
  if(location.href.indexOf("tactic")==-1) {
    location.href = fc.address + 'tactic';
    return;
  }
  var _showWelcome=showWelcome.bind(this,function(){
    showWhatToDo.call(null,quest);
  });
  function showWhatToDo(quest){
    for(var i =0;i<quest['Questtask'].length;i++){
      if(parseInt(quest['Questtask'][i]['id'])==7 && !quest['Usertask'][i]['seen']){
        var desc = quest['Questtask'][i]['description'].replace(/\{0}/gi,tacticManager.getPlayerByPosition(fc.response.data['Userplayer'],6,5).shirtnumber || "یه مهاجم");
        $('#player-list-container').attr('data-intro', desc).attr('data-position', 'left')
            .attr('data-step', '1').attr('data-pres', 'switch-1');
        Tut.Intro(true).oncomplete(function(i){
          quest['Usertask'][i]['seen']=true;
          setTimeout(showWhatToDo.bind(null,quest),300);
        }.bind(null,i)).start("switch-1");
        break;
      }else if(parseInt(quest['Questtask'][i]['id'])==8 && quest['Usertask'][i]['state']!=3){
        desc = quest['Questtask'][i]['description'].replace(/\{0}/gi,tacticManager.getTutrialSub(fc.response.data['Userplayer']).shirtnumber || "یه مهاجم")
            .replace(/\{1}/gi,tacticManager.getPlayerByPosition(fc.response.data['Userplayer'],6,5).shirtnumber || "یه مهاجم");
        $('#pitch').attr('data-intro', desc).attr('data-position', 'right')
            .attr('data-step', '1').attr('data-pres', 'switch-2');
        Tut.Intro(false).start("switch-2");
        break;
      }
    }
  }

  switch(parseInt(quest['Quest']['state'])){
    case 0:
      _showWelcome(quest);
      break;
    case 1:
    case 2:
      setTimeout(showWhatToDo.bind(null,quest),1000);
      break;
    case 3:
      introJs().exit();
      giveReward(quest);
      break;
  }
};

Tut.showSixth = function(quest){
  var _showWelcome = showWelcome.bind(this,function(){
    if(location.href.indexOf("train")==-1) {
      $('.tab-item:eq(1)').attr('data-intro', quest['Questtask'][0]['description']).attr('data-position', 'left')
          .attr('data-step', '1').attr('data-pres', 'tutorial');
      Tut.Intro().start("tutorial");
    }else{
      location.href = fc.address + 'train';
    }
  });

  switch(parseInt(quest['Quest']['state'])){
    case 0:
    case 1:
    case 2:
      _showWelcome(quest);
      break;
    case 3:
      giveReward(quest);
      break;
  }
};

Tut.showSeventh = function(quest){
  if(quest) {
    _quest = quest;
  }
  if(location.href.indexOf("train")==-1) {
    location.href = fc.address + 'train';
    return;
  }
  var _showWelcome=showWelcome.bind(this,function(){
    showWhatToDo.call(null,quest);
  });
  function showWhatToDo(quest){
    for(var i =0;i<quest['Questtask'].length;i++){
      console.log(quest['Usertask'][i]['state'] + ' '+quest['Questtask'][i]['id']);
      if(parseInt(quest['Questtask'][i]['id'])==10 && !quest['Usertask'][i]['seen']){
        var inPlayers = fc.response.data.userPlayer;
        var selectedP =null;
        for (var j=0;j<inPlayers.length;j++) {
          if (inPlayers[j]['position'] == 'DEF' && inPlayers[j]['location'] == 'in') {
            selectedP= inPlayers[j];
            break;
          }
        }
        var desc = quest['Questtask'][i]['description'].replace(/\{0}/gi,selectedP.shirtnumber);
        $('.player-list').attr('data-intro', desc).attr('data-position', 'left')
            .attr('data-step', '1').attr('data-pres', 'switch-1');
        Tut.Intro().start("switch-1");

        break;
      }else if(parseInt(quest['Questtask'][i]['id'])==11 && !quest['Usertask'][i]['seen'] && quest['Usertask'][i]['state']!=3 ){
        $('#player-train').attr('data-intro', quest['Questtask'][i]['description']).attr('data-position', 'left')
            .attr('data-step', '1').attr('data-pres', 'switch-2');
        Tut.Intro().start("switch-2");
        break;
      }else if(parseInt(quest['Questtask'][i]['id'])==12 && quest['Usertask'][i]['state']!=3){
        $('#ground-train').attr('data-intro', quest['Questtask'][i]['description']).attr('data-position', 'right')
            .attr('data-step', '1').attr('data-pres', 'switch-3');
        Tut.Intro().start("switch-3");
        break;
      }
    }
  }

  switch(parseInt(quest['Quest']['state'])){
    case 0:
      _showWelcome(quest);
      break;
    case 1:
    case 2:
      introJs().exit();
      setTimeout(showWhatToDo.bind(null,quest),1000);
      break;
    case 3:
      introJs().exit();
      giveReward(quest);
      break;
  }
};

Tut.showEighth = function(quest){
  var _showWelcome = showWelcome.bind(this,function(){
    if(location.href.indexOf("managment")==-1) {
      $('.tab-item:eq(0)').one('click',function(){
        introJs().exit();
        $('.managment-sub').attr('data-intro',quest['Questtask'][0]['description']).attr('data-position', 'bottom')
            .attr('data-step', '1').attr('data-pres', 'switch');
        Tut.Intro().start("switch");
      });
      $('.tab-item:eq(0)').attr('data-intro', 'روی دکمه مدیریت کلیک کنید.').attr('data-position', 'left')
          .attr('data-step', '1').attr('data-pres', 'tutorial');
      Tut.Intro().start("tutorial");
    }else{
      location.href = fc.address + 'managment';
    }
  });

  switch(parseInt(quest['Quest']['state'])){
    case 0:
    case 1:
    case 2:
      _showWelcome(quest);
      break;
    case 3:
      giveReward(quest);
      break;
  }
};

Tut.showNinth = function(quest){
  if(location.href.indexOf("managment")==-1) {
    location.href = fc.address + 'managment';
    return;
  }
  var _showWelcome = showWelcome.bind(this,function(){
    showWhatToDo(quest);
  });
  function showWhatToDo(quest) {
    Tut.dialog({
      giver: quest['Quest']['Questgiver'],
      quest: quest['Quest'],
      tasks: quest['Questtask'],
      reward: quest['Quest']['Questreward']
    }, {
      text: quest['Questtask'][0]['description'],
      state: 'task',
      closable: false,
      callback: function (data) {
        setTimeout(function(){
          $.ajax({
            url: fc.address + 'users/finishTutorial',
            method: "POST"
          });
        },3000);
      }
    });
  }

  switch(parseInt(quest['Quest']['state'])){
    case 0:
    case 1:
      _showWelcome(quest);
      break;
    case 2:
      showWhatToDo(quest);
      break;
    case 3:
      giveReward(quest);
      break;
  }
};
var UsualIntro =null;
Tut.showForceHelp = function(quest){
  var questTask = quest['Questtask'][0];
  if(questTask['feature'].indexOf("url")!=-1 && location.href.indexOf(questTask['feature_value'])==-1) {
    return;
  }
  var _showWelcome = showWelcome.bind(this,function(){
    showWhatToDo(questTask);
  });
  function showWhatToDo(questTask) {
    $('#'+questTask['action_id']).attr('data-intro', questTask['description']).attr('data-position', 'right')
        .attr('data-step', '1').attr('data-pres', 'switch-'+questTask['id']);
    UsualIntro =Tut.Intro(false).start('switch-'+questTask['id']);
    UsualIntro.onexit2=function(){
      console.log("salam");
      $.ajax({
        url: fc.address + questTask['controller']+'/'+questTask['action'],
        method: "POST"
      });
    };
  }

  switch(parseInt(quest['Quest']['state'])){
    case 0:
    case 1:
      _showWelcome(quest);
      break;
    case 2:
      setTimeout(function(){
        showWhatToDo(questTask);
      },1000);
      break;
    case 3:
      $.ajax({
        url: fc.address + 'quests/getReward',
        method: "POST",
        data: 'questid='+quest['Quest']['id'],
        success: function (d) {
          fc.showServerPrompt(true, d);
        }
      });
      break;
  }
};

Tut.hasQuest = function(step){
  const stepId={
    toturial: 2,
    toturial: 5,
    training: 7
  };

  for(var i in this.tasks){
    if(!this.tasks.hasOwnProperty(i)){
      continue;
    }
    for(var j=0;j< this.tasks[i].length;j++){
      if(!step || this.tasks[i][j]['Quest']['id']==stepId[step]){
        return true;
      }
    }
  }
  return false;
};

Tut.showTutorial = function(tasks){
  this.tasks = tasks;
  Tut.teamname= fc.response.userInfo.User['teamname'];

  var tuts =[];
  for(var i in tasks){
    if(!tasks.hasOwnProperty(i)){
      continue;
    }
    for(var j=0;j< tasks[i].length;j++){
      if(tasks[i][j]['Quest']['Questgiver']['id']==1){
        tuts.push(tasks[i][j]);
      }
    }
  }
  for ( i=0;i<tuts.length;i++){
    var temp=0;
    switch(tuts[i]['Quest']['id']){
      case "1":
        Tut.showFirst(tuts[i]);
        break;
      case "2":
        Tut.showSecound(tuts[i]);
        break;
      case "3":
        Tut.showThird(tuts[i]);
        break;
      case "4":
        Tut.showFourth(tuts[i]);
        break;
      case "5":
        Tut.showFifth(tuts[i]);
        break;
      case "6":
        Tut.showSixth(tuts[i]);
        break;
      case "7":
        Tut.showSeventh(tuts[i]);
        break;
      case "8":
        Tut.showEighth(tuts[i]);
        break;
      case "9":
        Tut.showNinth(tuts[i]);
        break;
      case "10":
        Tut.showForceHelp(tuts[i]);
        temp=1;
        break;
      case "11":
        Tut.showForceHelp(tuts[i]);
        temp=1;
        break;
      default:
        temp=1;
    }
    if(temp==0){
      break;
    }
  }
};

$(function(){
  if(parseInt(fc.response['userInfo']['User']['tutorial_step']) == 0){
    Tut.showTutorial(fc.response['tasks']);
  }
});
