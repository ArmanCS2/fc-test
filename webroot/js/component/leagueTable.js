fc.drawLeagueTable = function(data,showInfo){
  var Temps = {
    //<div class='nano' style='height: 280px'><div class='nano-content' style='direction: ltr'></div></div>
    list: "<div class='table-intro'>"+(showInfo==false?'':"<div class='header-help' onclick='fc.startIntro(\"league-table-intro\")'></div>")+"</div>" +
    "<div class='info-table' style='direction: rtl'" +
    " data-intro='{step-1}' data-position='left' data-step='1' data-pres='league-table-intro'><div class='drop-light-shadow info-table-section section1' " +
    "data-intro='{step-2}' data-position='left' data-step='2' data-pres='league-table-intro'>{section1}</div>" +
    "<div class='drop-light-shadow info-table-section section2' "+
    "data-intro='{step-3}' data-position='left' data-step='3' data-pres='league-table-intro'>{section2}</div>" +
    "<div class='drop-light-shadow info-table-section section3' "+
    "data-intro='{step-4}' data-position='left' data-step='4' data-pres='league-table-intro'>{section3}</div></div>",
    item: '<div class="team-row clearfix {selected}"><div class="number-col">{number}</div>' +
    '<div class="teamname-col"><a class="inline-link" href="'+fc.address+'users/userprofile/{teamid}">{teamname}</a></div>' +
    '<div class="game-number-col">{play-number}</div>' +
    '<div class="score-col">{score}</div>' +
    '<div class="win-col">{win}</div>'+
    '<div class="draw-col">{draw}</div>'+
    '<div class="loose-col">{loose}</div>'+
    '<div class="diff-col">{diff}</div></div>',
    header:'<div class="fheader clearfix"><div class="number-col">#</div>' +
    '<div class="teamname-col">'+lang.teamName+'</div>' +
    '<div class="game-number-col">'+lang.numberOfGames+'</div>' +
    '<div class="score-col">'+lang.score+'</div>' +
    '<div class="win-col">'+lang.win+'</div>'+
    '<div class="draw-col">'+lang.draw+'</div>'+
    '<div class="loose-col">'+lang.loose+'</div>'+
    '<div class="diff-col">'+lang.goalDiff+'</div>'+
    '</div>'
  };
  var list = '';
  var content = Temps.list.replace(/\{step-1}/gi,lang.leagueTableTutFirstStep1 + '<br>'+lang.leagueTableTutFirstStep2)
      .replace(/\{step-2}/gi,lang.leagueTableTutSecStep)
      .replace(/\{step-3}/gi,lang.leagueTableTutThirdStep)
      .replace(/\{step-4}/gi,lang.leagueTableTutFourthStep);
  for(var i in data){
    var item = data[i];
    list += Temps.item.replace(/\{number}/gi,item[0])
        .replace(/\{teamname}/gi,item[1])
        .replace(/\{teamid}/gi,item[8])
        .replace(/\{play-number}/gi,item[2])
        .replace(/\{score}/gi,item[3])
        .replace(/\{win}/gi,item[4])
        .replace(/\{draw}/gi,item[5])
        .replace(/\{loose}/gi,item[6])
        .replace(/\{selected}/gi,(item[1]==fc.response['userInfo']['User']['teamname']?'selected':''))
        .replace(/\{diff}/gi,(item[7]>0?'+'+item[7]:item[7]));
    if(i=="1"){
      content=content.replace(/\{section1}/gi,Temps.header+list);
      list='';
    }
    if(i=="9"){
      content=content.replace(/\{section2}/gi,list);
      list='';
    }
  }
  content=content.replace(/\{section3}/gi,list);
  list='';
  //var tt = Temps.list.replace(/\{header}/gi,Temps.header)
  //    .replace(/\{content}/gi,list);
  //var elem = $(tt);
  //elem.find('.nano').nanoScroller({
  //  alwaysVisible: true,
  //  preventPageScrolling: true
  //});
  $(this).html(content);
};
