// Encoding: UTF-8
var fc=fc||{};
function getRandomInt(min, max) {
  return Math.floor(Math.random() * (max - min)) + min;
}
var FaceDesigner = function(options){
  this.pageAddress = {
    'Head': 5,
    'Nose': 6,
    'Lip': 11,
    'Hairs': 31,
    'Eyes': 9,
    'Eyebrows': 11,
    'Shirt': 10,
    'FacialHair': 17,
    'Glasses': 9,
    'Hat': 5, 'Extra': 5
  };
  this.twoParts={
    "Head1":true,"Head2":true,"Head3":true,"Head4":true,"Head5":true,"Hairs3":true,"Hairs4":true,"Hairs6":true,"Hairs7":true,"Hairs8":true,"Hairs9":true,
    "Hat3":true,"Hat5":true
  };
  this.sets={
    faceParts: {
      'BackHat': {w: 148, h: 123, t: [44.5,44.5], l: 38},
      'BackHair': {w: 171, h: 215, t: [69.5,69.5], l: 51.5},
      'Head': {w: 100, h: 151, t: [0,0], l: 0, part:"Arm"},
      'Lip': {w: 38, h: 20, t: [89,96], l: 50.5},
      'Eyebrows': {w: 71, h: 23, t: [45.5,49.5], l: 50.5, colors:["#000000","#464646","#83630c","#4d260c"]},
      'Eyes': {w: 67, h: 23, t: [53.5,58.5], l: 50, colors:["#4a2910","#363636","#004a80","#005826","#000000"]},
      'Arm': {w: 208, h: 54, t: [258,258], l: 43},
      'Shirt': {w: 217, h: 172, t: [210,210], l: 44, colors:["#ff4700","#ffde00","#fe0a04","#006bf5","#6dd307","#9b0ab9","#1a1a1a"],z:1.05},
      'Hairs': {w: 171, h: 215, t: [69.5,69.5], l: 51.5, colors:["#000000","#363636","#432304","#fd9f00"],part:"BackHair"},
      'Extra': {w: 92, h: 78, t: [81,81], l: 50, colors:["#cbcbcb"] , opt:0.0},
      'FacialHair': {w: 107, h: 113, t: [92.5,92.5], l: 50.5, colors:["#000000","#363636","#432304","#fd9f00"],opt:0.5},
      'Nose': {w: 35, h: 40, t: [65,68], l: 49.5},
      'Glasses': {w: 105, h: 92, t: [36,36], l: 51.5, colors:["#cbcbcb"] , opt:0.1},
      'Hat': {w: 148, h: 123, t: [44.5,44.5], l: 38, colors:["#cbcbcb","#171717","#186ed8","#f5cf00","#d81818","#7be609"], opt:0.0, part:"BackHat"}
    },
    baseLeft:0,
    baseTop:0,
    faceColors:['#c89060','#a76f41','#964b12','#85360e']
  };
  this.data={
    faceParts:{},
    faceColor:1
  };
  this.colorPalet=[];
  this.data = $.extend({}, this.data, options || {});
  this.selected = 'Head';
};

var face=null;
FaceDesigner.prototype.convertInputFormat=function(serverPlayerFace){
  var ourPlayerFace={
    faceParts:{},
    faceColor:1
  };
  for(var item in serverPlayerFace){
    if(!serverPlayerFace.hasOwnProperty(item)){
      continue;
    }
    if(item=='faceColor'){
      ourPlayerFace.faceColor=serverPlayerFace[item]+1;
    }else{
      ourPlayerFace.faceParts[item]=serverPlayerFace[item];
    }
  }
  return ourPlayerFace;
};
FaceDesigner.prototype.init=function(ctx,shirtName,playerFaceData){
  this.ctx = ctx.getContext("2d");
  ctx.onclick = function(event){
    for(var i=0;i<this.colorPalet.length;i++) {
      if(this.ctx.isPointInPath(this.colorPalet[i],event.layerX,event.layerY)){
        if(this.sets.faceParts[this.selected].colors){
          this.data.faceParts[this.selected].color=(i+1);
        }else{
          this.data.faceColor=(i+1);
        }
        for(var j in this.sets.faceParts) {
          if(this.sets.faceParts.hasOwnProperty(j)) {
            this.ChangePartColor(j);
          }
        }
        break;
      }
    }
  }.bind(this);
  ctx.onmousemove = function(event){
    // TODO: change cursor pointer. when on color selector.
  }.bind(this);
  imageLoader(fc.address+'img/template/fcicons/FaceMaker/FaceMakerBG.png',function(img){
    this.back =img;
    this.paint();
  }.bind(this));
  if(playerFaceData) {
    this.data.faceColor = parseInt(playerFaceData.faceColor);
    for (var i in this.sets.faceParts) {
      if(!this.sets.faceParts.hasOwnProperty(i) || i=='Shirt'){
        continue;
      }
      if (!playerFaceData.faceParts.hasOwnProperty(i) || playerFaceData.faceParts[i]==null) {
        this.data.faceParts[i]={
          ScaleIndex:1,
          YIndex:1,
        };
        continue;
      }
      this.data.faceParts[i]=playerFaceData.faceParts[i];
      var index = this.data.faceParts[i].id;
      this.setSelectedPart(false, i, index, this.twoParts[index], false);
    }
    const ar = shirtName.split('-');
    this.data.faceParts.Shirt = {ColorIndex: (parseInt(ar[1])-1)};
    this.setSelectedPart(false, 'Shirt', ar[0], false, false);
  }
};
FaceDesigner.prototype.setSelected=function(type){
  this.selected = type;
  this.paint();
};
FaceDesigner.prototype.randomFace=function(event){
  if(event) {
    $('.face-type .face-design-item.selected').removeClass('selected');
    event.target.className = event.target.className + ' selected';
  }

  this.data={
    faceParts:{},
    faceColor:1
  };
  this.data.faceColor = getRandomInt(0,this.sets.faceColors.length)+1;

  for(var i in this.sets.faceParts){
    if(!this.sets.faceParts.hasOwnProperty(i)){
      continue;
    }
    if(this.sets.faceParts[i].w==0){
      continue;
    }
    if(this.sets.faceParts[i].opt!=undefined && this.sets.faceParts[i].opt<Math.random()){
      continue;
    }
    if(!this.pageAddress[i]){
      continue;
    }
    //this.setSelected(i);
    var index = i+(getRandomInt(0,this.pageAddress[i])+1);
    this.setSelectedPart(false,i,index,this.twoParts[index],true);
  }
  this.setSelected('Head');
};
FaceDesigner.prototype.saveFace=function(){
  var saving={};
  for(var i in this.data.faceParts){
    if(!this.data.faceParts.hasOwnProperty(i)){
      continue;
    }
    if(!this.data.faceParts[i].name || this.data.faceParts[i].name=='Arms' || this.data.faceParts[i].name=='BackHair' || this.data.faceParts[i].name=='BackHat'){
      continue;
    }
    var Yindex = 0;
    if(this.data.faceParts[i].t==this.sets.faceParts[i].t[0]){
      Yindex = 2;
    }else if(this.data.faceParts[i].t==this.sets.faceParts[i].t[1]){
      Yindex = 0;
    }else{
      Yindex = 1;
    }
    var Sindex = 0;
    if(this.data.faceParts[i].z==1.1){
      Sindex = 2;
    }else if(this.data.faceParts[i].z==0.9){
      Sindex = 0;
    }else{
      Sindex = 1;
    }
    saving[i]={
      ColorIndex: this.data.faceParts[i].color?this.data.faceParts[i].color-1:0,
      YIndex:Yindex,
      ScaleIndex:Sindex,
      id:this.data.faceParts[i].name
    };
  }
  saving.faceColor=this.data.faceColor-1;
  var imgData = this.exportFace();
  console.log(saving);
  return {shirt: this.data.faceParts['Shirt'].name+'-'+this.data.faceParts['Shirt'].color,img: imgData,data:JSON.stringify(saving)};
};
FaceDesigner.prototype.exportFace=function(){
  var canvas = document.createElement('canvas');
  canvas.width  = 150;
  canvas.height = 220;
  var ctx = canvas.getContext("2d");

  for(var i in this.sets.faceParts){
    if(!this.sets.faceParts.hasOwnProperty(i) || !this.data.faceParts[i] || i=='Shirt'){
      continue;
    }
    this.DrawImage(i,ctx);
  }
  return canvas.toDataURL();
};
FaceDesigner.prototype.DrawImage=function(type,ctx){
  var left = 25;
  var top = 40;
  if(!ctx){
    ctx = this.ctx;
    left = 340;
    top = 67;
  }
  const item = this.data.faceParts[type];
  if(!item.img){
    return;
  }
  const height = item.h*item.z;
  const width = item.w*item.z;
  if(type=='Head'){
    ctx.drawImage(item.img, left, top, item.w, item.h);
  }else{
    ctx.drawImage(item.img, item.l-width/2+left, item.t-height/2+top, width, height);
  }
};
FaceDesigner.prototype.DrawFaceColors=function(){
  this.outerCircle = new Path2D();
  this.outerCircle.arc(600,170,80,Math.PI/2,Math.PI*3/2,false); // Outer circle
  this.ctx.fillStyle='#ffffff';
  this.ctx.fill(this.outerCircle);

  const faceColorCircle = new Path2D();
  faceColorCircle.arc(600,170,30,Math.PI/2,Math.PI*3/2,false); // Outer circle
  faceColorCircle.lineTo(600,170-20);
  faceColorCircle.arc(600,170,20,Math.PI*3/2,Math.PI/2,true);

  if(this.sets.faceParts[this.selected].colors){
    if(this.data.faceParts[this.selected] && this.data.faceParts[this.selected].color){
      this.ctx.fillStyle = this.sets.faceParts[this.selected].colors[this.data.faceParts[this.selected].color-1];
    }else{
      this.ctx.fillStyle = this.sets.faceParts[this.selected].colors[0];
    }
  }else{
    this.ctx.fillStyle = this.sets.faceColors[this.data['faceColor']-1];
  }
  this.ctx.fill(faceColorCircle);

  if(this.sets.faceParts[this.selected].colors){
    var arr = this.sets.faceParts[this.selected].colors;
  }else{
    arr = this.sets.faceColors;
  }
  const count = arr.length;
  for(var i=0;i<count;i++){
    var start = -Math.PI/2-i*Math.PI/count;
    this.colorPalet[i] = new Path2D();
    this.colorPalet[i].arc(600,170,40,start,start-Math.PI/count,true);
    this.colorPalet[i].arc(600,170,80,start-Math.PI/count,start,false);
    this.ctx.fillStyle = arr[i];
    this.ctx.fill(this.colorPalet[i]);
  }
};
FaceDesigner.prototype.paint=function(){
  this.ctx.clearRect(0, 0, 822, 352);
  if(this.back) {
    this.ctx.drawImage(this.back, 0, -40);
  }
  this.DrawFaceColors();
  for(var i in this.sets.faceParts){
    if(!this.sets.faceParts.hasOwnProperty(i) || !this.data.faceParts[i] || !this.data.faceParts[i].img){
      continue;
    }
    this.DrawImage(i);
  }
};
FaceDesigner.prototype.zoomTo=function(val){
  const type = this.selected;
  if(!type || !this.data.faceParts[type] || type=='Hairs'){
    return;
  }
  if(this.data.faceParts[type].z==1){
    val = (val==1?1.1:0.9);
  }else if(this.data.faceParts[type].z==0.9){
    val = (val==1?1:0.9);
  }else if(this.data.faceParts[type].z==1.1){
    val = (val==1?1.1:1);
  }
  this.data.faceParts[type].z=val;
  this.paint();
};
FaceDesigner.prototype.moveTo=function(val){
  const type = this.selected;
  if(!type || !this.data.faceParts[type]){
    return;
  }
  const t = this.data.faceParts[type].t+val;
  if(t>=this.sets.faceParts[type].t[0] && t<=this.sets.faceParts[type].t[1]){
    this.data.faceParts[type].t=t;
    this.paint();
  }
};
FaceDesigner.prototype.ChangePartColor=function(type){
  if(!this.data.faceParts[type]){
    return;
  }
  var color = this.data.faceColor;
  if(this.data.faceParts[type].color){
    color = this.data.faceParts[type].color;
  }
  imageLoader(fc.address + 'img/template/fcicons/FaceMaker/' + type + '/' + this.data.faceParts[type].name + '-' + color +'.png',function(img) {
    // end loading.
    this.data.faceParts[type].img=img;
    this.paint();
  }.bind(this));
  if(this.data.faceParts[type].part){
    var src = fc.address + 'img/template/fcicons/FaceMaker/' + type + '/' + this.data.faceParts[type].name + '-' + color +'-1.png';
    if(type=="Head"){
      src = fc.address + 'img/template/fcicons/FaceMaker/Arm/Arms' +color +'.png';
    }
    imageLoader(src,function(img) {
      // end loading.
      this.data.faceParts[this.data.faceParts[type].part].img=img;
      this.paint();
    }.bind(this));
  }
};
FaceDesigner.prototype.setSelectedPart=function(event,type,index,twoPart,randomColor){
  if(event) {
    $('.face-type .face-design-item.selected').removeClass('selected');
    event.target.className = event.target.className + ' selected';
  }

  var color = this.data.faceColor;
  if(this.sets.faceParts[type].colors){
    color=1;
    if(randomColor){
      color=getRandomInt(0,this.sets.faceParts[type].colors.length)+1;
    }
  }
  if(this.data.faceParts[type] && this.data.faceParts[type].ColorIndex){
    color = this.data.faceParts[type].ColorIndex+1;
  }
  //console.log(type+' '+fc.address + 'img/template/fcicons/FaceMaker/' + type + '/' + index + '-' +color +'.png');
  imageLoader(fc.address + 'img/template/fcicons/FaceMaker/' + type + '/' + index + '-' +color +'.png',function(img) {
    // end loading.
    var top=0;
    var size=0;
    if(this.data.faceParts[type]) {
      switch (this.data.faceParts[type]['ScaleIndex']) {
        case 0:
          size = 0.9;
          break;
        case 1:
          size = 1;
          break;
        case 2:
          size = 1.1;
          break;
        default :
          size = this.sets.faceParts[type].z || 1;
      }
      switch (this.data.faceParts[type]['YIndex']) {
        case 0:
          top = this.sets.faceParts[type].t[1];
          break;
        case 1:
          top = Math.floor((this.sets.faceParts[type].t[0] + this.sets.faceParts[type].t[1]) / 2);
          break;
        case 2:
          top = this.sets.faceParts[type].t[0];
          break;
        default :
          top = Math.floor((this.sets.faceParts[type].t[0] + this.sets.faceParts[type].t[1]) / 2);
      }
    }else{
      top=Math.floor((this.sets.faceParts[type].t[0] + this.sets.faceParts[type].t[1]) / 2);
      size=this.sets.faceParts[type].z || 1;
    }
    this.data.faceParts[type] = {
      img: img,
      t: top,
      l: this.sets.faceParts[type].l,
      h: this.sets.faceParts[type].h,
      w: this.sets.faceParts[type].w,
      z: size,
      name: index
    };
    if(this.sets.faceParts[type].colors){
      this.data.faceParts[type].color=color;
    }
    if(twoPart){
      this.data.faceParts[type].part = this.sets.faceParts[type].part;
    }
    this.paint();
  }.bind(this));
  if(this.sets.faceParts[type].part){
    if(twoPart){
      twoPart = this.sets.faceParts[type].part;
      var src = fc.address + 'img/template/fcicons/FaceMaker/' + type + '/' + index + '-' +color +'-1.png';
      if(type=="Head"){
        src = fc.address + 'img/template/fcicons/FaceMaker/Arm/Arms' +color +'.png';
      }
      imageLoader(src,function(img) {
        // end loading.
        var color = 1;
        if(this.data.faceParts[type] && this.sets.faceParts[type].colors){
          color = this.data.faceParts[type].color;
        }
        this.data.faceParts[twoPart] = {
          img: img,
          t: Math.floor((this.sets.faceParts[twoPart].t[0] + this.sets.faceParts[twoPart].t[1]) / 2),
          l: this.sets.faceParts[twoPart].l,
          h: this.sets.faceParts[twoPart].h,
          w: this.sets.faceParts[twoPart].w,
          z: 1,
          name: 'Arms'
        };
        if(this.sets.faceParts[type].colors){
          this.data.faceParts[twoPart].color=color;
        }
        this.paint();
      }.bind(this));
    }else{
      delete this.data.faceParts[this.sets.faceParts[type].part];
      this.paint();
    }
  }
};

const thumbs={
  Hairs:'-2'
};
fc.drawFaceParts=function(type,start){
  var content='';
  var temp = "<div class='face-design-item' style='background-image: {backAddress}' onclick='{callback}'></div>";
  for(var i=start;i<face.pageAddress[type] && i<start+12;i++){
    content+= temp.replace(/\{backAddress}/gi,'url( "'+fc.address+'img/template/fcicons/FaceMaker/'+type+'/'+type+(i+1)+(thumbs[type]||'-1')+'.png");')
        .replace(/\{callback}/gi, 'face.setSelectedPart(event,"'+type+'","'+type+(i+1)+'",'+(face.twoParts[type+(i+1)]||false)+')');
  }
  $('.part-container.face-type').html(content);
};
fc.drawPaginator=function(event,type){
  face.setSelected(type);
  const template = {item :"<div class='face-design-item' style='background-image: {backAddress}' onclick='{callback}' data-type='{type}'></div>",
    paginate:"<div class='left-handle grayscale'></div>" +
    "<div class='pageNumber'><div class='current-page'>{currentPage}</div><div class='total-page'>{totalPage}</div></div>" +
    "<div class='right-handle {handleState}'></div>"
  };

  $('.face-part .face-design-item.selected').removeClass('selected');
  event.target.className = event.target.className + ' selected';

  fc.drawFaceParts(type,0);

  var paginator = template.paginate.replace(/\{totalPage}/gi,Math.floor((face.pageAddress[type]-1)/12)+1)
      .replace(/\{currentPage}/gi,1);
  if(face.pageAddress[type]<=12){
    paginator = paginator.replace(/\{handleState}/gi,'grayscale');
  }else{
    paginator = paginator.replace(/\{handleState}/gi,'');
  }
  paginator = $(paginator);

  $('.vex-face .paginator').html(' ').append(paginator);

  $(paginator[0]).click(function(){
    if($(this).hasClass('grayscale')){
      return;
    }
    const currentElem = $('.vex-face .current-page');
    const current = parseInt(currentElem.html());
    currentElem.html(current-1);
    fc.drawFaceParts(type,(current-2)*12,0);
    if(current==2){
      $(this).addClass('grayscale');
    }
    if(face.pageAddress[type]>12){
      $(paginator[2]).removeClass('grayscale');
    }
  });
  $(paginator[2]).click(function(){
    console.log("salam");
    if($(this).hasClass('grayscale')){
      return;
    }
    const currentElem = $('.vex-face .current-page');
    const current = parseInt(currentElem.html());
    currentElem.html(current+1);
    fc.drawFaceParts(type,(current)*12,0);
    if((current+1)*12>=face.pageAddress[type]){
      $(this).addClass('grayscale');
    }
    $(paginator[0]).removeClass('grayscale');
  });
};

fc.createRandomImageForDb=function(){
  var i=1;
  setInterval(function(){
    setTimeout(function(){
      $('.face-part .face-design-item').click();
    },600);
    setTimeout(function(){
      $('.vex-dialog-buttons .dbSave').click();
    },1200);
    i++;
  },2000);
};

fc.showFaceDesignDialog=function(playerId,teamShirt,playerFaceData,serverUrl,cb){
  console.log(playerFaceData);
  if(!serverUrl){
    serverUrl = 'userplayerlogos/savePlayerLogo'
  }
  const Template={
    all:"<div class='part-container face-part'>{faceParts}</div>" +
    "<div class='player-container'><canvas id='playerFaceDesign' width='822px' height='352px'></canvas></div>" +
    "<div class='part-container face-type'></div>" +
    "<div class='control-panel'><div class='btn control-item control-up'></div><div class='btn control-item control-down'></div>" +
    "<div class='btn control-item control-plus'></div><div class='btn control-item control-minus'></div> </div>"+
    "<div class='paginator'></div>",
    facePart: "<div class='face-design-item' style='background-image: {backAddress}' onclick='{callback}' data-type='{type}'></div>"
  };
  var faceParts=[
    'Head', 'Nose', 'Lip',
    'Hairs', 'Eyes', 'Eyebrows',
    'Shirt', 'FacialHair', 'Glasses',
    'Hat', 'Extra'
  ];
  var content = '';
  for(var i=0;i<faceParts.length;i++){
    content+= Template.facePart.replace(/\{backAddress}/gi,'url( '+fc.address+'img/template/fcicons/FaceMaker/'+faceParts[i]+'.jpg);')
        .replace(/\{callback}/gi, 'fc.drawPaginator(event,"'+faceParts[i]+'")')
        .replace(/\{type}/,faceParts[i]);
  }
  content+= Template.facePart.replace(/\{backAddress}/gi,'url( '+fc.address+'img/template/fcicons/FaceMaker/Random.jpg);')
      .replace(/\{callback}/gi, 'face.randomFace(event)')
      .replace(/\{type}/,'');
  face = new FaceDesigner({});
  var buttons = [{}, {color:'red'}];
  if(fc.response.userInfo.User['group_id']=="1"){
    buttons.push({text:'ذخیره در db',className:'dbSave'});
    buttons.push({text:'تولید db',className:'dbautoSave'});
  }
  fc.dialog({
    className: 'vex-theme-default vex-face',
    title: lang.designFace,
    message: Template.all.replace(/\{faceParts}/gi,content),
    overlayClosesOnClick:false,
    callback: function(d){
      if(!d){
        return;
      }
      var res = face.saveFace();
      if(cb.onFinish){
        cb.onFinish.call(null,res.img,res.shirt+'.png');
      }
      $.ajax({
        url: fc.address + serverUrl,
        data: 'homekit='+res.shirt+'.png&awaykit='+res.shirt+'.png&img='+res.img+'&userplayerLogoData='+res.data+'&userplayerId='+playerId,
        method: 'POST',
        success: function (data) {
        }
      });
    },
    afterOpen: function(){
      face.init($('#playerFaceDesign')[0],teamShirt,face.convertInputFormat(playerFaceData));
      $('.face-part .face-design-item:eq(0)').click();
      $('.control-item.control-up').click(function(){
        face.moveTo(-1);
      });
      $('.control-item.control-down').click(function(){
        face.moveTo(1);
      });
      $('.control-item.control-plus').click(function(){
        face.zoomTo(1);
      });
      $('.control-item.control-minus').click(function(){
        face.zoomTo(-1);
      });

      $('.dbSave').click(function(event){
        event.preventDefault();
        var res = face.saveFace();
        $.ajax({
          url: fc.address + 'Playerlogodbs/savePlayerLogo',
          data: 'homekit='+res.shirt+'.png&awaykit='+res.shirt+'.png&img='+res.img+'&userplayerLogoData='+res.data,
          method: 'POST',
          success: function (data) {
          }
        });
      });
      $('.dbautoSave').click(function(event){
        event.preventDefault();
        fc.createRandomImageForDb();
      });
    }
  },buttons);
};