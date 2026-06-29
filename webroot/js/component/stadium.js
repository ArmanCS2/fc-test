fc.Stadium=function(elem,teamInfo){
  this.ballPos=0;
  this.chairsNum={
    'first-chairs':27,
    'sec-chairs':26,
    'third-chairs':25,
    'fourth-chairs':24,
    'fifth-chairs':23
  };
  this.observers ={home:{},away:{}};
  this.observerkeys={home:[],away:[]};
  this.scores={home:0,away:0};
  this.observerState = {home:0,away:0,old:{home:0,away:0}};
  this.dangerousSituation = {home:0,away:0};
  this.teamname = {home:teamInfo['home']['teamName'],away:teamInfo['away']['teamName']};
  this.init(elem,teamInfo);
};
fc.Stadium.prototype.moveBall = function(time,newPosition,exact){
  if(exact){
    this.ballPos = newPosition-450;
    this.gElem.ball.css('left', this.ballPos + 419);
    this.gElem.ball.css('transform', ' rotate(' + this.ballPos / 100 * 360 + 'deg)')
  }else {
    this.ballPos += newPosition;
    this.gElem.ball.css('left', this.ballPos/450*349 + 419);
    this.gElem.ball.css('transform', ' rotate(' + this.ballPos / 100 * 360 + 'deg)')
  }
  if(this.ballPos<-250){
    this.observerState['away']=0.8;
  }else if(this.ballPos>-200){
    this.observerState['away']=0;
  }else{
    this.observerState['away']*=0.5;
  }
  if(this.ballPos>250){
    this.observerState['home']=0.8;
  }else if(this.ballPos<200){
    this.observerState['home']=0;
  }else{
    this.observerState['home']*=0.5;
  }
  this.exitedObservers();
};
fc.Stadium.prototype.addFan = function(fanInfo,color,type){
  var observer ='<div class="observer-wrapper"><div class="body" style="background-color: {obs-color}"></div><div class="head"></div></div>';
  if(type=="home"){
    var fanType = Math.floor(fanInfo/20)+1;
    for(var i in this.chairsNum) {
      if(i=="first-chairs"){
        continue;
      }
      var loopEnd = Math.floor(this.chairsNum[i]*0.8);
      for (var j = 0; j < loopEnd; j++) {
        var isFill = Math.random()*5;
        if(isFill<fanType){
          this.observers.home[i+'-'+j]=$(observer.replace(/\{obs-color}/gi,color));
          $('#seat-'+i+'-'+j).html(this.observers.home[i+'-'+j]);
          this.observerkeys.home.push(i+'-'+j);
        }
      }
    }
  }else if(type=="away"){
    fanType = Math.floor(fanInfo/20)+1;
    for(i in this.chairsNum) {
      if(i=="first-chairs"){
        continue;
      }
      var loopStart = Math.floor(this.chairsNum[i]*0.8);
      for (j = loopStart; j < this.chairsNum[i]; j++) {
        isFill = Math.random()*5;
        if(isFill<fanType){
          this.observers.away[i+'-'+j]=$(observer.replace(/\{obs-color}/gi,color));
          $('#seat-'+i+'-'+j).html(this.observers.away[i+'-'+j]);
          this.observerkeys.away.push(i+'-'+j);
        }
      }
    }
  }
};
fc.Stadium.prototype.getScore = function(){
  return [this.scores['home'], this.scores['away']];
};
fc.Stadium.prototype.exitedObservers=function(){
  var team ='';
  if(this.observerState['home']!=0 || this.observerState.old['home']!=0) {
    team ='home';
  }else if(this.observerState['away']!=0 || this.observerState.old['away']!=0){
    team ='away';
  }else{
    return;
  }
  var type =0;
  if(this.observerState.old[team]==this.observerState[team]){
    return;
  }else if(this.observerState.old[team]>this.observerState[team]){
    type=-(this.observerState[team]/this.observerState.old[team]);
  }else if(this.observerState.old[team]<this.observerState[team]){
    type=(this.observerState[team]/this.observerState.old[team]);
  }
  if(type>0){
    this.dangerousSituation[team]+=1;
  }
  this.observerState.old[team]=this.observerState[team];

  for(var i in this.chairsNum) {
    if(i=="first-chairs" || !this.chairsNum.hasOwnProperty(i)){
      continue;
    }
    var loopStart = 0;
    var loopEnd = Math.floor(this.chairsNum[i]*0.8);
    var increament=1;
    if(team=='away'){
      loopEnd = this.chairsNum[i];
      loopStart = Math.floor(this.chairsNum[i]*0.8);
      increament = 1;
    }
    for (var j = loopStart; j < loopEnd; j+=increament) {
      if(this.observers[team][i+'-'+j]) {
        if(type>0 && Math.random()<this.observerState[team]){
          this.observers[team][i+'-'+j].addClass('observer-exited').css('animation-delay',Math.random()/2+'s');;
        }else if(type<0 && Math.random()<Math.abs(type)){
          this.observers[team][i+'-'+j].removeClass('observer-exited');
        }else if( type==0){
          this.observers[team][i+'-'+j].removeClass('observer-exited');
        }
      }
    }
  }
};
fc.Stadium.prototype.showMecziacanMoj=function(){
  if(this.scores['home']-this.scores['away']>=2){
    this.animateObservers('home');
  }else if(this.scores['away']-this.scores['home']>=2){
    this.animateObservers('away');
  }
};
fc.Stadium.prototype.finalAnimations=function(){
  var loseAnimation = function (team){
    for(var i in this.chairsNum) {
      if(i=="first-chairs" || !this.chairsNum.hasOwnProperty(i)){
        continue;
      }
      var loopStart = 0;
      var loopEnd = Math.floor(this.chairsNum[i]*0.8);
      var increament=1;
      if(team=='away'){
        loopEnd = this.chairsNum[i];
        loopStart = Math.floor(this.chairsNum[i]*0.8);
        increament = 1;
      }
      for (var j = loopStart; j < loopEnd; j+=increament) {
        if(this.observers[team][i+'-'+j]) {
          this.observers[team][i+'-'+j].addClass('observer-loose').css('animation-delay',Math.random()+'s');
        }
      }
    }
  }.bind(this);
  var winAnimation = function(team){
    for(var i in this.chairsNum) {
      if(i=="first-chairs" || !this.chairsNum.hasOwnProperty(i)){
        continue;
      }
      var loopStart = 0;
      var loopEnd = Math.floor(this.chairsNum[i]*0.8);
      var increament=1;
      if(team=='away'){
        loopEnd = this.chairsNum[i];
        loopStart = Math.floor(this.chairsNum[i]*0.8);
        increament = 1;
      }
      for (var j = loopStart; j < loopEnd; j+=increament) {
        if(this.observers[team][i+'-'+j]) {
          this.observers[team][i+'-'+j].addClass('observer-win').css('animation-delay',Math.random()+'s');
        }
      }
    }
  }.bind(this);
  if(this.scores['home']>this.scores['away']){
    loseAnimation('away');
    winAnimation('home');
  }else if(this.scores['home']<this.scores['away']){
    loseAnimation('home');
    winAnimation('away');
  }
};
fc.Stadium.prototype.animateObservers=function(team){
  for(var i in this.chairsNum) {
    if(i=="first-chairs" || !this.chairsNum.hasOwnProperty(i)){
      continue;
    }
    var loopStart = 0;
    var loopEnd = Math.floor(this.chairsNum[i]*0.8);
    var increament=1;
    if(team=='away'){
      loopEnd = this.chairsNum[i];
      loopStart = Math.floor(this.chairsNum[i]*0.8);
      increament = 1;
    }
    for (var j = loopStart; j < loopEnd; j+=increament) {
      if(this.observers[team][i+'-'+j]) {
        this.observers[team][i+'-'+j].addClass('observer-goal').css('animation-delay',j *.1+'s');
        this.observers[team][i+'-'+j].one("animationend", function () {
          $(this).removeClass('observer-goal');
        })
      }
    }
  }
};
fc.Stadium.prototype.teamGoalScore=function(scorer,cb,isSilent){
  if(!isSilent) {
    this.showGoalAnimation(scorer, cb);
  }
  if(scorer=='home'){
    this.scores['home']+=1;
    this.gElem.score.home.html(this.scores['home']);
  }else{
    this.scores['away']+=1;
    this.gElem.score.away.html(this.scores['away']);
  }
};
fc.Stadium.prototype.showFireworks=function(team,index){
  setTimeout(function(){
    var j=0;
    var elem = $(this.gElem.shadi[index]).show();
    if(team=='home'){
      elem.css({left:80+index*20,right:'auto'});
    }else{
      elem.css({right:80+index*20,left:'auto'});
    }
    var handle2 = setInterval(function(){
      elem.css('background-position',(-200*(j%8)+'px ')+(-200*Math.floor(j/8)+'px'));
      j++;
      if(j==24){
        elem.hide();
        clearInterval(handle2);
      }
    }.bind(this),70);
  }.bind(this),1000*index);
};
fc.Stadium.prototype.showGoalAnimation=function(team,cb){
  var i=0;
  this.gElem.time.css('visibility','hidden');
  this.gElem.scoreboard.css('visibility','visible');
  handle = setInterval(function(){
    this.gElem.scoreboard.css('background-position',-127*(i));
    i++;
    if(i==14){
      clearInterval(handle)
    }
  }.bind(this),120);
  for(var j=0;j<3;j++) {
    this.showFireworks(team,j);
  }

  this.gElem.ball.addClass('ball-goal');
  this.gElem.ground.addClass('ground-goal');
  this.animateObservers(team);
  this.gElem.ball.one("animationend",function(){
    clearInterval(handle);
    this.gElem.ball.removeClass('ball-goal');
    this.gElem.ground.removeClass('ground-goal');
    if(cb){
      setTimeout(function(){
        this.gElem.scoreboard.css('visibility','hidden');
        this.gElem.time.css('visibility','visible');
        cb.call();
      }.bind(this),500);
    }
  }.bind(this));
};
fc.Stadium.prototype.init = function(elem,teamInfo){
  var Template = {
    stadium:'<div class="tool tool-sound"></div>' +
    '<div id="shadi-sprite" class="shadi-sprite"></div>' +
    '<div id="shadi-sprite" class="shadi-sprite"></div>' +
    '<div id="shadi-sprite" class="shadi-sprite"></div>' +
    '<div class="stadium"><div class="board-wrapper">{board}</div>' +
    '<div class="seat-wrapper">{seats}</div><div class="field-wrapper">{field}</div></div>',

    board:'<div class="board"><div class="result-wrapper" style="height: 20px;line-height: 20px;"><div class="game-type text-center {game-type}">{game-type}</div></div>' +
    '<div class="home-team-wrapper" style="background-image: {home-logo}">' +
    '<div class="teamname">{home-team}</div><div class="score" style="right: 0" id="home-score">{home-score}</div>' +
    '<div class="logo" style="left: 8px; background-image: {home-logo}"></div></div>' +
    '<div class="result-wrapper"><div class="result-back-right"></div>' +
    '<div class="result-back-left"></div><div class="result-container" id="game-timer">{time}</div><div class="result-container-extra" id="game-timer-extra"></div>' +
    '<div class="scoreboard" id="game-scoreboard">\</div></div>' +
    '<div class="away-team-wrapper" style="background-image: {away-logo}">' +
    '<div class="teamname">{away-team}</div><div class="score" style="left: 0" id="away-score">{away-score}</div>' +
    '<div class="logo" style="right: 8px; background-image: {away-logo}"></div></div></div>',
    chair:'<div id="seat-{i}-{j}" class="seat"></div>',
    rows:'<div class="seats"></div><div class="row first-row">{first-chairs}</div>' +
    '<div class="row sec-row">{sec-chairs}</div>' +
    '<div class="row third-row">{third-chairs}</div>' +
    '<div class="row fourth-row">{fourth-chairs}</div>' +
    '<div class="row fifth-row">{fifth-chairs}</div>',
    field:'<div class="field"><div class="filed-image" id="ground"></div>{ball}</div>',
    ball:'<div id="game-ball" class="ball"><div class="inner-ball"></div></div>'
  };

  var board = Template.board.replace(/\{home-logo}/gi,'url('+teamInfo['home']['logo']+')')
      .replace(/\{home-team}/gi,teamInfo['home']['teamName'])
      .replace(/\{home-score}/gi,0)
      .replace(/\{time}/gi,'00:00')
      .replace(/\{away-logo}/gi,'url('+teamInfo['away']['logo']+')')
      .replace(/\{away-team}/gi,teamInfo['away']['teamName'])
      .replace(/\{game-type}/gi,teamInfo['match']=="1"?'Live':'Recorded')
      .replace(/\{away-score}/gi,0);

  var content;
  var reg;
  var rows = Template.rows;
  for(var i in this.chairsNum){
    content = '';
    for(var j=0;j<this.chairsNum[i];j++){
      content+=Template.chair.replace(/\{i}/gi,i).replace(/\{j}/gi,j);
    }
    reg = new RegExp('{'+i+'}', 'gi');
    rows = rows.replace(reg,content);
  }

  var field = Template.field.replace(/\{ball}/gi,Template.ball);
  elem.html(Template.stadium.replace(/\{seats}/gi,rows).replace(/\{field}/gi,field).replace(/\{board}/gi,board));
  this.gElem = {ball:$('#game-ball'),ground:$('#ground'),
        score : {home:$('#home-score'),away:$('#away-score')},
        time : $('#game-timer'),
        extraTime : $('#game-timer-extra'),
        scoreboard : $('#game-scoreboard'),
        shadi: $('.shadi-sprite')
  };

  var d = fc.readCookie("fc_settings");
  var tmp = $('.tool-sound').click(function(){
    var elem = $(this);
    if(elem.hasClass('mute')){
      elem.removeClass('mute');
      Howler.unmute();
      d.mute=false;
    }else{
      elem.addClass('mute');
      Howler.mute();
      d.mute=true;
    }
    fc.createCookie("fc_settings",d,10);
  });
  if(d.mute){
    tmp.trigger('click');
  }

  this.addFan(70,"red","home");
  this.addFan(60,"blue","away");
};
fc.Stadium.prototype.resetGame=function(){
  this.ballPos=0;
  this.scores = {home:0,away:0};
  this.observerState = {home:0,away:0,old:{home:0,away:0}};
  this.dangerousSituation = {home:0,away:0};
  this.gElem.score.home.html(0);
  this.gElem.score.away.html(0);
  var clearClass = function (team){
    for(var i in this.chairsNum) {
      if(i=="first-chairs" || !this.chairsNum.hasOwnProperty(i)){
        continue;
      }
      var loopStart = 0;
      var loopEnd = Math.floor(this.chairsNum[i]*0.8);
      var increament=1;
      if(team=='away'){
        loopEnd = this.chairsNum[i];
        loopStart = Math.floor(this.chairsNum[i]*0.8);
        increament = 1;
      }
      for (var j = loopStart; j < loopEnd; j+=increament) {
        if(this.observers[team][i+'-'+j]) {
          this.observers[team][i+'-'+j].removeClass('observer-loose');
          this.observers[team][i+'-'+j].removeClass('observer-win');
        }
      }
    }
  }.bind(this);
  clearClass('home');
  clearClass('away');
};