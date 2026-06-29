var mapHelper = function (container, content, buildings,backImage) {
  var context = content.getContext("2d");
  var building_list = [];

  var getInfoByLevelName = function (name, level, levelName) {
    var result = {};
    switch (name) {
      case "Transport":
        result = [{
          image: fc.PRE + "map/building/airport/" + level + "/airport"+level+".jpg",
          mask: fc.PRE + "map/building/airport/" + level + "/airport"+level+".png",
          x: 2697,
          y: 0,
          w: 1773,
          h: 984,
          hintPos:"top",
          info:{name:lang.airplaneBuilding,level:levelName},
          //center:
          outline: [{x:3287,y:523},{x:3340,y:451},{x:3498,y:458},{x:3699,y:709},{x:3656,y:733}]
        },{
          image: fc.PRE + "map/building/terminal/" + level + "/terminal"+level+".jpg",
          mask: fc.PRE + "map/building/terminal/" + level + "/terminal"+level+".png",
          x: 3081,
          y: 1101,
          w: 1032,
          h: 738,
          hintPos:"top",
          info:{name:lang.terminalBuilding,level:levelName},
          outline: [{x:3341,y:1563},{x:3380,y:1538},{x:3383,y:1456},{x:3752,y:1242},{x:3696,y:1167},
            {x:3776,y:1155},{x:3910,y:1324},{x:3987,y:1370},{x:3463,y:1634}]
        }];
        break;
      case "Hospital":
        result = {
          image: fc.PRE + "map/building/hospital/" + level + "/hospital"+level+".jpg",
          mask: fc.PRE + "map/building/hospital/" + level + "/hospital"+level+".png",
          x: 296,
          y: 1311,
          w: 1254,
          h: 729,
          hintPos:"top",
          info:{name:lang.hospitalBuilding,level:levelName},
          outline: [{x:704,y:1547},{x:877,y:1487},{x:1102,y:1544},{x:1199,y:1623},{x:1199,y:1755},
            {x:964,y:1872},{x:694,y:1830},{x:587,y:1678}]
        };
        break;
      case "Managebuilding":
        result = {
          image: fc.PRE + "map/building/manager/" + level + "/manager"+level+".jpg",
          mask: fc.PRE + "map/building/manager/" + level + "/manager"+level+".png",
          x: 2034,
          y: 816,
          w: 1197,
          h: 654,
          hintPos:"top",
          info:{name:lang.manageBuilding,level:levelName},
          outline: [{x:2340,y:1073},{x:2341,y:992},{x:2411,y:949},{x:2665,y:953},{x:2983,y:1195},
            {x:2979,y:1278},{x:2907,y:1319},{x:2773,y:1320}]
        };
        break;
      case "Rnd":
        result = {
          image: fc.PRE + "map/building/r&d/" + level + "/r&d"+level+".jpg",
          mask: fc.PRE + "map/building/r&d/" + level + "/r&d"+level+".png",
          x: 3476,
          y: 1506,
          w: 796,
          h: 649,
          hintPos:"top",
          info:{name:lang.researchBuilding,level:levelName},
          outline: [{x:3626,y:1845},{x:3867,y:1708},{x:4128,y:1851},{x:3950,y:2014}]
        };
        break;
      case "Transferbuilding":
        result = {
          image: fc.PRE + "map/building/transfer/" + level + "/transfer"+level+".jpg",
          mask: fc.PRE + "map/building/transfer/" + level + "/transfer"+level+".png",
          x: 2525,
          y: 524,
          w: 1176,
          h: 704,
          hintPos:"top",
          info:{name:lang.transferBuilding,level:levelName},
          outline: [{x:2941,y:770},{x:2965,y:759},{x:2967,y:703},{x:3043,y:661},{x:3332,y:820},
            {x:3332,y:891},{x:3387,y:919},{x:3253,y:996},{x:2943,y:817}]
        };
        break;
      case "stadium":
      case "Stadium":
        result = {
          image: fc.PRE + "map/building/stadium/" + level + "/stadium"+level+".jpg",
          mask: fc.PRE + "map/building/stadium/" + level + "/stadium"+level+".png",
          x: 1542,
          y: 2017,
          w: 2359,
          h: 1107,
          hintPos:"top",
          info:{name:lang.stadiumBuilding,level:levelName},
          outline: [{x:1853,y:2389},{x:2113,y:2300},{x:2420,y:2312},{x:2707,y:2386},{x:2819,y:2633},
            {x:2565,y:2855},{x:2124,y:2879},{x:1806,y:2709},{x:1746,y:2518}]
        };
        break;
      case "Trainingground":
        result = {
          image: fc.PRE + "map/building/exercise area/" + level + "/exercise area"+level+".jpg",
          mask: fc.PRE + "map/building/exercise area/" + level + "/exercise area"+level+".png",
          x: 1439,
          y: 969,
          w: 1367,
          h: 808,
          hintPos:"top",
          info:{name:lang.trainingBuilding,level:levelName},
          outline: [{x:2007,y:1309},{x:2328,y:1503},{x:2444,y:1428},{x:2399,y:1317},{x:2189,y:1193},
            {x:2122,y:1190},{x:2045,y:1235}]
        };
        break;
      case "Youthacademies":
        result = {
          image: fc.PRE + "map/building/Youth Club/" + level + "/Youth Club"+level+".jpg",
          mask: fc.PRE + "map/building/Youth Club/" + level + "/Youth Club"+level+".png",
          x: 2520,
          y: 1564,
          w: 1374,
          h: 688,
          hintPos:"top",
          info:{name:lang.youthBuilding,level:levelName},
          outline: [{x:2772,y:1786},{x:2927,y:1718},{x:2927,y:1660},{x:2970,y:1639},{x:3211,y:1761},
            {x:3262,y:1872},{x:3328,y:2107},{x:3041,y:2172},{x:2733,y:2109},{x:2634,y:1944},{x:2687,y:1844}]
        };
        break;

    }
    return result;
  };

  for (var i in buildings) {
    if (buildings.hasOwnProperty(i) && i != "Userbuilding" && i != "Userstadium") {
      if(!buildings[i]['level'] && i=='Youthacademy'){
        continue;
      }
      var level = buildings[i]['level'];
      var levelId = 'CBA'.indexOf(level)+1;
      var l=getInfoByLevelName(i, levelId, level );
      if(Array.isArray(l)){
        for(var j=0;j< l.length;j++) {
          building_list.push(new Building(l[j], context));
        }
      }else{
        building_list.push(new Building(l, context));
      }
    }else if(buildings.hasOwnProperty(i) && i == "Userstadium"){
      level = buildings[i]['Stadium']['level'];
      levelId = 'GFEDCBA'.indexOf(level)+1;
      l=getInfoByLevelName('stadium', levelId ,level);
      building_list.push(new Building(l, context));
    }
  }

  building_list.push(new Building({
    image: fc.PRE + "map/building/bank/bank.jpg",
    mask: fc.PRE + "map/building/bank/bank.png",
    x: 1257,
    y: 511,
    w: 1044,
    h: 787,
    hintPos:"top",
    info:{name:lang.bankBuilding,level:'A'},
    outline: [{x:1576,y:894},{x:1630,y:860},{x:1608,y:845},{x:1812,y:720},{x:1903,y:773},
      {x:1862,y:801},{x:1938,y:849},{x:1722,y:978}]
  }, context));

  return {
    click: function (pos) {
      console.log(pos);
      for(var i=0;i<building_list.length;i++){
        if (building_list[i].isClickOnMe(pos)){
          console.log(building_list[i].image);
          return;
        }
      }
    },
    getPosition: function(type){
      var inf = getInfoByLevelName(type,'1','A');
      return {
        x:inf.x || inf[0].x,
        y:inf.y || inf[0].y
      };
    },repaint:function(showHint){
      context.drawImage(backImage, 0, 0,backImage.width,backImage.height);
      for(var i=0;i<building_list.length;i++) {
        building_list[i].drawBuilding(context);
      }
      if(showHint){
        for(i=0;i<building_list.length;i++) {
          building_list[i].drawHint(context);
        }
      }
    }
  };
};