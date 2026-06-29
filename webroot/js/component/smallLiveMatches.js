// Encoding: UTF-8

fc.smallLiveMatches = function (liveMatches) {
  var index = 0;
  var isMoving=false;
  var clicked = function (id) {
    if(isMoving){
      return;
    }
    isMoving=true;
    if (id == liveMatches.length) {
      id = 0;
    }
    if (id < 0) {
      id = liveMatches.length - 1;
    }
    index = id;
    $('.liveSection .jsSelected').fadeOut(function () {
      $('.liveSection .counter').html((index + 1) + '/' + liveMatches.length);
      $('.liveSection li:eq(' + id + ') > div').addClass('jsSelected').fadeIn(function(){
        isMoving=false;
      });
    })
  };
  var Temps = {
    liveSec: "<div class='liveSection'><span class='vsTag'>VS</span><div class='liveTeamWrapper'><ul class='liveTeamsWrSec'></ul></div><div class='liveCounter'><span class='leftHandler'>&#62;</span><span class='counter'>1/{length}</span><span class='rightHandler'>&#60;</span></div></div>",
    liveLiSec: "<li class='liveTeamViews'><div class='jsHide clearfix' style='display: none'><span class='liveSign'>{live}</span><span class='homeTeam' style='background-image:{homeTeamImg}'>{homeTeamName}</span><span  class='guestTeam' style='background-image:{GuestTeamImg}'>{GuestTeamName}</span></div></li>"
  };
  var wrapper = $(this);
  if (liveMatches !== null && liveMatches.length > 0) {
    wrapper.removeClass('small-title');
    var newUl = $('<ul>');
    for (var i = 0; i < liveMatches.length; i++) {
      var thisM = liveMatches[i];
      var now = new Date();
      var diff = parseInt(thisM.match.start) - (now.getTime() / 1000);
      var item = $(Temps.liveLiSec
          .replace(/\{homeTeamImg}/gi, thisM.home.Img)
          .replace(/\{guestTeamImg}/gi, thisM.guest.Img)
          .replace(/\{homeTeamName}/gi, thisM.home.Name)
          .replace(/\{guestTeamName}/gi, thisM.guest.Name)
          .replace(/\{live}/gi, (fc.getMatchState(thisM.match) == 1 ? 'LIVE' : '<div class="timer-counter" data-time="' + diff + '"></div>')));
      if (i == 0) {
        item.find('.jsHide').addClass('jsSelected').fadeIn();
      }
      newUl.append(item);
    }
    wrapper.append(Temps.liveSec.replace(/\{length}/gi, liveMatches.length));
    $('.liveSection .liveCounter .leftHandler').click(function (e) {
      clicked(index - 1, e)
    });
    $('.liveSection .liveCounter .rightHandler').click(function (e) {
      clicked(index + 1, e)
    });
    $('.liveSection .liveTeamsWrSec').append(newUl);
    var timers = $('.timer-counter');
    if (timers.length > 0) {
      setInterval(function () {
        timers.each(function (index, item) {
          var diff = parseInt($(item).attr('data-time'));
          $(item).attr('data-time', diff - 1);
          if (diff > 0) {
            var hour = diff / 3600;
            if(hour>1){
              $(item).html(lang.hourUntilGame.replace(/\{0}/,Math.round(hour)));
              return;
            }
            diff = diff % 3600;
            var min = diff / 60;
            if(min>1){
              $(item).html(lang.minuteUntilGame.replace(/\{0}/,Math.round(min)));
              return;
            }
            diff = diff % 60;
            $(item).html(lang.secondUntilGame.replace(/\{0}/,diff));
          } else {
            $(item).html('LIVE');
          }
        });
      }, 1000);
    }
  }
};