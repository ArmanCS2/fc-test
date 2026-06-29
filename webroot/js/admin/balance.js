// Encoding: UTF-8
var fc= fc || {};

var income={
  coin:0,
  diamond:0,
  rd:0
};
var howFull={
  value:1,
  cbs:{},
  addCallBack: function(type,cb){
    this.cbs[type]=cb;
  },
  changeValue:function(newVal){
    this.value = parseInt(newVal)/100.0;
    for(var i in this.cbs){
      if(this.cbs.hasOwnProperty(i)){
        this.cbs[i].call(null,this.value);
      }
    }
  }
};
var beautyPrice = function(price){
  var res='';
  while(price>=1000){
    var temp = (price%1000)+'';
    while(temp.length<3){
      temp='0'+temp;
    }
    res = ','+temp+res;
    price=Math.floor(price/1000);
  }
  res = price+res;
  return res;
};

var getByLevel=function(type,id,level){
  //console.log(id[0].toUpperCase()+id.slice(1));
  for(var i=0;i<fc.response.data[type][id].length;i++){
    if(id=='stadia'){
      if(fc.response.data[type][id][i]["stadia"]['level']==level){
        return i;
      }
    }else{
      if(fc.response.data[type][id][i][id[0].toUpperCase()+id.slice(1)]['level']==level){
        return i;
      }
    }
  }
};
var getByLevelAndId= function(id,s_id,level){
  var key=id[0].toUpperCase()+id.slice(1);
  var type='userBuildings';
  for(var i=0;i<fc.response.data[type][id].length;i++){
    if(fc.response.data[type][id][i][key]['level']==level &&
        fc.response.data[type][id][i][key]['stadium_id']==s_id){
      return i;
    }
  }
};
fc.changeDiv=function(type,id){
  var level = $('#'+id +' select').val();
  var data=null;

  if(type=='building-container'){
    if(level =='nothing') {
      data ={};
    }else if(level.indexOf('-')!=-1){
      var parts = level.split('-');
      data = fc.response.data['userBuildings'][id][getByLevelAndId(id,buildings.build['stadia']['id'],parts[1])][id[0].toUpperCase()+id.slice(1)];
      console.log(data);
    }else if(id=='stadia'){
      data = fc.response.data['userBuildings'][id][getByLevel('userBuildings',id,level)]['stadia'];
    }else{
      data = fc.response.data['userBuildings'][id][getByLevel('userBuildings',id,level)][id[0].toUpperCase()+id.slice(1)];
    }
    buildings.addBuilding(id,data);
  }else if(type=='staff-container'){
    if(level =='nothing') {
      data ={};
    }else {
      data = fc.response.data['userStaff'][id][getByLevel('userStaff', id, level)][id[0].toUpperCase() + id.slice(1)];
    }

    staffs.addStaff(id,data);
  }else{
    data = fc.response.data['userPlayer'][parseInt(id)]['Userplayer'];

    data['salary']=$('#'+id +' input').val()*14;
    players.addPlayer(id,data);
  }
};
fc.removePlayer = function(id){
  players.removePlayer(parseInt(id));
};
fc.addPlayer = function(){
  fc.response.data['userPlayer'].push(fc.response.data['userPlayer'][0]);
  var ind = fc.response.data['userPlayer'].length-1;
  players.addPlayer(ind,fc.response.data['userPlayer'][ind]['Userplayer']);
};
const row='<div class="row" id="{id}">'+
    '<div class="col-xs-3 col-table ">{name}</div>'+
    '<div class="col-xs-1 col-table level"><select style="width: 100%" onchange="fc.changeDiv(\'{type}\',\'{id}\')">{level}</select></div>'+
    '<div class="col-xs-2 col-table maintain">{maintain}</div>'+
    '<div class="col-xs-2 col-table income">{income}</div>'+
    '<div class="col-xs-2 col-table ">{loop}</div></div>';

const rowPlayer='<div class="row" id="{id}">'+
    '<div class="col-xs-3 col-table ">{name}</div>'+
    '<div class="col-xs-1 col-table level"><button class="btn btn-default btn-sm" onclick="fc.removePlayer(\'{id}\')">remove</button></div>'+
    '<div class="col-xs-2 col-table maintain"><input type="text" value="{maintain}" onchange="fc.changeDiv(\'{type}\',\'{id}\')"></div>'+
    '<div class="col-xs-2 col-table income">{income}</div>'+
    '<div class="col-xs-2 col-table ">{loop}</div></div>';
const opt = '<option value="{value}">{value}</option>';

var addElementToPage=function(container,type,data,length,s_id){
  var elem = $('#'+type);
  if(elem.length){
    if(parseInt(type)>=0){
      elem.find('.maintain input').val(beautyPrice(Math.round(data.maintain.value)));
    }else{
      if(data==null){
        elem.find('.maintain').html(0);
        elem.find('.income').html(0);
        elem.find('.level select').val('nothing');
      }else {
        if (data.maintain.type) {
          elem.find('.maintain').html(beautyPrice(Math.round(data.maintain.value)) + ' ' + beautyPrice(data.maintain.type));
        }
        if (data.income.type) {
          elem.find('.income').html(beautyPrice(Math.round(data.income.value)) + ' ' + beautyPrice(data.income.type));
        }
      }
    }
  }else{
    var cont='';
    if(type=="trainer"){
      console.log(length);
    }
    if(s_id){
      for (var i = 0; i < length/7; i++) {
        cont += opt.replace(/\{value}/gi, '-' + 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890'.charAt(i));
      }
    }else {
      for (i = 0; i < length; i++) {
        cont += opt.replace(/\{value}/gi, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890'.charAt(i));
      }
    }
    cont += opt.replace(/\{value}/gi, 'nothing');

    if(parseInt(type)>=0){
      elem = rowPlayer.replace(/\{id}/gi, type)
          .replace(/\{name}/gi, type)
          .replace(/\{type}/gi, container)
          .replace(/\{maintain}/gi, Math.round(data.maintain.value))
          .replace(/\{loop}/gi, data.loop+'')
          .replace(/\{income}/gi,'no');
      elem=$(elem);
      $('.'+container).append(elem);
      elem.find('.level input').val( data.level );
    }else{
      elem = row.replace(/\{id}/gi,type)
          .replace(/\{name}/gi,type)
          .replace(/\{type}/gi,container)
          .replace(/\{level}/gi,cont)
          .replace(/\{maintain}/gi,(s_id?0:beautyPrice(Math.round(data.maintain.value)) + ' ' + beautyPrice(data.maintain.type)))
          .replace(/\{loop}/gi,data.loop+'');
      if(data.income.type){
        elem = elem.replace(/\{income}/gi,(s_id?0:beautyPrice(Math.round(data.income.value)) + ' ' + beautyPrice(data.income.type)));
      }else{
        elem = elem.replace(/\{income}/gi,(s_id?0:'no'));
      }
      elem=$(elem);
      $('.'+container).append(elem);
      if(s_id) {
        elem.find('.level select').val('nothing');
      }else{
        elem.find('.level select').val(data.level);
      }
    }
  }
};
var buildings={
  build:{},
  addBuilding:function(type,building,length){
    if(!length){
      var coinPrice = (parseInt(building['fee_coin']) || 0);
      var diamondPrice = (parseInt(building['fee_diamond']) || 0);
      var rndPrice = (parseInt(building['rnd']) || 0);
      if(income.coin<coinPrice || income.diamond<diamondPrice || income.rd<rndPrice){
        alert("dont have enough resources!!!");
        var value ="nothing";
        if(this.build[type]){
          value = this.build[type].level;
        }
        $('#'+type +' select').val(value);
        return;
      }
      income.coin -= coinPrice;
      income.diamond -= diamondPrice;
      income.rd -= rndPrice;
      for(var i in income){
        if(income.hasOwnProperty(i)){
          $('#'+i).val(beautyPrice(Math.round(income[i])));
        }
      }
    }
    if(!building.id){
      delete this.build[type];
      addElementToPage('building-container',type,null,length,building['stadium_id']);
      return;
    }
    var build = {
      loop: 1,
      income: {
        type: 'coin',
        value: parseInt(building.income) || 0
      },
      maintain: {
        type: building['maintenance_coin'] != '0' ? "coin" : "diamond",
        value: (building['maintenance_coin'] != '0' ? parseInt(building['maintenance_coin']) / 7 : parseInt(building['maintenance_diamond']) / 7) || 0
      },
      level: building.level
    };

    if (type == "rnd") {
      build.income = {
        type: 'rd',
        value: parseInt(building['generate_per_day'])
      };
    } else if (type == "seat") {
      build.income = {
        type: 'coin',
        value: parseInt(building.number) * this.build['stadia']['ticket_price'] * howFull.value
      };
      howFull.addCallBack(type, function (val) {
        build.income.value = parseInt(building.number) * this.build['stadia']['ticket_price'] * val
      }.bind(this));
    } else if (type == "stadia") {
      build.income = {
        type: 'coin',
        value: parseInt(building['capacity']) * parseInt(building['ticket_price'])
      };
      build['ticket_price'] = parseInt(building.ticket_price);
      build['id']=building['id'];
      howFull.addCallBack(type, function (val) {
        build.income.value = parseInt(building['capacity']) * parseInt(building['ticket_price']) * val
      }.bind(this));
      if(this.build['parking']){ delete this.build['parking']; addElementToPage('building-container','parking',null,length,building['stadium_id']);}
      if(this.build['museum']){ delete this.build['museum']; addElementToPage('building-container','museum',null,length,building['stadium_id']);}
      if(this.build['pitchgrass']){ delete this.build['pitchgrass']; addElementToPage('building-container','pitchgrass',null,length,building['stadium_id']); }
      if(this.build['restaurant']){ delete this.build['restaurant']; addElementToPage('building-container','restaurant',null,length,building['stadium_id']); }
      if(this.build['scoreboard']){ delete this.build['scoreboard']; addElementToPage('building-container','scoreboard',null,length,building['stadium_id']); }
      if(this.build['dressing']){ delete this.build['dressing']; addElementToPage('building-container','dressing',null,length,building['stadium_id']); }
      if(this.build['seat']){ delete this.build['seat']; addElementToPage('building-container','seat',null,length,building['stadium_id']); }
    }else if(type=='managebuilding'){
      build.income = {
        type: 'coin',
        value: parseInt(building['produce_coin_per_day'])
      };
    }
    if(!length || length<10) {
      this.build[type] = build;
    }

    addElementToPage('building-container',type,build,length,building['stadium_id']);
  }
};

var staffs={
  stas:{},
  addStaff:function(type,staff,length){
    this.stas[type] = {
      loop: 1,
      maintain: {
        type: staff['fee_coin'] != '0' ? "coin" : "diamond",
        value: (staff['fee_coin'] != '0' ? parseInt(staff['fee_coin'])/7 : parseInt(staff['fee_diamond'])/7) || 0
      },
      income: {},
      level: staff.level
    };
    if(!length){
      //income.coin -= parseInt(staff['fee_coin']);
      //income.diamond -= parseInt(staff['fee_diamond']);
      //for(var i in income){
      //  if(income.hasOwnProperty(i)){
      //    $('#'+i).val(Math.round(income[i]));
      //  }
      //}
    }
    addElementToPage('staff-container',type,this.stas[type],length);
  }
};
var players={
  plays:{},
  addPlayer:function(type,player){
    this.plays[type] = {
      loop: 1,
      maintain: {
        type: 'coin',
        value: parseInt(player['salary'])/7
      },
      income: {},
      level: player.level
    };
    addElementToPage('player-container',type,this.plays[type],length);
  },
  removePlayer:function(id){
    fc.response.data['userPlayer'][id]['Userplayer']={};
    delete this.plays[id];
    $('#'+id).remove();
  }
};
var calculateGameInfo = function(time){
  $('#time').html(time);
  var incom={
    coin:0,
    diamond:0
  };
  var maintain={
    coin:0,
    diamond:0
  };
  for (var i in buildings.build){
    if(!buildings.build.hasOwnProperty(i)){
      continue;
    }
    var building = buildings.build[i];
    if(time % building.loop==0){
      if(building.income.type) {
        income[building.income.type] += building.income.value;
        incom[building.income.type] += building.income.value;
      }
      income[building.maintain.type] -= building.maintain.value;
      maintain[building.maintain.type] += building.maintain.value;
    }
  }
  var elemE = $('#result-1');
  elemE.find('.maintain').html(beautyPrice(Math.round(maintain.coin))+'C + '+beautyPrice(Math.round(maintain.diamond))+'D');
  elemE.find('.income').html(beautyPrice(Math.round(incom.coin))+'C + '+beautyPrice(Math.round(incom.diamond))+'D');
  maintain.coin=0;
  maintain.diamond=0;
  incom.coin=0;
  incom.diamond=0;
  for (i in staffs.stas){
    if(!staffs.stas.hasOwnProperty(i)){
      continue;
    }
    var staff = staffs.stas[i];
    if(time % staff.loop==0 ){
      if(staff.income.type) {
        income[staff.income.type] += staff.income.value;
        incom[staff.income.type] += staff.income.value;
      }
      income[staff.maintain.type] -= staff.maintain.value;
      maintain[staff.maintain.type] += staff.maintain.value;
    }
  }
  elemE = $('#result-2');
  elemE.find('.maintain').html(beautyPrice(Math.round(maintain.coin))+'C + '+beautyPrice(Math.round(maintain.diamond))+'D');
  elemE.find('.income').html(beautyPrice(Math.round(incom.coin))+'C + '+beautyPrice(Math.round(incom.diamond))+'D');
  maintain.coin=0;
  maintain.diamond=0;
  incom.coin=0;
  incom.diamond=0;
  for (i in players.plays){
    if(!players.plays.hasOwnProperty(i)){
      continue;
    }
    var player = players.plays[i];
    if(time % player.loop==0 ){
      if(player.income.type){
        income[player.income.type] += player.income.value;
        incom[player.income.type] += player.income.value;
      }
      income[player.maintain.type] -= player.maintain.value;
      maintain[player.maintain.type] += player.maintain.value;
    }
  }
  elemE = $('#result-3');
  elemE.find('.maintain').html(Math.round(maintain.coin)+'C + '+Math.round(maintain.diamond)+'D');
  elemE.find('.income').html(Math.round(incom.coin)+'C + '+Math.round(incom.diamond)+'D');
  income.diamond = income.diamond+parseInt($('#sponserAmount').val());
  for(i in income){
    if(income.hasOwnProperty(i)){
      $('#'+i).val(beautyPrice(Math.round(income[i])));
    }
  }
};


function addNoSTaff(type){

    var typeLowerCase= type.toLowerCase();
    var noStaff = jQuery.extend(true, {}, fc.response.data.userStaff[typeLowerCase][0]);
    noStaff[type].fee_coin='0';
    noStaff[type].level='H';
    fc.response.data.userStaff[typeLowerCase].push(noStaff);
}

$(function(){
  $('#howFull').change(function(){
    howFull.changeValue($(this).val());
  });
  for(var i in income){
    if(income.hasOwnProperty(i)){
      var elem = $('#'+i);
      elem.val('');
      elem.change(function(i){
        income[i]=parseInt($(this).val().replace(/,/gi,''));
      }.bind(elem,i));
    }
  }
  for(i in fc.response.data['userBuildings']){
    if(!fc.response.data['userBuildings'].hasOwnProperty(i)){
      continue;
    }
    var buildArr = fc.response.data['userBuildings'][i];
    var key = i.charAt(0).toUpperCase() + i.slice(1);
    if(i=='stadia'){
      buildings.addBuilding(i,buildArr[0][i],buildArr.length);
    }else{
      buildings.addBuilding(i,buildArr[0][key],buildArr.length);
    }
  }
  for(i in fc.response.data['userStaff']){
    if(!fc.response.data['userStaff'].hasOwnProperty(i)){
      continue;
    }
    var staffArr = fc.response.data['userStaff'][i];

      //staffArr.unshift(staffArr[0]);


      key = i.charAt(0).toUpperCase() + i.slice(1);     //staff type

      staffs.addStaff(i,staffArr[0][key],staffArr.length);
  }
  for(i=0;i<fc.response.data['userPlayer'].length;i++){
    players.addPlayer(i,fc.response.data['userPlayer'][i]['Userplayer']);
  }
  var day=0;
  $('#nextDay').click(function(){
    day++;
    calculateGameInfo(day);
  });
});