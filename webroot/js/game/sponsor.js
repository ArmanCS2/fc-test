// Encoding: UTF-8
var fc= fc||{};

fc.signContract = function(e,type){
  e.preventDefault();
  const container = $('.contract-'+type);
  const btn = container.find('.btn-ok');
  const id = container.attr('data-id');
  btn.ladda('start');
  $.ajax({
    url: fc.address + 'usersponsors/signContract',
    method: 'POST',
    data: 'sponsorId='+ id,
    success:function (d) {
      var obj = fc.parseLegacyResponse(d);
      fc.showServerPrompt(true, obj);
      if(obj.status=="fail"){
        btn.ladda('stop');
        return;
      }
      fc.response.data['userSponsor']=obj.data;
      fc.drawSponsors();
      ga('send', 'event', 'sponsor', 'signContract', id);
    },
    error:function(){
      btn.ladda('stop');
    }
  });
};
fc.drawSponsors = function(){
  const container = $('.sponsor-list');
  container.html('');
  for(var i=0;i<fc.response.data['sponsor'].length;i++){
    var userSponsor=null;
    if(fc.response.data['userSponsor']['Usersponsor'] && fc.response.data['sponsor'][i]['id']==fc.response.data['userSponsor']['Usersponsor']['sponsor_id']){
      userSponsor = fc.response.data['userSponsor']['Usersponsor'];
    }
    fc.createSponsorElem.call(container,fc.response.data['sponsor'][i],userSponsor);
  }
};
fc.createSponsorElem=function(d,mySponsor){
var template = {body:'<div class="message-card drop-light-shadow contract-{id}" data-id="{id}" style="width: 960px; display: block;margin: 10px auto">'+
      '<div class="message-header">{contractType}</div>'+
      '<div class="message-body clearfix">' +
      '<div class="team-container">'+
        '<div class="sponsor-logo contain-image" style="background-image: {team-logo-address}"></div>'+
        '<div class="team-signature contain-image" style="background-image: {team-signature-address}"></div>'+
        '<div class="team-requirement {isClickable}">' +
          '<button onclick="fc.signContract(event,\'{id}\')" class="btn btn-ok btn-inline ladda-button" data-style="zoom-in" style="width: 125px;"><span class="ladda-label">'+lang.signature+'</span></button>' +
        '</div>' +
        '<div>{contractTime}</div></div>'+
      '<div class="contract">'+lang.withSigningContract+':' + '{contract-items}'+
      '</div><div class="sponsor-container">' +
        '<div class="sponsor-logo contain-image" style="background-image: {sponsor-logo-address}"></div>'+
        '<div class="sponsor-signature contain-image" style="background-image: {sponsor-signature-address}"></div>' +
        '<div class="sponsor-requirement {isActive}">' +
        lang.scoreReq.replace(/\{0}/,'<span style="margin: 0 4px;">{neededScore}</span>')+
      '</div></div></div></div>',
    'howManyDay':'<div class="days-wrapper">' +
      '<div class="day-item {first-selected}">'+lang.firstDay+'</div>' +
      '<div class="day-item {secound-selected}">'+lang.secDay+'</div>' +
      '<div class="day-item {third-selected}">'+lang.thirdDay+'</div>' +
    '</div>',
    'every_day':'<div class="contract-item">' +
      lang.every_day_contract.replace(/\{0}/,'<div class="highlight"><div class="number">{amount}</div><div class="icon-20 Diamond-icon" style="vertical-align: middle"></div></div>') +
      '</div>',
    'sign_contract':'<div class="contract-item">' +
      lang.sign_contract.replace(/\{0}/,'<div class="highlight"><div class="number">{amount}</div><div class="icon-20 Diamond-icon" style="vertical-align: middle"></div></div>') +
    '</div>',
    'three_sequence_day':'<div class="contract-item">' +
      lang.three_sequence_day_contract.replace(/\{0}/,'<div class="highlight"><div class="number">{amount}</div><div class="icon-20 Diamond-icon" style="vertical-align: middle"></div></div>') +
    '</div>',
    'win_match_league':'<div class="contract-item">' +
      lang.win_match_league_contract.replace(/\{0}/,'<div class="highlight"><div class="number">{amount}</div><div class="icon-20 Diamond-icon" style="vertical-align: middle"></div></div>') +
    '</div>',
    'win_match_knockout':'<div class="contract-item">' +
      lang.win_match_knockout_contract.replace(/\{0}/,'<div class="highlight"><div class="number">{amount}</div><div class="icon-20 Diamond-icon" style="vertical-align: middle"></div></div>') +
    '</div>',
    'win_league':'<div class="contract-item">' +
      lang.win_league_contract.replace(/\{0}/, '<div class="highlight"><div class="number">{amount}</div><div class="icon-20 Diamond-icon" style="vertical-align: middle"></div></div>') +
    '</div>',
    'win_knockout':'<div class="contract-item">' +
      lang.win_knockout_contract.replace(/\{0}/, '<div class="highlight"><div class="number">{amount}</div><div class="icon-20 Diamond-icon" style="vertical-align: middle"></div></div>') +
    '</div>'
  };
  const contractInfo={
    '1':{type: lang.visitGameContract,logo: 'noa-games.png',sign: 'Sign1.png'},
    '2':{type: lang.multipleGame,logo: 'virajlogo.png',sign: 'Sign2.png'},
    '3':{type: lang.winGames,logo: 'profclogo.png',sign: 'Sign3.png'},
    '4':{type: lang.winTournament,logo: 'fifa_logo.png',sign: 'Sign4.png'}
  };
  const preiod = d.contract_period_day;
  const id = d.id;
  const minScore = d.minscore;
  var res='';
  var contracts = '';
  for(var i in d) {
    if(i=='contract_period_day' || i=='id' || i=='minscore'){
      continue;
    }
    if (d[i] != "0") {
      contracts += template[i].replace(/\{amount}/gi, d[i]);
    }
  }
  if(id==3 && mySponsor && mySponsor.sponsor_id=="3"){
    contracts+=template.howManyDay.replace(/\{first-selected}/gi,parseInt(fc.response.userInfo.User.sequencelogin)>0?'selected':'')
        .replace(/\{secound-selected}/gi,parseInt(fc.response.userInfo.User.sequencelogin)>1?'selected':'')
        .replace(/\{third-selected}/gi,parseInt(fc.response.userInfo.User.sequencelogin)>2?'selected':'')
  }
  res = template.body.replace(/\{contractType}/gi,contractInfo[id].type)
      .replace(/\{team-logo-address}/gi,'url('+fc.getTeamLogo(fc.response.userInfo.User)+')')
      .replace(/\{sponsor-logo-address}/gi,'url('+fc.address+'img/template/fcicons/contract/'+contractInfo[id].logo+')')
      .replace(/\{contract-items}/gi, contracts)
      .replace(/\{neededScore}/gi, minScore)
      .replace(/\{id}/gi, id);

  if(parseInt(minScore)<=parseInt(fc.response.userInfo.User.score)){
    if(mySponsor && fc.response.data.serverTime<parseInt(mySponsor.expiretime)){
      res = res.replace(/\{isClickable}/gi, 'invisible');
    }
    res = res.replace(/\{isActive}/gi, 'invisible');
  }else{
    res = res.replace(/\{isClickable}/gi, 'invisible');
  }
  if(mySponsor && parseInt(mySponsor.expiretime)-parseInt(fc.response.data.serverTime)>0){
    res = res.replace(/\{contractTime}/gi, lang.untilFinish.replace(/\{0}/,fc.getHumanTimeDiff(mySponsor.expiretime,fc.response.data.serverTime+5)))
        .replace(/\{sponsor-signature-address}/gi,'url('+fc.address+'img/template/fcicons/contract/'+contractInfo[id].sign+')')
        .replace(/\{team-signature-address}/gi, 'url('+fc.address+'img/template/fcicons/contract/YourSign.png)');
  }else{
    res = res.replace(/\{contractTime}/gi, lang.contractLength.replace(/\{0}/,preiod))
        .replace(/\{sponsor-signature-address}/gi,'url(//0)')
        .replace(/\{team-signature-address}/gi, 'url(//0)');
  }

  $(res).appendTo($(this)).find('.btn').ladda();

};

$(function(){
  fc.setSelectedTab(0,3);

  fc.drawSponsors();
});