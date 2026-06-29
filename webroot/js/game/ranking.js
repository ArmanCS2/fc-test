
var fc=fc||{};
var ranking={
  'main-total-ranking':{
    list:[],
    currentPage:1,
    currentRank:0,
    total:100
  },
  'main-weekly-ranking':{
    list:[],
    currentPage:1,
    currentRank:0,
    total:100
  }
};

fc.initRankings=function(list){
  ranking['main-total-ranking']['total'] = list['total']['countAll'];
  ranking['main-total-ranking']['currentPage'] = list['total']['pageNumber']+1;
  ranking['main-total-ranking']['currentRank'] = list['total']['countFirst'];
  ranking['main-total-ranking']['list'] = list['total']['result'];

  ranking['main-weekly-ranking']['total'] = list['weekly']['countAll'];
  ranking['main-weekly-ranking']['currentPage'] = list['weekly']['pageNumber']+1;
  ranking['main-weekly-ranking']['currentRank'] = list['weekly']['countFirst'];
  ranking['main-weekly-ranking']['list'] = list['weekly']['result'];
};

fc.drawCards=function(start,isWeek,cards){
  var scoreTxt = isWeek?lang.weeklyScore:lang.totalScore + ':';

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
  '<div class="col-sm-3" style="font-size: 18px;text-align: center;margin-top: 11px;"><div>'+scoreTxt+'</div><div>{team-score}</div></div>'+
  '<div class="col-sm-3"></div></div></div></div>';
  var container = $(this);
  container.html('');
  var oldScore=0;
  var ranking=0;
  var tempr=1;
  for(var i=0;i<cards.length;i++){
    var card = cards[i];
    var score = (isWeek?card['User']['weeklyscore']:card['User']['score']);
    if(i==0){
      ranking=start+1;
    }else if(score!=oldScore){
      ranking+=tempr;
      tempr=1;
    }else{
      tempr++;
    }
    oldScore = score;
    var item = elem.replace(/\{team-name}/gi,card['User']['teamname'])
        .replace(/\{team-ranking}/gi,ranking)
        .replace(/\{user-id}/gi,card['User']['id'])
        .replace(/\{team-score}/gi,score);

    tropType['league-first']= card['Usertrophy']['league_first_place'];
    tropType['league-sec']= card['Usertrophy']['league_second_place'];
    tropType['league-third']= card['Usertrophy']['league_third_place'];
    tropType['total-winner']= card['Usertrophy']['league_winner_of_winner'];
    tropType['friendly-tour']= card['Usertrophy']['league_friendly'];
    tropType['tour-winner']= card['Usertrophy']['knockout'];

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
    container.append(tmp);
  }
  if(cards.length==0){
    container.append('<div class="text-center">'+lang.noScoreYet+'</div>');
  }
};
fc.paginator=function(callbacks){
  this.elem=null;
  this.target=null;
  var wrapper = $(this);
  this.isChanging=false;
  this.updatePaginator=function(current,total){
    this.isChanging = false;
    wrapper.find('#pageNumber').val(current);
    wrapper.find('#total-pages').html(Math.ceil(total/8));
  };
  wrapper.find('.first-page').click(function(){
    console.log("first");
    if(this.isChanging){
      return;
    }
    this.isChanging=true;
    callbacks.onFirstPage.call(this,this.target);
  }.bind(this));
  wrapper.find('.pre-page').click(function(){
    if(this.isChanging){
      return;
    }
    this.isChanging=true;
    return callbacks.onPrePage.call(this,this.target);
  }.bind(this));
  wrapper.find('.next-page').click(function(){
    if(this.isChanging){
      return;
    }
    this.isChanging=true;
    callbacks.onNextPage.call(this,this.target);
  }.bind(this));
  wrapper.find('.last-page').click(function(){
    if(this.isChanging){
      return;
    }
    this.isChanging=true;
    callbacks.onLastPage.call(this,this.target);
  }.bind(this));
  wrapper.find('#pageNumber').change(function() {
    if(this.isChanging){
      return;
    }
    this.isChanging=true;
    callbacks.onPageSelected.call(this, this.target,parseInt(wrapper.find('#pageNumber').val()));
  }.bind(this));
  return this;
};
fc.getPage=function(start,target) {
  $.ajax({
    url: fc.address + 'users/rankingList',
    method: 'POST',
    data: 'length=8' + '&start=' + start + '&type=' + (target == "main-total-ranking" ? "score" : "weeklyscore")
  }).success(function (d) {
    d = JSON.parse(d);
    ranking[target]['list'] = d.data.result;
    var elem = $('.'+target);
    fc.drawCards.call(elem, d.data['countFirst'],(target == "main-total-ranking" ? 0 : 1),ranking[target]['list']);
    ranking[target]['currentPage'] = (start / 8+1);
    this.updatePaginator(ranking[target]['currentPage'],ranking[target]['total']);
    $('.content').height($('.main-window').outerHeight()+76);
  }.bind(this));
};

$(function() {
  fc.initRankings(fc.response.data);
  $('#paginator').submit(function(e){
    e.preventDefault();
  });

  var paginator = fc.paginator.call($('.paginator'),{
    onFirstPage:function(target){
      var start = 0;
      fc.getPage.call(this,start,target);
    },onLastPage:function(target){
      var start = (Math.ceil(ranking[target]['total']/8)-1)*8;
      fc.getPage.call(this,start,target);
    },onNextPage:function(target){
      var start = (ranking[target]['currentPage'])*8;
      if(start > ranking[target]['total']){
        this.isChanging=false;
        return;
      }
      fc.getPage.call(this,start,target);
    },onPrePage:function(target){
      var start = (ranking[target]['currentPage']-2)*8;
      if(start<0){
        this.isChanging=false;
        return;
      }
      fc.getPage.call(this,start,target);
    },onPageSelected:function(target,val){
      var start = (val-1)*8;
      if(start > ranking[target]['total'] || start < 0){
        this.updatePaginator(ranking[target]['currentPage'],ranking[target]['total']);
        return;
      }
      fc.getPage.call(this,start,target);
    }
  });

  fc.tabContentBuilder.call($('.section-tabs'), [
    {name: lang.totalRanking, btnImgClass: 'tab-icon ranking-icon', target: 'main-total-ranking'},
    {name: lang.weeklyRanking, btnImgClass: 'tab-icon weekly-ranking-icon', target: 'main-weekly-ranking'}
  ], {before: false, initial: 0}, function (target) {
    $('.main-ranking').hide();
    paginator.target=target;
    fc.drawCards.call($('.'+target), ranking[target]['currentRank'],(target == "main-total-ranking" ? 0 : 1),ranking[target]['list']);
    paginator.updatePaginator(ranking[target]['currentPage'],ranking[target]['total']);
    //$('#pageNumber').trigger('change');
    $('.'+target).show();
    $('.content').height($('.main-window').outerHeight()+76);
  });
});