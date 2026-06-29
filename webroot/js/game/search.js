// Encoding: UTF-8
var fc=fc||{};
var SearchRes={
    list:[],
    currentPage:1,
    currentRank:0,
    total:100
};

fc.initSearch = function(list){
  SearchRes['total'] = parseInt(list['count']);
  SearchRes['currentPage'] = 1;
  SearchRes['list'] = list['list'];
};

fc.drawCards=function(start,cards){
  var scoreTxt = lang.score+':';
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
  var index=0;
  for(var i=0;i<cards.length;i++){
    var card = cards[i];
    var score = card['User']['score'];
    if(i==0){
      index=start+1;
    }else{
      index++;
    }
    oldScore = score;
    var item = elem.replace(/\{team-name}/gi,card['User']['teamname'])
        .replace(/\{team-ranking}/gi,index)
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
    container.append('<div style="width: 300px; margin: 100px auto; text-align: center;">'+lang.nothingFound+'</div>');
    $('#paginator').hide();
  }else{
    $('#paginator').show();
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
    wrapper.find('#total-pages').html(Math.floor(total/8)+1);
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
fc.getPage=function(start,val,hasChanged) {
  if(!val){
    val = $('#teamname').val();
  }
  $.ajax({
    url: fc.address + 'users/searchUser',
    method: 'POST',
    data: 'length=8' + '&start=' + start + '&userIdentifier=' + val
  }).success(function (d) {
    d = fc.parseLegacyResponse(d);
    if(hasChanged){
      fc.response.data= d.data;
    }
    fc.initSearch(d.data);
    var elem = $('.main-ranking.search-result');
    fc.drawCards.call(elem, d.data['countFirst'], d.data['list']);
    SearchRes['currentPage'] = (start / 8+1);
    this.updatePaginator(SearchRes['currentPage'],SearchRes['total']);
    $('.content').height($('.main-window').outerHeight()+76);
  }.bind(this));
};

$(function() {
  fc.initSearch(fc.response.data);
  $('#paginator').submit(function(e){
    e.preventDefault();
  });

  var paginator = fc.paginator.call($('.paginator'),{
    onFirstPage:function(target){
      var start = 0;
      fc.getPage.call(this,start,target);
    },onLastPage:function(target){
      var start = (Math.floor(SearchRes['total']/8))*8;
      fc.getPage.call(this,start);
    },onNextPage:function(target){
      var start = (SearchRes['currentPage'])*8;
      if(start > SearchRes['total']){
        this.isChanging=false;
        return;
      }
      fc.getPage.call(this,start);
    },onPrePage:function(target){
      var start = (SearchRes['currentPage']-2)*8;
      if(start<0){
        this.isChanging=false;
        return;
      }
      fc.getPage.call(this,start);
    },onPageSelected:function(target,val){
      var start = (val-1)*8;
      if(start > SearchRes['total'] || start < 0){
        this.updatePaginator(SearchRes['currentPage'],SearchRes['total']);
        return;
      }
      fc.getPage.call(this,start);
    }
  });
  $('#teamname').val(location.search.split('=')[1]);
  fc.getPage.call(paginator,0,location.search.split('=')[1],true);
  $('#searchteam').click(function(e){
    e.preventDefault();
    var searchRes = $('#teamname').val();
    fc.getPage.call(paginator,0,searchRes,true);
  });
});