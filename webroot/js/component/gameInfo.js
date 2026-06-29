fc.gameInfo = function (infos, options) {
  $(this).html(' ');
  var myfcGITemp = {
    normal: {
      header: "<div class='myfcGINormalHead'><span class='inf'><a href='{detailUrl}' class='intro-icon icon-20'></a>" +
      "<a href='{tacticUrl}' class='tactic-icon icon-20'></a></span> <span class='time'>{time}</span></div>",
      firstRow: "<div class='fRow'><div class='team homeTeam'><div class='backgroundCommon'><div class='avatar-team' style='right: 5px'></div><span>{homeTeamName}</span></div></div>" +
      "<div class='result'> {live} </div>" +
      "<div class='team guestTeam'><div class='backgroundCommon'><div class='avatar-team' style='left: 5px'></div><span>{guestTeamName}</span></div></div></div>"
    },
    detail: {
      header: "<div class='myfcGINormalHead'><span class='inf'><a href='{detailUrl}' class='intro-icon icon-20'></a>" +
      "<a href='{reportUrl}' class='report-icon icon-20 {live-match}'></a></span></div>",
      gameInfo: "<div class='myfcGIDetailed'></div>",
      firstRow: "<div class='fRow'><div class='team homeTeam'><div class='backgroundCommon'><div class='avatar-team' style='right: 5px'></div><span>{homeTeamName}</span><br/><span>{homeTeamKeepRate}</span></div></div>" +
      "<div class='result'> <div class='resulthome'>{resulthome}</div><div class='resultsep'>:</div> <div class='resultguest'>{resultguest}</div> </div>" +
      "<div class='team guestTeam'><div class='backgroundCommon'><div class='avatar-team' style='left: 5px'></div><span>{guestTeamName}</span><br/><span>{guestTeamKeepRate}</span></div></div></div>",
      secondRow: "<div class='sRow'><div class='ballKeepShow' >" +
      "<span class='guestK' style='width:{guestPerc};z-index:{zindex};{position}:0'></span>" +
      "<span class='sepMid'>|</span><span class='midPerc'>50%</span></div></div>",
      thirdRow: "<div class='tRow'>{content}</div>",
      event: "<div class='event-item' style='left: {positionLeft}%;z-index:{zIndex}'><div class='event event-{team}'>" +
      "{player-name}" +
      "<div class='event-icon {playerIcon}-icon'></div>" +
      "{eventMinute}</div></div>"
    }
  };
  var myfcGIMethods = {
    normalInfo: function () {
      var stng = $.extend({
        infos: null
      }, arguments[0] || {});
      var wrapper = $(this);
      var tmp = $(myfcGITemp.normal.firstRow
          .replace(/\{homeTeamName}/gi, stng.infos.Teams.home.Name)
          .replace(/\{guestTeamName}/gi, stng.infos.Teams.guest.Name)
          .replace(/\{live}/gi, stng.infos.matchState == 1 ? 'Live' : 'VS'));
      loadLogoIntoDiv([{
        src: stng.infos.Teams.home.Img,
        div: tmp.find('.homeTeam .backgroundCommon .avatar-team')
      }]);
      loadLogoIntoDiv([{
        src: stng.infos.Teams.guest.Img,
        div: tmp.find('.guestTeam .backgroundCommon .avatar-team')
      }]);
      wrapper.append($('<li class="myfcGINormalItem ' + stng.infos.matchType + '-game">')
              .append(myfcGITemp.normal.header
                  .replace(/\{time}/gi, stng.infos.time)
                  .replace(/\{detailUrl}/, fc.address + 'matches/index/' + stng.infos.matchId)
                  .replace(/\{tacticUrl}/, fc.address + 'teams/getteaminfo/' + stng.infos.matchId))
              .append(tmp)
      );
    },
    detailInfo: function () {
      var stng = $.extend({
        infos: null
      }, arguments[0] || {});

      var appendTeamsInf = function (gameTeams) {
        var tmp = $(myfcGITemp.detail.firstRow
            .replace(/\{homeTeamName}/gi,
            gameTeams.home.Name)
            .replace(/\{homeTeamKeepRate}/gi,
            gameTeams.home.BallKeep)
            .replace(/\{guestTeamName}/gi,
            gameTeams.guest.Name)
            .replace(/\{guestTeamKeepRate}/gi,
            gameTeams.guest.BallKeep)
            .replace(/\{resulthome}/gi,
            gameTeams.home.Score)
            .replace(/\{resultguest}/gi,
            gameTeams.guest.Score));

        loadLogoIntoDiv([{
          src: gameTeams.home.Img,
          div: tmp.find('.homeTeam .backgroundCommon .avatar-team')
        }]);
        loadLogoIntoDiv([{
          src: gameTeams.guest.Img,
          div: tmp.find('.guestTeam .backgroundCommon .avatar-team')
        }]);
        return tmp;
      };

      var appendKeepingSection = function (gameKeeping) {
        if (gameKeeping.homeKRate > gameKeeping.guestKRate) {
          return myfcGITemp.detail.secondRow
              .replace(/\{guestPerc}/gi, gameKeeping.homeKRate + "%")
              .replace(/\{position}/gi, 'left')
              .replace(/\{zindex}/gi, '12');
        } else if (gameKeeping.homeKRate === gameKeeping.guestKRate) {
          return myfcGITemp.detail.secondRow
              .replace(/\{guestPerc}/gi, gameKeeping.homeKRate + "%")
              .replace(/\{position}/gi, 'left')
              .replace(/\{zindex}/gi, '5');
        } else {
          return myfcGITemp.detail.secondRow
              .replace(/\{guestPerc}/gi, gameKeeping.guestKRate + "%")
              .replace(/\{position}/gi, 'right')
              .replace(/\{zindex}/gi, '12');
        }
      };

      var appendTimingSection = function (gameEvents) {
        var content = '';
        for (var i = 0; i < gameEvents.length; i++) {
          var pos = gameEvents[i].minute / 90 * 100 - 1.67;
          if (pos < 0) {
            pos = 0;
          }
          if (gameEvents[i].team == 'home') {
            content += myfcGITemp.detail.event
                .replace(/\{positionLeft}/gi, pos)
                .replace(/\{team}/gi, gameEvents[i].team)
                .replace(/\{player-name}/gi, "<div class='player-name'>" + gameEvents[i].playerName + "</div>")
                .replace(/\{playerIcon}/gi, gameEvents[i].icon)
                .replace(/\{eventMinute}/gi, "<div class='minute'>" + '"' + gameEvents[i].minute + "</div>")
                .replace(/\{zIndex}/gi, gameEvents[i].minute);
          } else {
            content += myfcGITemp.detail.event
                .replace(/\{positionLeft}/gi, pos)
                .replace(/\{team}/gi, gameEvents[i].team)
                .replace(/\{player-name}/gi, "<div class='minute'>" + '"' + gameEvents[i].minute + "</div>")
                .replace(/\{playerIcon}/gi, gameEvents[i].icon)
                .replace(/\{eventMinute}/gi, "<div class='player-name'>" + gameEvents[i].playerName + "</div>")
                .replace(/\{zIndex}/gi, gameEvents[i].minute);
          }
        }
        return myfcGITemp.detail.thirdRow.replace(/\{content}/gi, content);
      };

      var wrapper = $(this);
      wrapper.append($('<li class="myfcGIDetailedItem ' + stng.infos.matchType + '-game">').append(
          $(myfcGITemp.detail.gameInfo).append(
              myfcGITemp.detail.header.replace(/\{detailUrl}/, fc.address + 'matches/index/' + stng.infos.matchId)
                  .replace(/\{reportUrl}/, fc.address + 'matches/report/' + stng.infos.matchId)
                  .replace(/\{live-match}/, stng.infos.matchState == "1" ? 'blinking' : '')
          ).append(
              appendTeamsInf(stng.infos.Teams)
          ).append(
              appendKeepingSection(stng.infos.ballKeep)
          ).append(
              appendTimingSection(stng.infos.Events)
          )));
    }
  };

  var stng = $.extend({
    type: 'normal'
  }, options || {});
  var wrapper = $(this);
  switch (stng.type) {
    case('normal'):
      wrapper.append('<ul class="myfcGameInfoList">');
      for (var i = 0; i < infos.length; i++) {
        myfcGIMethods.normalInfo
            .apply(wrapper.find('.myfcGameInfoList'),
            [{infos: infos[i]}]);
      }
      break;
    case('detail'):
      wrapper.append('<ul class="myfcGameInfoList">');
      for (i = 0; i < infos.length; i++) {
        myfcGIMethods.detailInfo
            .apply(wrapper.find('.myfcGameInfoList'),
            [{infos: infos[i]}]);
      }
      break;
  }
};