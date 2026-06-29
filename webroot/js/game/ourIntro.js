// Encoding: UTF-8

$(function(){
  var introObj = introJs().setOptions({
    showStepNumbers: false,
    keyboardNavigation: true,
    showButtons: true,
    showBullets: false,
    showProgress:false,
    tooltipClass: 'fc-intro',
    prevLabel:lang.prevLabel,
    nextLabel: lang.nextLabel,
    doneLabel: lang.doneLabel,
    skipLabel: lang.cancel,
  });
  $('#player-skill-helper').click(function () {
    introObj.start("playerInfo");
  });
  $('#tactic-intro-btn').click(function(){
    if(UsualIntro) {
      UsualIntro.onexit2();
      UsualIntro.exit();
    }
    setTimeout(function(){
      UsualIntro=null;
      introObj.start("tactic");
    },100);
  });
  $('#building-intro-btn').click(function(){
    if(UsualIntro) {
      UsualIntro.onexit2();
      UsualIntro.exit();
    }
    setTimeout(function(){
      UsualIntro=null;
      introObj.start("building");
    },100);
  });
  $('#timeIntroBtn').click(function(){
    introObj.start("timeIntro");
  });
  $('#playerTrainBtn').click(function(){
    introObj.start("playerTrainIntro");
  });
  $('#teamTrainBtn').click(function(){
    introObj.start("TeamTrainIntro");
  });
  $('#staffTransferBtn').click(function(){
    introObj.start("staffTransition");
  });
  $('#buyTransitionBtn').click(function(){
    introObj.start("buyTransition");
  });
  $('#userProfileBtn').click(function(){
    introObj.start("userProfile");
  });
  $('#resultIntroBtn').click(function(){
    introObj.start("resultIntro");
  });
  fc.startIntro=function(inp){
    introObj.start(inp);
  }
});
