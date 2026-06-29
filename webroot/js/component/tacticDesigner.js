// Encoding: UTF-8

tacticManager = {};
tacticManager.variable = {};
tacticManager.variable.typeLimt = {
  'GK': {min: 1, max: 1,num:0},
  'DEF': {min: 3, max: 5,num:0},
  'MID': {min: 3, max: 5,num:0},
  'ATT': {min: 1, max: 3,num:0},
  total: {num:0}
};
tacticManager.variable.subs ={
  isInGame : false,
  remainingSub : 3,
  playerWentToBench : [],
  playerWentToGame : [],
  hasMoved: false
};
tacticManager.constants = {};
tacticManager.constants.strategies = {
  default: {
    plsupport_min: 0,
    plsupport_max: 20,
    suprange_min: 0,
    suprange_max: 20,
    pressing_min: 0,
    pressing_max: 20,
    defline_min: 0,
    defline_max: 20,
    attdef_min: 0,
    attdef_max: 20,
    text: lang.custom
  },
  corner: {
    plsupport_min: 14,
    plsupport_max: 18,
    suprange_min: 11,
    suprange_max: 15,
    pressing_min: 8,
    pressing_max: 12,
    defline_min: 5,
    defline_max: 9,
    attdef_min: 0,
    attdef_max: 20,
    text: lang.sideAttack
  },
  inside: {
    plsupport_min: 16,
    plsupport_max: 20,
    suprange_min: 10,
    suprange_max: 14,
    pressing_min: 12,
    pressing_max: 16,
    defline_min: 10,
    defline_max: 14,
    attdef_min: 0,
    attdef_max: 20,
    text: lang.depthAttack
  },
  counter: {
    plsupport_min: 16,
    plsupport_max: 20,
    suprange_min: 8,
    suprange_max: 12,
    pressing_min: 14,
    pressing_max: 18,
    defline_min: 14,
    defline_max: 18,
    attdef_min: 0,
    attdef_max: 20,
    text: lang.counterAttack
  },
  longball: {
    plsupport_min: 14,
    plsupport_max: 18,
    suprange_min: 13,
    suprange_max: 17,
    pressing_min: 6,
    pressing_max: 10,
    defline_min: 1,
    defline_max: 5,
    attdef_min: 0,
    attdef_max: 20,
    text: lang.longPass
  }
};

tacticManager.constants._playersMap = [
  [null, null, 'GK', null, null],
  ['LB', 'CB', 'CB', 'CB', 'RB'],
  ['LB', 'CB', 'CB', 'CB', 'RB'],
  ['LB', 'DMF', 'DMF', 'DMF', 'RB'],
  ['LWF', 'CMF', 'CMF', 'CMF', 'RWF'],
  ['LWF', 'AMF', 'AMF', 'AMF', 'RWF'],
  ['LWF', 'CF', 'CF', 'CF', 'RWF'],
  ['LWF', 'CF', 'CF', 'CF', 'RWF']
];

tacticManager.constants.pitchRowType = [
  'GK',
  'DEF',
  'DEF',
  'MID',
  'MID',
  'MID',
  'ATT',
  'ATT'
];

tacticManager.constants._formationPosition = {
  '4-4-2': {
    'x1': [3],
    'x2': [2, 4],
    'x3': [1, 5],
    'x4': null,
    'x5': [2, 4],
    'x6': [1, 5],
    'x7': null,
    'x8': [2, 4]
  },
  '4-2-3-1': {
    'x1': [3],
    'x2': [2, 4],
    'x3': [1, 5],
    'x4': [2, 4],
    'x5': [1, 5],
    'x6': [3],
    'x7': null,
    'x8': [3]
  },
  '4-3-2-1': {
    'x1': [3],
    'x2': [2, 4],
    'x3': [1, 5],
    'x4': [3],
    'x5': [2, 4],
    'x6': null,
    'x7': [1, 5],
    'x8': [3]
  },
  '4-3-3': {
    'x1': [3],
    'x2': [2, 4],
    'x3': [1, 5],
    'x4': [3],
    'x5': [2, 4],
    'x6': null,
    'x7': [2, 4],
    'x8': [3]
  },
  '3-1-4-2': {
    'x1': [3],
    'x2': [2, 3, 4],
    'x3': null,
    'x4': [3],
    'x5': [1, 5],
    'x6': [2, 4],
    'x7': null,
    'x8': [2, 4]
  },
  '3-2-3-2': {
    'x1': [3],
    'x2': [2, 3, 4],
    'x3': null,
    'x4': [2, 4],
    'x5': [1, 5],
    'x6': [3],
    'x7': null,
    'x8': [2, 4]
  },
  '3-2-2-3': {
    'x1': [3],
    'x2': [2, 3, 4],
    'x3': null,
    'x4': [2, 4],
    'x5': null,
    'x6': [1, 5],
    'x7': [2, 4],
    'x8': [3]
  },
  '5-2-2-1': {
    'x1': [3],
    'x2': [2, 3, 4],
    'x3': [1, 5],
    'x4': [2, 4],
    'x5': null,
    'x6': [1, 5],
    'x7': null,
    'x8': [3]
  }
};

tacticManager.getPosition = function (pitchXIndex) {
  return tacticManager.constants.pitchRowType[pitchXIndex];
};


tacticManager.getPlayerByPosition = function (inPlayers, x, y) {
  for (var i=0;i<inPlayers.length;i++) {
    if (inPlayers[i]['placex'] == x && inPlayers[i]['placey'] == y) {
      return inPlayers[i];
    }
  }

  return false;
};
tacticManager.getTutrialSub = function (inPlayers) {
  for (var i=0;i<inPlayers.length;i++) {
    if (inPlayers[i]['position'] == 'MID' && inPlayers[i]['location'] == 'bench') {
      return inPlayers[i];
    }
  }

  return false;
};
tacticManager.getPlayerById = function (id) {
  for (var i=0;i<fc.response.data['Userplayer'].length;i++) {
    var item = fc.response.data['Userplayer'][i];
    if (item.id == id) {
      return item;
    }
  }

  return false;
};

tacticManager.getPlayerByShooterType = function (inPlayers, strategy) {
  var psh = fc.response.data['Teamstrategy'][strategy];
  for (var i=0;i<inPlayers.length;i++) {
    if (inPlayers[i]['id'] == psh) {
      return inPlayers[i];
    }
  }
  return false;
};

createPlayerElement = function(player,isDraggable){
  var p='';
  p += '<div class="player position-'+player['position']+'" data-player-status="'+player['location']+'" data-player-id="' + player.id + '">';
  p += '<div class="player-number">'+player['shirtnumber']+'</div>';
  p += '<div class="player-form">'+'<img src="'+fc.address+'img/template/fcicons/playerInfo/form'+player.form+'.png">'+'</div>';
  p += '<div class="overlay"></div>';
  if(player['iscaptain']==true) {
    p += '<div class="icon-20 capitan-icon" style="position:absolute; left: 0;bottom:0">' + '</div>';
  }
  if(player.subbed){
    p += '<div class="icon-20 subbed-icon" style="position:absolute; right: 0;top:0">' + '</div></div>';
    p = $(p);
    p.addClass('grayscale ');
    return p[0].outerHTML;
  }
  p += '</div>';
  if(isDraggable){
    p = $(p);
    p.draggable({
      helper: tacticManager.playerDragHelper,
      cursorAt: {top: 26, left: 27},
      containment: '.pitch',
      appendTo: "body",
      start: function(){
        $('#pitch').addClass('dragging');
      },stop: function(){
        $('#pitch').removeClass('dragging');
      }
    });
    p.click(function(id){
      console.log("in click "+id);
      if(tacticManager.highlight) {
        tacticManager.highlight(id);
      }
    }.bind(null,player['id']));
  }
  return p;
};

tacticManager.drawPlayGround = function (elem, inPlayers) {
  elem.html('');
  tacticManager.variable.typeLimt = {
    'GK': {min: 1, max: 1,num:0},
    'DEF': {min: 3, max: 5,num:0},
    'MID': {min: 3, max: 5,num:0},
    'ATT': {min: 1, max: 3,num:0},
    'total': {num:0}
  };
  for (var i=0;i<tacticManager.constants._playersMap.length;i++) {
    var placeX = parseInt(i) + 1;
    var row = $('<div class="row draggable-players play-pos" data-row-type="' + tacticManager.constants.pitchRowType[i] + '"></div>');

    for (var j=0;j<tacticManager.constants._playersMap[i].length;j++) {
      var placeY = parseInt(j) + 1;
      var positionRowType = tacticManager.getPosition(i);

      var player = tacticManager.getPlayerByPosition(inPlayers, placeX, placeY);

      var posType = tacticManager.constants._playersMap[i][j] || 'empty';
      var col='';
      if(positionRowType=='GK' && placeY!=3){
        col = '<div class="col pitch-player-container gk-empty" data-pos-x="' + placeX + '" data-pos-y="' + placeY + '" data-pos-row-type="' + positionRowType + '" data-pitch-col-type="' + posType + '">';
      }else{
        col = '<div class="col pitch-player-container '+positionRowType+'" data-pos-x="' + placeX + '" data-pos-y="' + placeY + '" data-pos-row-type="' + positionRowType + '" data-pitch-col-type="' + posType + '">';
      }
      if (player) {
        tacticManager.variable.typeLimt[positionRowType].num++;
        tacticManager.variable.typeLimt.total.num++;
        col += createPlayerElement(player);
      }
      col += '</div>';
      col = $(col);
      col.appendTo(row);
    }
    row.appendTo(elem);
  }
};

tacticManager.drawPitch = function (container, players,hideKicker,isInGame) {
  //check container is dom or jquery element
  tacticManager.variable.subs.isInGame = isInGame;
  fc.response.data['Userplayer']=players;
  if (container.nodeType) { // Was a DOM node
    container = $(container);
  } else if (!container.jquery) { // Was a jQuery object
    throw "container must be a dom or jquery element";
  }
  container.html('');
  //find and separate in players
  var inPlayers = [];
  var benchPlayers = [];
  for (var i=0;i<players.length;i++) {
    if (players[i]['location'] == 'in') {
      inPlayers.push(players[i]);
    } else if (players[i]['location'] == 'bench') {
      benchPlayers.push(players[i]);
    }
  }
  var pg = $('<div>',
      {id:"playground","class":"playground clearfix",
        'data-intro':lang.tacticTutStep2,
        'data-position':"right",
        'data-step':"2",
        'data-pres':"tactic"});
  tacticManager.drawPlayGround(pg, inPlayers);
  pg.appendTo(container);


  //subs position
  var row = $('<div>',{"class":"sub-pos draggable-players clearfix",
    'data-intro':lang.tacticTutStep3,
    'data-position':"right",
    'data-step':"3",
    'data-pres':"tactic"});
  for (i = 0; i < 7; i++) {
    var col = '<div class="col player-empty" data-pitch-col-type="sub" data-pos-x="'+i+'">';
    if (benchPlayers[i]) {
      col += createPlayerElement(benchPlayers[i]);
    }
    col += '</div>';

    col = $(col);
    col.appendTo(row);
  }

  col = '<div class="sub-title">ذخیره ها</div>';
  col = $(col);
  col.appendTo(row);
  row.appendTo(container);

  //shooter position
  var shooterPos = ['ATT', 'PK', 'SFK', 'LFK', 'LC', 'RC'];
  var shooterPosTitle = [lang.ATTDEFplayer, lang.penaltyTaker, lang.freeKick, lang.foulKick, lang.leftCorner, lang.rightCorner];

  $('<div class="shooter-pos-container clearfix" data-intro="'+lang.tacticTutStep4+'"' +
      ' data-position="right" data-step="4" data-pres="tactic">' +
      '<div style="float: left;width: 350px;"><div class="shooter-pos row-drop"></div><div class="shooter-pos-title"></div></div>' +
      '<div class="shooter-title">'+lang.freeKickTakers+'</div></div>').appendTo(container);
  var row1 = container.find('.shooter-pos');
  var row2 = container.find('.shooter-pos-title');
  if(!hideKicker) {
    for (i = 0; i < shooterPos.length; i++) {
      col = '<div class="col" data-pitch-col-type="shooter" data-kick-type="' + shooterPos[i] + '">';
      var player = tacticManager.getPlayerByShooterType(inPlayers, shooterPos[i]);
      if (player) {
        col += createPlayerElement(player);
      }
      col += '</div>';

      col = $(col);
      col.addClass('player-empty');

      var col2 = $('<div class="colll">' + shooterPosTitle[i] + '</div>');
      col.appendTo(row1);
      col2.appendTo(row2);
    }
  }else{
    container.find('.shooter-pos-container').hide();
  }

  $('.draggable-players .player').click(function () {
    var id = $(this).attr('data-player-id');
    if(tacticManager.highlight) {
      tacticManager.highlight(id);
    }
  });
  if(fc.response.data['Teamstrategy']) {
    tacticManager.drawArrow();
  }
  return container;
};
tacticManager.drawArrow = function(){
  var container = $('#pitch');
  if(!$('.arrow').length){
    container.append('<div class="arrow arrow-top"></div><div class="arrow arrow-mid"></div><div class="arrow arrow-bot"></div>')
  }
  var val = parseInt(fc.response.data['Teamstrategy']['attdef']);
  $('.arrow-mid').width(200+150*(val)/20);
  $('.arrow-top').width(150+150*(val)/20);
  $('.arrow-bot').width(150+150*(val)/20);
};
/**
 * change position of player based on formation
 * @param players
 * @param formation
 */
tacticManager.drawPitchByFormation = function (players, formation) {
  //find and separate in players
  var inPlayers = [];
  for (var i=0;i<players.length;i++) {
    if (players[i]['location'] == 'in') {
      inPlayers.push(players[i]);
    }
  }
  //sort in player
  inPlayers.sort(function (a, b) {
    if (a.position == b.position) return 0;
    if (a.position == 'GK' && b.position == 'DEF') return -1;
    if (a.position == 'GK' && b.position == 'MID') return -1;
    if (a.position == 'GK' && b.position == 'ATT') return -1;
    if (a.position == 'DEF' && b.position == 'MID') return -1;
    if (a.position == 'DEF' && b.position == 'ATT') return -1;
    if (a.position == 'MID' && b.position == 'ATT') return -1;

    if (b.position == 'GK' && a.position == 'DEF') return 1;
    if (b.position == 'GK' && a.position == 'MID') return 1;
    if (b.position == 'GK' && a.position == 'ATT') return 1;
    if (b.position == 'DEF' && a.position == 'MID') return 1;
    if (b.position == 'DEF' && a.position == 'ATT') return 1;
    if (b.position == 'MID' && a.position == 'ATT') return 1;

    else return -1;
  });

  var formationStructure = tacticManager.constants._formationPosition[formation];
  var g = 0;
  for (i=0;i<tacticManager.constants._playersMap.length;i++) {
    var placeX = parseInt(i) + 1;
    var x = 'x' + placeX;

    for (var j=0;j<tacticManager.constants._playersMap[i].length;j++) {
      var placeY = parseInt(j) + 1;
      var approvedCol = formationStructure[x];

      if (approvedCol && ($.inArray(placeY, approvedCol) != -1)) {
        inPlayers[g]['placex'] = placeX;
        inPlayers[g]['placey'] = placeY;
        g++;
      }
    }
  }
  tacticManager.drawPlayGround($('#playground'), inPlayers);

  $('.playground .draggable-players .player').click(function(){
    var id = $(this).attr('data-player-id');
    if(tacticManager.highlight) {
      tacticManager.highlight(id);
    }
  });
};

/**
 *
 * @param event
 * @returns {string}
 */
tacticManager.dragHelper = function (event) {
  var selectedRow = event.currentTarget;
  var playerId = $(selectedRow).attr('id');

  return '<div style="width: 30px; height: 30px; background-color: red;">' + playerId + '</div>';
};
tacticManager.playerDragHelper = function (event) {
  var selectedRow = event.currentTarget;
  var playerId = $(selectedRow).attr('data-player-id');
  var p = $(createPlayerElement(tacticManager.getPlayerById(playerId)));
  p.css('z-index',100000000);
  return p;
};

tacticManager.sendPlayerToCol = function(id,col,iscaptain){
  $.each(fc.response.data['Userplayer'],function(i,d){
    if(d.id==id){
      tacticManager.variable.subs.hasMoved = true;
      fc.response.data['Userplayer'][i].placex=col.attr('data-pos-x');
      fc.response.data['Userplayer'][i].placey=col.attr('data-pos-y');
      fc.response.data['Userplayer'][i].location='in';
      $('.playground .player[data-player-id=' + id + ']').remove();
      if(iscaptain){
        fc.response.data['Userplayer'][i].iscaptain=1;
      }
      if(fc.updateTable) {
        fc.updateTable(fc.response.data['Userplayer'][i]);
      }
      col.html('');
      col.append(createPlayerElement(tacticManager.getPlayerById(id),true));
    }
  });
};
tacticManager.addPlayerkicker = function(id,col){
  $.each(fc.response.data['Userplayer'],function(i,d){
    var colType = col.attr('data-kick-type');
    if(d.id==id ){
      if(d.location!="in"){
        fc.inform({message:lang.onlyInPlayersError});
        return;
      }
      if(colType=='ATT' && d.position!='DEF'){
        fc.inform({message:lang.onlyDefPlayerError});
        return;
      }
      fc.response.data['Teamstrategy'][col.attr('data-kick-type')]=id;
      col.html('');
      col.append(createPlayerElement(d,false));
    }
  });
};

tacticManager.checkConstraint=function(moverPlayerId, sourceCol, targetCol){
  var sourceType = null;
  var targetType = null;
  var temp = $.extend(true,{},tacticManager.variable.typeLimt);
  var fromOut=false;
  if(sourceCol) {
    sourceType = sourceCol.attr('data-pos-row-type');
    if(!temp[sourceType]){
      return false;
    }
    temp[sourceType].num--;
    temp.total.num--;
  }else{
    fromOut=true;
  }
  if(targetCol){
    targetType = targetCol.attr('data-pos-row-type');
    if(!temp[targetType]){
      return false;
    }
    temp[targetType].num++;
    temp.total.num++;
  }
  if(temp.total.num>11){
    fc.inform({message:lang.morePlayerInGameError});
    return false;
  }else if(temp.total.num<11 && fromOut){
    tacticManager.variable.typeLimt=temp;
    return true;
  }
  for(var i in temp) {
    var item = temp[i];
    if (item.num<item.min){
      fc.inform({message:lang.minPlayerInGameError.replace(/\{0}/,i).replace(/\{1}/,item.min)});
      return false;
    }else if(item.num>item.max){
      fc.inform({message:lang.minPlayerInGameError.replace(/\{0}/,i).replace(/\{1}/,item.max)});
      return false;
    }
  }
  tacticManager.variable.typeLimt=temp;
  return true;
};
tacticManager.sendPlayerToBench=function(pID,col,w){
  for (var i in fc.response.data['Userplayer']){
    var d=fc.response.data['Userplayer'][i];
    if(d.id==pID){
      var isCapitan=0;
      var tt = $('.shooter-pos .player[data-player-id=' + pID + ']');
      if(tt) {
        fc.response.data['Teamstrategy'][tt.parent().attr('data-kick-type')]='';
        tt.remove();
      }
      $('.playground .player[data-player-id=' + pID + ']').remove();
      fc.response.data['Userplayer'][i]['location']=w || 'bench';

      if(parseInt(fc.response.data['Userplayer'][i]['iscaptain'])===1){
        fc.response.data['Userplayer'][i]['iscaptain']=0;
        isCapitan=1;
      }
      if(fc.updateTable){
        fc.updateTable(fc.response.data['Userplayer'][i]);
      }
      if(col.length) {
        col.html('');
        col.append(createPlayerElement(tacticManager.getPlayerById(pID), true));
      }
      return isCapitan;
    }
  }
};
tacticManager.playerCanPlay = function(pID){
  var res = false;
  $.each(fc.response.data['Userplayer'],function(i,d) {
    if (d.id == pID) {
      res = (parseInt(d['injury'])==0 && d['suspended']==false);
    }
  });
  if(res==false){
    fc.inform({message:lang.thisPlayerCantPlay});
  }
  return res;
};
tacticManager.addDroppableToCol = function () {
  //add droppable to pitch
  $('.col').droppable({
    hoverClass: "drop-hover",
    drop: function (event, ui) {
      var mover = $(ui.draggable);
      var moverPlayerId = mover.attr('data-player-id');
      var sourceCol = $(ui.draggable).parent();
      var targetCol = $(this);
      var pID = null;
      var hasSwaped = false;
      if (mover.prop('tagName') == 'TR') {
        sourceCol = $('.pitch .player[data-player-id=' + moverPlayerId + ']');
        sourceCol = sourceCol.parent();
      }

      if(targetCol.parent().hasClass('play-pos')){  // endakhte to zamin.
        if (targetCol.attr('data-pitch-col-type') == 'empty') {
          return;
        }
        if(mover.attr('data-player-status') == 'in'){
          if(targetCol.find('.player').length){  // substitute player.
            pID = targetCol.find('.player').attr('data-player-id');
            tacticManager.sendPlayerToCol(pID,sourceCol);
            tacticManager.sendPlayerToCol(moverPlayerId,targetCol);
          }else{
            if(tacticManager.checkConstraint(moverPlayerId,sourceCol, targetCol)){
              tacticManager.sendPlayerToCol(moverPlayerId,targetCol);
            }
          }
        }else if(mover.attr('data-player-status') == 'bench'){
          if(!tacticManager.playerCanPlay(moverPlayerId)){
            return;
          }
          if(targetCol.find('.player').length){
            pID = targetCol.find('.player').attr('data-player-id');
            if(tacticManager.canSub(moverPlayerId,pID)) {  // first is bench sec is in
              var isC = tacticManager.sendPlayerToBench(pID, sourceCol);
              tacticManager.sendPlayerToCol(moverPlayerId, targetCol, isC);
              hasSwaped = true;
              if (tacticManager.highlight) {
                tacticManager.highlight(moverPlayerId);
              }
            }
          }else {
            if(tacticManager.checkConstraint(moverPlayerId,false, targetCol)){
              tacticManager.sendPlayerToCol(moverPlayerId,targetCol);
              sourceCol.html('');
            }
          }
        }else{
          if(!tacticManager.playerCanPlay(moverPlayerId)){
            return;
          }
          if(targetCol.find('.player').length){
            pID = targetCol.find('.player').attr('data-player-id');
            isC = tacticManager.sendPlayerToBench(pID,sourceCol,'out');
            tacticManager.sendPlayerToCol(moverPlayerId,targetCol,isC);
          }else {
            if(tacticManager.checkConstraint(moverPlayerId,false, targetCol)){
              tacticManager.sendPlayerToCol(moverPlayerId,targetCol);
            }
          }
        }

      }else if(targetCol.parent().hasClass('sub-pos')){
        if(mover.attr('data-player-status') == 'in'){
          if(targetCol.find('.player').length){
            pID = targetCol.find('.player').attr('data-player-id');
            if(tacticManager.canSub(pID,moverPlayerId)) {
              isC = tacticManager.sendPlayerToBench(moverPlayerId, targetCol);
              tacticManager.sendPlayerToCol(pID, sourceCol, isC);
              hasSwaped = true;
            }
          }else{
            fc.inform({message:lang.playerCantBeLess});
          }
        }else if(mover.attr('data-player-status') == 'bench'){
          return;
        }else{
          if(!tacticManager.playerCanPlay(moverPlayerId)){
            return;
          }
          if(targetCol.find('.player').length){
            pID = targetCol.find('.player').attr('data-player-id');
            tacticManager.sendPlayerToBench(moverPlayerId,targetCol);
            tacticManager.sendPlayerToBench(pID,sourceCol,'out');
          }else{
            tacticManager.sendPlayerToBench(moverPlayerId,targetCol);
          }
        }
      }else{
        tacticManager.addPlayerkicker(moverPlayerId,targetCol);
      }
      //tacticManager.highlight();
      tacticManager.selectTactic();
      var elem = document.getElementById('autoSave');
      if((elem && elem.checked) || (Tut.hasQuest('toturial'))) {
        tacticManager.save(hasSwaped);
      }
    }
  });
};
tacticManager.canSub = function(benchPID,inPID){
  if(!tacticManager.variable.subs.isInGame){
    return true
  }
  var tt = tacticManager.variable.subs.playerWentToGame.indexOf(inPID);
  if(tt!=-1){
    tacticManager.variable.subs.playerWentToGame.splice(tt,1);
  }else{
    tacticManager.variable.subs.playerWentToBench.push(inPID);
  }
  if(tacticManager.variable.subs.playerWentToGame.length<=tacticManager.variable.subs.remainingSub) {
    tt = tacticManager.variable.subs.playerWentToBench.indexOf(benchPID);
    if (tt != -1) {
      tacticManager.variable.subs.playerWentToBench.splice(tt, 1);
    } else {
      tacticManager.variable.subs.playerWentToGame.push(benchPID);
    }
    return true;
  }
  fc.inform({status:lang.alert,message:lang.notMoreThanThreeChange});
  return false;
};
tacticManager.selectTactic = function(){
  var players = $('#playground').find('.row > .col > .player');
  var position={
    'x1': null,
    'x2': null,
    'x3': null,
    'x4': null,
    'x5': null,
    'x6': null,
    'x7': null,
    'x8': null
  };
  players.each(function(index,item){
    var p = $(item).parent();
    var y = p.attr('data-pos-y');
    var x = p.attr('data-pos-x');
    if(!position['x'+x]){
      position['x'+x]=[];
    }
    position['x'+x].push(parseInt(y));
  });
  var form = null;
  //console.log(position);
  for(var i in tacticManager.constants._formationPosition){
    if(!tacticManager.constants._formationPosition.hasOwnProperty(i)){
      continue;
    }
    var item = tacticManager.constants._formationPosition[i];
    var is_same=true;
    for(var j in item){
      if(!item.hasOwnProperty(j)){
        continue;
      }
      if(item[j]==null || position[j]==null){
        //console.log(i+" null "+j);
        is_same= (item[j]==position[j]);
      }else{
        is_same = (item[j].length == position[j].length) && item[j].every(function(element, ind) {
              return element === position[j][ind];
            });
      }

      if(is_same==false){
        break;
      }
    }
    if(is_same==true){
      form = i;
      break;
    }
  }
  var selectElem = $('#formation-selector-select');
  selectElem.val(form || 'custom');
  selectElem.selectmenu('refresh',true);
};

tacticManager.addDraggableToPlayer = function (onlyPitch) {
  var elem = $('.draggable-players .player').not('.grayscale');
  if(onlyPitch){
    elem = $('.sub-pos.draggable-players .player').not('.grayscale');
  }
  elem.draggable({
    helper: tacticManager.playerDragHelper,
    cursorAt: {top: 26, left: 27},
    containment: '.pitch',
    appendTo: "body",
    start: function(){
      $('#pitch').addClass('dragging');
      var id = $(this).attr('data-player-id');
      if(tacticManager.highlight) {
        tacticManager.highlight(id);
      }
    },stop: function(){
      $('#pitch').removeClass('dragging');
    }
  });
};

//startegy range slide creator
tacticManager.createStrategyRanges = function (strategyValues) {
  var strategyObj = tacticManager.constants.strategies[strategyValues.strategy];
  var ranges = {
    'plsupport': {text: lang.supportValue},
    'suprange': {text: lang.supportRange},
    'pressing': {text: lang.pressValue},
    'defline': {text: lang.deffendLine},
    'attdef': {text: [lang.attacker,lang.defender]}
  };
  var elem = $('#strategy');
  elem.html(' ');

  for (var i in ranges) {
    if(!ranges.hasOwnProperty(i)){
      continue;
    }
    var range = ranges[i];
    var min = strategyObj[i + '_min'];
    var max = strategyObj[i + '_max'];
    var rangeElement='';
    if(i=='attdef'){
      rangeElement += '<span>' + range['text'][0] + '</span>';
      rangeElement += '<input id="' + i + '-' + strategyValues.strategy + '" />';
      rangeElement += '<span>' + range['text'][1] + '</span>';
    }else{
      rangeElement += '<h4>' + range['text'] + '</h4>';
      rangeElement += '<input id="' + i + '-' + strategyValues.strategy + '" />';
    }

    $('<div class="clearfix slider-row-container">' + rangeElement + '</div>').appendTo(elem);
    $('#' + i + '-' + strategyValues.strategy).FCRange({
      min: 0,
      max: 20,
      init: parseInt(strategyValues[i] || Math.floor((min + max) / 2)),
      from_min: min,
      from_max: max,
      onChange: function(isAtt){
        var elem = document.getElementById('autoSave');
        if(isAtt){
          setTimeout(function(){
            fc.response.data['Teamstrategy']['attdef'] = $('#attdef-default').val();
            tacticManager.drawArrow();
          },0);
        }
        if(elem && elem.checked) {
          tacticManager.save();
        }
      }.bind(null,i=='attdef')
    });
  }
};