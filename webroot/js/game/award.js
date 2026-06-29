fc = fc || {};

function getCard(i,card){

  const tropType = {
    'league-first': 0,
    'league-sec': 0,
    'league-third': 0,
    'total-winner': 0,
    'friendly-tour': 0,
    'tour-winner': 0,
  };

  var elem = '<div class="ranking-small-card drop-light-shadow">'+
  '<div class="card-header light-green"><div class="left-header" style="width: 250px"><div class="col-sm-12 top-large-header no-overflow">'+
  '<a href="'+fc.address+'users/userprofile/{user-id}">{team-name}</a>'+
  '</div></div>'+
  '<div class="right-header background-darker" style="width: 230px;"><span class="type">{team-ranking}</span>'+
  '<div class="tik invisible"></div>'+
  '<div class="card-team-logo"></div>'+
  '</div></div><div class="card-body clearfix"><div class="row" style="margin-top: 8px;">'+
  '<div class="col-sm-6"><div class="cup cup1">{league-first}</div><div class="cup cup2">{league-sec}</div><div class="cup cup3">{league-third}</div>' +
  '<div class="cup cup4">{tour-winner}</div><div class="cup cup5">{friendly-tour}</div><div class="cup cup6">{total-winner}</div></div>' +
  '<div class="col-sm-3" style="font-size: 18px;text-align: center;margin-top: 11px;"><div>امتیاز کلی:</div><div>{team-score}</div></div>'+
  '<div class="col-sm-3"></div></div></div></div><div class="reward-title">برنده {reward}</div>';

  var score = card.User.score;
  var item = elem.replace(/\{team-name}/gi,card['User']['teamname'])
      .replace(/\{team-ranking}/gi,i)
      .replace(/\{user-id}/gi,card['User']['id'])
      .replace(/\{reward}/gi,card['reward'])
      .replace(/\{team-score}/gi,score);

  tropType['league-first']= card['User']['Usertrophy']['league_first_place'];
  tropType['league-sec']= card['User']['Usertrophy']['league_second_place'];
  tropType['league-third']= card['User']['Usertrophy']['league_third_place'];
  tropType['total-winner']= card['User']['Usertrophy']['league_winner_of_winner'];
  tropType['friendly-tour']= card['User']['Usertrophy']['league_friendly'];
  tropType['tour-winner']= card['User']['Usertrophy']['knockout'];

  for(var j in tropType){
    if(!tropType.hasOwnProperty(j)){
      continue;
    }
    var trop = tropType[j];
    if(trop==0){
      trop='-';
    }
    var regX = new RegExp('\{'+j+'}','gi');
    item =item.replace(regX,trop);
  }
  var tmp = $(item);
  loadLogoIntoDiv([{
    src: fc.getTeamLogo(card['User']),
    div: tmp.find('.card-team-logo')
  }]);
  return tmp;
};

function fillAward(data){
  var award = data.Award;
  $('#competition .card-body').css('background','url('+ BASE_URL + 'img/template/award/'+award.banner+')');
  $('#competition .time-left').html(fc.getHumanTimeDiff(award.endtime,fc.response['userInfo']['serverTime']));
  $('#description .text').html(award.howtowin);
  $('#description .your-score').html(fc.response['userInfo']['User']['score']);

  $('#description .winners').html(' ');
  $('#winners-body').html(' ');
  $('#winners .notyet').show();
  $.each(data.Awardgift, function (i, item) {
    $('#description .winners').append($('<li>', {
        text : 'جایزه نفر '+(i+1)+' : '+item.reward,
    }));
    if(item.User){
      $('#winners .notyet').hide();
      var item = getCard(i,item);
      $('#winners-body').append(item);
      console.log($('#winners').height() + item.height());
      $('#winners').height($('#winners').height() + item.height() + 15);
    }
  });
  $('#winners').height(76 + $('.ranking-small-card').length * (153+15));
  $('.content').height(1200+$('.ranking-small-card').length * (153+15));
}

$(function(){
  var elem = $('#competition select');
  $.each(fc.response.data['allAwards'], function (i, item) {
    elem.append($('<option>', {
        value: item.id,
        text : item.name
    }));
  });
  elem.val(fc.response.data['awardInfo']['Award']['id']);
  elem.change(function(val){
    $.ajax({
      type: "POST",
      url: fc.address+'awards/getAward',
      data: 'id=' + this.value,
      success: function(response)
      {
        var data = JSON.parse(response);
        console.log(data);
        fillAward(data.data);
      }
    });
  });
  fillAward(fc.response.data['awardInfo']);
});
