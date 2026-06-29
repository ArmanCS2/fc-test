var GonePath = {};
var fc = fc || {};
fc.HighlightPath = function (id) {
  if (id == -1) {
    return;
  }
  $('.tree .hover').show();
  for (var i in GonePath[id]) {
    if (GonePath[id].hasOwnProperty(i)) {
      var className = GonePath[id][i].split('*');
      $('.tree .hover .' + className[0] + ' .' + className[1]).show();
    }
  }
};

fc.fillTree = function (data) {
  var positions = ['col-4-6', 'col-5-4', 'col-3-4', 'col-6-2', 'col-6-6', 'col-2-6', 'col-2-2', 'col-7-1', 'col-7-3', 'col-7-5', 'col-1-5', 'col-1-1', 'col-1-3', 'col-7-7', 'col-1-7'];
  var Temps = {
    container: '<div class="{className} cardt">' +
      '<a class="header-info" href="' + fc.address + 'matches/index/{matchId}"></a>' +
      '<div class="team-name" data-team-id="{homeid}" style="text-align: right">{hometeam}</div>' +
      '<div class="middle clearfix">' +
      '<div class="home-Team"><div class="avatar"></div></div>' +
      '<div class="result">{result}</div>' +
      '<div class="away-Team text-left"><div class="avatar"></div></div>' +
      '</div>' +
      '<div class="team-name" data-team-id="{awayid}" style="text-align: left">{awayteam}</div>' +
      '</div>',
    container2: '<div class="{className} cardt">' +
      '<div class="part-top upper-big">'+lang.lastLeagueWinner+'</div>'+
      '<div class="part-down bottom-big team-name" data-team-id="{awayid}">{hometeam}</div></div>'
  };
  var teams={};
  var g=0;
  for (var i in data) {
    if (!data.hasOwnProperty(i)) {
      continue;
    }
    var item = data[i];
    if (!GonePath[item.home.id]) {
      GonePath[item.home.id] = [];
    }
    GonePath[item.home.id].push(positions[i] + '*' + 'part-top');
    if (!GonePath[item.away.id]) {
      GonePath[item.away.id] = [];
    }
    GonePath[item.away.id].push(positions[i] + '*' + 'part-down');

    if(positions[i]=='col-2-6' || positions[i]=='col-6-6'){
      teams[item.home.id]=item.home;
      teams[item.home.id].position=(positions[i]=='col-2-6'?'col-1-7':'col-7-7');
      teams[item.away.id]=item.away;
      teams[item.away.id].position=(positions[i]=='col-6-6'?'col-7-7':'col-1-7');
    }
    if(positions[i]=='col-1-5' || positions[i]=='col-7-5'){
      if(teams.hasOwnProperty(item.home.id)){
        delete teams[item.home.id];
      }
      if(teams.hasOwnProperty(item.away.id)){
        delete teams[item.away.id];
      }
    }
    if(item.home.id==fc.response.userInfo.User.id || item.away.id==fc.response.userInfo.User.id ){
      $('.cardb.'+positions[i]).css('background-color','#248738')
    }

    if(item.result.length==2) {
      if (item.result[0] > item.result[1]) {
        $('.tree-back .'+positions[i]+' .part-top').addClass('winner');
      } else if(item.result[0] < item.result[1]) {
        $('.tree-back .'+positions[i]+' .part-down').addClass('winner');
      } else{
        if(item.penalti[0] > item.penalti[1]){
          $('.tree-back .'+positions[i]+' .part-top').addClass('winner');
        }else{
          $('.tree-back .'+positions[i]+' .part-down').addClass('winner');
        }
      }
    }
    var tmp =$(Temps.container.replace(/\{className}/gi, positions[i])
        .replace(/\{hometeam}/gi, item.home.team)
        .replace(/\{homeid}/gi, item.home.id)
        .replace(/\{awayteam}/gi, item.away.team)
        .replace(/\{awayid}/gi, item.away.id)
        .replace(/\{result}/gi, (item.penalti?'<div class="small-result">'+item.result.join(' : ')+'</div><div class="small-result" style="font-size: 10px;">('+item.penalti.join('):(')+')</div>':item.result.join(' : ')))
        .replace(/\{matchId}/gi, item.id || 0));

    loadLogoIntoDiv([{
      src: item.home.logo,
      div: tmp.find('.home-Team .avatar')
    }]);
    loadLogoIntoDiv([{
      src: item.away.logo,
      div: tmp.find('.away-Team .avatar')
    }]);
    $(this).append(tmp);
  }
  delete teams[-1];
  for (i in teams) {
    item=teams[i];
    GonePath[item.id].push(item.position + '*' + 'part-down');
    $(this).append(Temps.container2.replace(/\{className}/gi, item.position)
        .replace(/\{hometeam}/gi, item.team)
        .replace(/\{awayid}/gi, item.id));
  }


  $(this).find('.team-name').on('mouseenter', function () {
    var id = $(this).attr('data-team-id');
    fc.HighlightPath(id);
  });
  $(this).find('.team-name').on('mouseleave', function () {
    $('.tree .hover').hide();
    $('.tree .hover .part-top').hide();
    $('.tree .hover .part-down').hide();
  });

};


//$(function(){
//  var arr = [
//    {
//      home:{id:1,team:'ahmad',logo:'...'},
//      away:{id:2,team:'sina',logo:'...'},
//      result:'1:1'
//    },
//    {
//      home:{id:3,team:'hamid',logo:'...'},
//      away:{id:4,team:'javad',logo:'...'},
//      result:'1:1'
//    },
//    {
//      home:{id:5,team:'ali',logo:'...'},
//      away:{id:6,team:'sadegh',logo:'...'},
//      result:'1:1'
//    },
//    {
//      home:{id:7,team:'amir',logo:'...'},
//      away:{id:8,team:'hadi',logo:'...'},
//      result:'1:1'
//    },
//    {
//      home:{id:9,team:'reza',logo:'...'},
//      away:{id:10,team:'behzad',logo:'...'},
//      result:'1:1'
//    },
//    {
//      home:{id:11,team:'asdf',logo:'...'},
//      away:{id:12,team:'asd',logo:'...'},
//      result:'1:1'
//    },
//    {
//      home:{id:13,team:'as',logo:'...'},
//      away:{id:14,team:'a',logo:'...'},
//      result:'1:1'
//    },
//    {
//      home:{id:15,team:'qwer',logo:'...'},
//      away:{id:16,team:'zxcv',logo:'...'},
//      result:'1:1'
//    },
//    {
//      home:{id:1,team:'ahmad',logo:'...'},
//      away:{id:4,team:'javad',logo:'...'},
//      result:'1:1'
//    },
//    {
//      home:{id:6,team:'sadegh',logo:'...'},
//      away:{id:7,team:'amir',logo:'...'},
//      result:'1:1'
//    },    {
//      home:{id:9,team:'reza',logo:'...'},
//      away:{id:11,team:'asdf',logo:'...'},
//      result:'1:1'
//    },    {
//      home:{id:14,team:'a',logo:'...'},
//      away:{id:16,team:'zxcv',logo:'...'},
//      result:'1:1'
//    },    {
//      home:{id:1,team:'ahmad',logo:'...'},
//      away:{id:6,team:'sadegh',logo:'...'},
//      result:'1:1'
//    },    {
//      home:{id:9,team:'reza',logo:'...'},
//      away:{id:16,team:'zxcv',logo:'...'},
//      result:'1:1'
//    },    {
//      home:{id:1,team:'ahmad',logo:'...'},
//      away:{id:16,team:'zxcv',logo:'...'},
//      result:'1:1'
//    }
//  ];
//  fc.fillTree.call($('.tree-text'),arr.reverse())
//});