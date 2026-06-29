fc.Reporter=function(elem,stad,cb,passedTime){
  this.callback = cb;
  this.stad=stad;
  this.startTime=passedTime*1000;
  this.worker = new Worker(fc.address+"js/component/backgroundInterval.js");
  this.callbacks={};
  this.subbed={};
  this.worker.onmessage=function(e){
    if(this[e.data]){
      this[e.data]();
    }else if(this.callbacks[e.data]){
      this.callbacks[e.data]();
      delete this.callbacks[e.data];
    }
  }.bind(this);
  this.matchStats={
    goal:{'name':lang.statsScore,'homeScore':0,'awayScore':0},
    foul:{'name':lang.statsFoul,'homeScore':0,'awayScore':0},
    offside:{'name':lang.statsoffside,'homeScore':0,'awayScore':0},
    corner:{'name':lang.statsCorner,'homeScore':0,'awayScore':0},
    yellowcard:{'name':lang.statsYellowCard,'homeScore':0,'awayScore':0},
    redcard:{'name':lang.statsRedCard,'homeScore':0,'awayScore':0},
    goalkick:{'name':lang.statsGoalKick,'homeScore':0,'awayScore':0},
    sub:{'name':lang.statsSubs,'homeScore':0,'awayScore':0},
    out:{'name':lang.statsOut,'homeScore':0,'awayScore':0},
  };
  this.elem = elem;
  this.init(elem);
  this.stops={};
};
fc.Reporter.prototype.setData=function(data){
  this.data = data;
};
fc.Reporter.prototype.init=function(elem){
  var Template = {
    gameReport:'<div class="game-report"><div id="live-report" class="live">'+lang.gameReoprt+'</div>' +
    '<div class="nano"><div class="nano-content" style="direction: ltr"><div id="line-wrapper" class="line-wrapper"><div class="line"></div></div></div></div></div>'
  };

  elem.html(Template.gameReport);
  this.container=$('#line-wrapper');
  this.containerHeight=0;
  this.liveReport = $('#live-report');
  this.container.parent().parent().nanoScroller({
    alwaysVisible: true,
    preventPageScrolling: true
  });
};
fc.Reporter.prototype.reportEvent=function(event){
  var text='';
  for(var i in event){
    if(event.hasOwnProperty(i)){
      var key=i;
      break;
    }
  }
  switch(key){
    case 'finish':
      text=lang.gameFinish;
      break;
  }
  this.liveReport.html(text);
};
fc.Reporter.prototype.addEvent=function(event,min,isSilent){
  var eventTemplate= '<div class="event-wrapper {event-owner-team}" style="bottom:{bot}px;direction: rtl">' +
      '<div class="event-circle">{time}</div>' +
      '<div class="event-content">{text}<div class="event-logo" style="background-image: {event-image}"></div></div>' +
      '</div>';

  var back='';
  var text='';
  var owner ='';
  var eventType ='';
  var sound=[];
  for(var i in event){
    if(event.hasOwnProperty(i)){
      var key=i;
      break;
    }
  }
  switch(parseInt(key)){
    case 9:
      fc.substituePlayers([{'in':event[key][1],'out':event[key][2]}]);
      eventType='sub';
      owner = event[key][0];
      text =lang.substitueMessage.replace(/\{0}/,event[key][1]).replace(/\{1}/,event[key][2]);
      back = fc.address+'img/template/fcicons/gameInfo/Exchange_Icon.png';
      this.pauseFor(1,isSilent);
      break;
    case 17:
        eventType='redcard';
        owner = event[key][0];
        text =lang.redCardMessage ;
        if(this.isTut && owner=='home'){
          text = text.replace(/\{0}/gi,this.foulP);
        }else{
          text = text.replace(/\{0}/gi, event[key][2]);
        }
        back = fc.address+'img/template/fcicons/gameInfo/redCard.png';
        this.pauseFor(1,isSilent);
      break;
    case 16:
        eventType='yellowcard';
        owner = event[key][0];
        text =lang.yellowCardMessage ;
        if(this.isTut && owner=='home'){
          text = text.replace(/\{0}/gi,this.foulP);
        }else{
          text = text.replace(/\{0}/gi, event[key][2]);
        }
        back = fc.address+'img/template/fcicons/gameInfo/yellowCard.png';
        this.pauseFor(1,isSilent);
      break;
    case 6:
      eventType='out';
      owner = event[key][0];
      text = lang.outMessage.replace(/\{0}/, this.stad.teamname[owner]);
      back = fc.address+'img/template/fcicons/gameInfo/Out.png';
      sound.push({
        address: 'whisle1.mp3'
      });
      this.pauseFor(1,isSilent);
      break;
    case 12:
      eventType='foul';
      owner = event[key][0];
      var foulPos='';
      switch (event[key][1]){
        case 1:
          foulPos=lang.inOurPenaltyArea;
          break;
        case 2:
          foulPos=lang.inOurGround;
          break;
        case 3:
          foulPos=lang.inTheirGround;
          break;
        case 4:
          foulPos=lang.freeKickPosition;
          break;
      }
      text = lang.foulMessage.replace(/\{0}/gi,foulPos).replace(/\{1}/gi,this.stad.teamname[owner]);
      back = fc.address+'img/template/fcicons/gameInfo/Foul.png';
      sound.push({
        address: 'whisle1.mp3'
      });
      this.pauseFor(1,isSilent);
      break;
    case 11:
      eventType='offside';
      owner = event[key][0];
      text = lang.offsideMessage.replace(/\{0}/gi,this.stad.teamname[owner]);
      back = fc.address+'img/template/fcicons/gameInfo/Offside.png';
      sound.push({
        address: 'whisle1.mp3'
      });
      this.pauseFor(1,isSilent);
      break;
    case 20:
      eventType='corner';
      owner = event[key][0];
      text = lang.cornerMessage.replace(/\{0}/gi,event[key][1]).replace(/\{1}/gi,this.stad.teamname[owner]);
      back = fc.address+'img/template/fcicons/gameInfo/Corner.png';
      sound.push({
        address: 'whisle1.mp3'
      });
      this.pauseFor(1,isSilent);
      break;
    case 21:
      eventType='goalkick';
      owner = event[key][0];
      text = lang.goalKickMessage.replace(/\{0}/gi,this.stad.teamname[owner]);
      back = fc.address+'img/template/fcicons/gameInfo/GoalKick.png';
      sound.push({
        address: 'whisle1.mp3'
      });
      this.pauseFor(1,isSilent);
      break;
    case 22:
      eventType='penalty';
      owner = event[key][0];
      text = lang.penaltyMessage.replace(/\{0}/gi,this.stad.teamname[owner]);
      back = fc.address+'img/template/fcicons/gameInfo/Penalty.png';
      sound.push({
        address: 'whisle2.mp3'
      });
      this.pauseFor(1,isSilent);
      break;
    case 5:
        eventType='goal';
        owner = event[key][0]==0?'home':'away';
        this.pause(isSilent);
        this.stad.teamGoalScore(owner,function(){
          this.pause();
        }.bind(this),isSilent);
        sound.push({
          address: 'mekziki.mp3'
        },{
          address: 'firework1.mp3'
        });
        text = lang.goalMessage;
        if(this.isTut && owner=='home'){
          text = text.replace(/\{0}/gi,this.goalP);
        }else{
          text = text.replace(/\{0}/gi, event[key][3]);
        }
        if(isSilent){
          this.startTime-=3000;
        }
        back = fc.address+'img/template/fcicons/gameInfo/goal.png';
      break;
  }
  if(back) {
    var abcd = eventTemplate.replace(/\{event-owner-team}/, 'event-' + owner)
        .replace(/\{bot}/, this.containerHeight + 5)
        .replace(/\{time}/, min)
        .replace(/\{text}/, text)
        .replace(/\{event-image}/, 'url(' + back + ')');
    this.containerHeight+=40;
    if(!this.matchStats[eventType]){
      this.matchStats[eventType]={'name':eventType,'homeScore':0,'awayScore':0};
    }
    this.matchStats[eventType][owner+'Score']+=1;
  }

  if(!isSilent) {
    for(var j=0;j<sound.length;j++) {
      new Howl({
        urls: [fc.address + 'sfx/' + sound[j].address],
        buffer: true
      }).play();
    }
    this.container.css('height', this.containerHeight);
    this.container.find('.line').css('height', this.containerHeight);
    this.setTimeout(function () {
      this.container.append(abcd);
    }.bind(this), 300)
  }else{
    this.container.append(abcd);
  }
};
fc.Reporter.prototype.addSpecialEvent=function(event,isSilent){
  var eventTemplate= '<div class="event-wrapper {event-owner-team}" style="bottom:{bot}px;direction: rtl">' +
      '<div class="event-oval">{title}</div>' +
      '</div>';


  var abcd = eventTemplate
      .replace(/\{bot}/,this.containerHeight+10)
      .replace(/\{title}/,event);

  this.containerHeight+=50;
  if(!isSilent) {
    new Howl({
      urls: [fc.address + 'sfx/whisle2.mp3'],
      buffer: true
    }).play();

    this.container.css('height', this.containerHeight);
    this.container.find('.line').css('height', this.containerHeight);
    this.setTimeout(function () {
      this.container.append(abcd);
    }.bind(this), 300)
  }else{
    this.container.append(abcd);
  }
};
fc.Reporter.prototype.showStatics=function(){
  this.pause();
  this.elem.hide();
  this.matchStats['danger']={'name':lang.dangerSituation,
    'homeScore':this.stad.dangerousSituation['home'],
    'awayScore':this.stad.dangerousSituation['away']};
  var elem =$('#game-result-statics');
  elem.parent().show();
  fc.gameStatics.call(elem,this.matchStats);
  if(this.gameTime!='finish') {
    this.setTimeout(function () {
      elem.parent().hide();
      this.elem.show();
      this.pause();
    }.bind(this), 5000);
  }
};
fc.Reporter.prototype.gameLoop=function(isSilent){
  if(this.gameTime=='finish'){
    return;
  }
  if(this.pausedTime>0){
    this.pausedTime--;
    return;
  }
  if(this.i==0){
    this.addSpecialEvent(lang.start,isSilent);
  }
  var round = this.rounds[this.i];
  if(!round){
    this.gameTime='finish';
    if(!isSilent) {
      new Howl({
        urls: [fc.address + 'sfx/whisle2.mp3'],
        buffer: true
      }).play();
    }
    this.reportEvent({'finish':1});
    this.stad.finalAnimations();
    this.showStatics();
    if(this.callback.onFinish){
      this.callback.onFinish.call(null);
    }
    clearInterval(this.handle);
    return;
  }
  if(round.t && round.t[0]>-1) {
    var timeCounter = round.t[0];
    this.time = timeCounter;
    this.min = Math.floor(timeCounter / 60);
    this.stad.gElem.time.html(('0' + this.min).slice(-2) + ':' + ('0' + (timeCounter % 60)).slice(-2));
    if(this.time==4800){
      this.stad.showMecziacanMoj();
    }
    if (round.t[1] != 0) {
      var extraCounter = round.t[1];
      var extraMin = Math.floor(extraCounter / 60);
      this.stad.gElem.extraTime.html(('0' + extraMin).slice(-2) + ':' + ('0' + (extraCounter % 60)).slice(-2));
      if (this.gameTime == 'firstHalf') {
        this.gameTime = 'firstHalfAdded';
      } else if (this.gameTime == 'secHalf') {
        this.gameTime = 'secHalfAdded';
      } else if (this.gameTime == 'firstExtra') {
        this.gameTime = 'firstExtraAdded';
      } else if (this.gameTime == 'secExtra') {
        this.gameTime = 'secExtraAdded';
      }
    } else {
      this.stad.gElem.extraTime.html('');
      if (this.gameTime == 'firstHalfAdded') {
        this.gameTime = 'secHalf';
        this.addSpecialEvent(lang.halfTime,isSilent);
        //this.showStatics();
      } else if (this.gameTime == 'secHalfAdded') {
        this.addSpecialEvent(lang.fullTime,isSilent);
        var res = this.stad.getScore();
        if (res[0] == res[1]) {
          this.gameTime = 'firstExtra';
          this.addSpecialEvent(lang.firstAddedTime,isSilent);
        }
      } else if (this.gameTime == 'firstExtraAdded') {
        this.gameTime = 'secExtra';
      } else if (this.gameTime == 'secExtraAdded') {
        this.gameTime = 'penalty'
      }
    }
    // do subs
    this.doSubstitue(isSilent);
    this.doMatchStops(isSilent);
    }
  for (var j in round.e) {
    if(!round.e.hasOwnProperty(j)){
      continue;
    }
    if(round.e[j][10]) {
      console.log("extra");
    }
    if(round.e[j][3]) {
      var moveVal = round.e[j][3][1];
      // moveball in the opposite direction 2nd half
      //if(this.gameTime.indexOf('first')==-1){  /
      //  moveVal*=-1;
      //}
      this.stad.moveBall(10, moveVal);

    }
    if(round.e[j][5] || round.e[j][6] || round.e[j][11] || round.e[j][13] || round.e[j][14] ||
        round.e[j][17] || round.e[j][16] || round.e[j][12] || round.e[j][21] || round.e[j][20]) {
      this.addEvent(round.e[j], this.min, isSilent);
    }
  }
  if(round.pos){
    this.stad.moveBall(10, round.pos['b'][1],true);
  }
  if(this.i%10==0 && !isSilent){
    this.container.parent().parent().nanoScroller({
      alwaysVisible: true,
      preventPageScrolling: true
    });

    this.container.parent().parent().nanoScroller({
      scroll: 'top'
    });
  }
  this.containerHeight+=1;
  if(!isSilent) {
    this.container.css('height', this.containerHeight);
    this.container.find('.line').css('height', this.containerHeight);
  }
  this.i++;
};
fc.Reporter.prototype.setSubstitue=function(data){
  this.subs={};
  for(var i=0;i<data.length;i++){
    if(!this.subs[data[i].time]){
      this.subs[parseInt(data[i].time)]=[];
    }
    this.subs[parseInt(data[i].time)].push(data[i]);
  }
};
fc.Reporter.prototype.setMatchStops=function(data){
  var lastTime=0;
  for(var i=0;i<data.length;i++){
    if(parseInt(data[i].time)-lastTime>6) {
      this.stops[parseInt(data[i].time)-5] = data[i];
      lastTime = parseInt(data[i].time);
    }
  }

};
fc.Reporter.prototype.doMatchStops=function(isSilent){
  var time = this.time/10;
  var min = this.min;
  if(this.stops && !this.stops[time] || isSilent){
    return;
  }
  $.ajax({
    url: fc.address + 'Matchsubistutes/matchSubstitute',
    method: 'POST',
    data: 'matchId=' + fc.response.data['Match']['id'],
    success: function (d) {
      d = JSON.parse(d);
      if(d.status=='success') {
        if(d.data.length>this.subs.length){
          this.reGetReportData();
          this.setSubstitue(d.data);
        }
      }
    }.bind(this)
  });
};
fc.Reporter.prototype.reGetReportData=function(){
  $.ajax({
    url: fc.address + 'matches/liveReport',
    method: 'POST',
    data: 'matchId=' + fc.response.data['Match']['id'],
    success: function (data) {
      data = JSON.parse(data);
      this.setData(data.data);
    }
  });
};
fc.Reporter.prototype.doSubstitue=function(isSilent){
  var time = this.time/10;
  var min = this.min;
  if(!this.subs[time]){
    return;
  }
  for(var i=0;i<this.subs[time].length;i++) {
    var item = this.subs[time][i];
    this.addEvent({9: [item['side'],item['userplayer_id_bench'],item['userplayer_id_in']]}, min, isSilent);
    this.subbed[item['userplayer_id_in']] = item['userplayer_id_bench'];
    var Side = item['side'].charAt(0).toUpperCase() + item['side'].slice(1);
    for(var j=0;j<fc.response.data[Side].Userplayer.length;j++){
      if(fc.response.data[Side].Userplayer[j].id==item['userplayer_id_in']){
        fc.response.data[Side].Userplayer[j]['location']='bench';
        var index = j;
      }
    }
    for(j=0;j<fc.response.data[Side].Userplayer.length;j++) {
      if (fc.response.data[Side].Userplayer[j].id == item['userplayer_id_bench']) {
        fc.response.data[Side].Userplayer[j]['location'] = 'in';
        fc.response.data[Side].Userplayer[j]['placex'] = fc.response.data[Side].Userplayer[index]['placex'];
        fc.response.data[Side].Userplayer[j]['placey'] = fc.response.data[Side].Userplayer[index]['placey'];
      }
    }
  }
};

fc.Reporter.prototype.reportGame=function(playSpeed,isTut){
  //setTimeout(function(){
  //  this.stad.teamGoalScore('home');
  //}.bind(this),1000);
  //return;
  this.playSpeed=playSpeed || 166;
  this.rounds=this.data.events;
  this.i=0;
  this.gameTime='firstHalf';
  this.min=0;
  this.time=0;
  this.pausedTime=0;
  if(isTut){
    function getPlayerByPosition (inPlayers, x, y) {
      for (var i=0;i<inPlayers.length;i++) {
        if (inPlayers[i]['placex'] == x && inPlayers[i]['placey'] == y) {
          return inPlayers[i];
        }
      }

      return false;
    }
    this.isTut=true;
    this.goalP = getPlayerByPosition(fc.response.data.Home.Userplayer,"8","2")['name'];
    this.foulP = getPlayerByPosition(fc.response.data.Home.Userplayer,"5","2")['name'];
    this.worker.postMessage(['start','gameLoop',this.playSpeed]);
    this.handle=true;
    return;
  }
  if(this.gameTime!=0){
    while(this.startTime>this.time*16.6 && this.gameTime!='finish'){
      this.gameLoop(true);
    }
    this.addEvent(0,0,false);

    this.container.parent().parent().nanoScroller({
      alwaysVisible: true,
      preventPageScrolling: true
    });

    this.container.parent().parent().nanoScroller({
      scroll: 'top'
    });
  }
  if(this.gameTime!='finish') {
    this.worker.postMessage(['start','gameLoop',this.playSpeed]);
    this.handle=true;
  }
};
fc.Reporter.prototype.changeSpeed=function(newSpeed){
  this.playSpeed = newSpeed;
  if(this.handle) {
    this.worker.postMessage(['stop']);
    this.worker.postMessage(['start','gameLoop',this.playSpeed]);
  }
};
fc.Reporter.prototype.replay = function(){
  this.startTime=0;
  this.matchStats={
    goal:{'name':lang.statsScore,'homeScore':0,'awayScore':0},
    foul:{'name':lang.statsFoul,'homeScore':0,'awayScore':0},
    offside:{'name':lang.statsoffside,'homeScore':0,'awayScore':0},
    corner:{'name':lang.statsCorner,'homeScore':0,'awayScore':0},
    yellowcard:{'name':lang.statsYellowCard,'homeScore':0,'awayScore':0},
    redcard:{'name':lang.statsRedCard,'homeScore':0,'awayScore':0},
    goalkick:{'name':lang.statsGoalKick,'homeScore':0,'awayScore':0},
    sub:{'name':lang.statsSubs,'homeScore':0,'awayScore':0},
    out:{'name':lang.statsOut,'homeScore':0,'awayScore':0},
  };
  this.init(this.elem);
  this.stad.resetGame();
  this.setTimeout(function(){
    var elem =$('#game-result-statics');
    elem.parent().hide();
    this.elem.show();
    this.reportGame(this.playSpeed);
  }.bind(this),300);
};
fc.Reporter.prototype.pause = function(isSilent){
  if(isSilent){
    return;
  }
  if(this.handle) {
    this.worker.postMessage(['stop']);
    this.handle=false;
  }else{
    this.worker.postMessage(['start','gameLoop',this.playSpeed]);
    this.handle=true;
  }
};
fc.Reporter.prototype.pauseFor = function(time,isSilent){
  if(isSilent){
    this.startTime-=time*2000;
    return;
  }
  this.pausedTime=(time || 1)*10;
};
fc.Reporter.prototype.setTimeout = function(callback,time){
  var id = (new Date().getTime())+'';
  this.callbacks[id]=callback;
  this.worker.postMessage(['timeout',id,time]);
};