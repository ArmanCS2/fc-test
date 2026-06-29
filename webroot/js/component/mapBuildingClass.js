var Building = function (init, context, cb) {
  this.image = null;
  this.mask = null;
  this.position = {left: init.x, top: init.y, width: init.w, height: init.h};
  this.center = init.center;
  if(!init.center){
    this.center = {
      y:this.position.top+this.position.height/2,
      x:this.position.left+this.position.width/2
    }
  }
  this.outline = init.outline;
  this.hintPos = init.hintPos;
  this.info = init.info;
  this.initLoading(context);
  imageLoader(init.image, this.imageLoaded.bind(this, 'img', context));
  imageLoader(init.mask, this.imageLoaded.bind(this, 'mask', context));
  this.onLoadComplete = cb;
};

Building.prototype.isClickOnMe = function (pos) {
  if(!this.outline){
    return false;
  }
  var nvert = this.outline.length;
  var i, j, c = false;
  for( i = 0, j = nvert-1; i < nvert; j = i++ ) {
    if( ( ( this.outline[i].y > pos.y ) != ( this.outline[j].y > pos.y ) ) &&
        ( pos.x < ( this.outline[j].x - this.outline[i].x ) * ( pos.y - this.outline[i].y ) / ( this.outline[j].y - this.outline[i].y ) + this.outline[i].x ) ) {
      c = !c;
    }
  }
  return c;
};
Building.prototype.initLoading = function (context) {
  var showLoading = function (loading){
    var i = 0;
    if (this.image == null || this.mask == null) {
      var imgData=context.getImageData(this.position.left+this.position.width/2-100,
          this.position.top+this.position.height/2-60,200,123);

      this.loadingHandle = setInterval(function () {
        context.putImageData(imgData,this.position.left+this.position.width/2-100,
            this.position.top+this.position.height/2-60);
        context.drawImage(loading, i * 200, 0, 200, 123, this.position.left+this.position.width/2-100,
            this.position.top+this.position.height/2-60,200,123);
        i++;
        i = i % 24;
      }.bind(this), 50);
    }
  }.bind(this);

  if(fc.LOADEDLOADING){
    showLoading(loading);
  }else {
    imageLoader(fc.LOADING, function (loading) {
      fc.LOADEDLOADING=loading;
      showLoading(loading);
    }.bind(this));
  }
};

Building.prototype.imageLoaded = function (type, ctx, image) {
  if (type == 'img') {
    this.image = image;
  } else {
    this.mask = image;
  }
  if (this.image != null && this.mask != null) {
    if(this.loadingHandle) {
      clearInterval(this.loadingHandle);
    }
    if (this.onLoadComplete) {
      this.onLoadComplete.call(this);
    } else {
      this.drawBuilding(ctx);
    }
  }
};
function roundedRect(ctx,x,y,width,height,radius){
  ctx.moveTo(x,y+radius);
  ctx.lineTo(x,y+height-radius);
  ctx.quadraticCurveTo(x,y+height,x+radius,y+height);
  ctx.lineTo(x+width-radius,y+height);
  ctx.quadraticCurveTo(x+width,y+height,x+width,y+height-radius);
  ctx.lineTo(x+width,y+radius);
  ctx.quadraticCurveTo(x+width,y,x+width-radius,y);
  ctx.lineTo(x+radius,y);
  ctx.quadraticCurveTo(x,y,x,y+radius);
}
function getColorByLevel(level){
  switch(level) {
    case "A":
      return '#32b852';
    case "B":
      return '#6eb832';
    case "C":
      return "#9db832";
    case "D":
      return '#b8b332';
    case "E":
      return '#b89432';
    case "F":
      return '#b85e32';
    case "G":
      return '#b83232';
  }

}
function drawPopUp(context,center,info){
  context.beginPath();
  context.moveTo(center.x,center.y);
  context.lineTo(center.x,center.y-250);
  roundedRect(context,center.x-300,center.y-250,300,60,16);
  context.lineWidth="8";
  context.strokeStyle="#fff";
  context.stroke();
  context.fillStyle="rgba(255,255,255,0.8)";
  context.fill();

  context.beginPath();
  roundedRect(context,center.x-64,center.y-250+4,60,52,16);

  context.fillStyle=getColorByLevel(info.level);
  context.fill();

  context.beginPath();
  context.font = "40px yekan";
  context.fillStyle=getColorByLevel(info.level);
  var textSize = context.measureText(info.name);
  context.fillText(info.name,center.x-76-textSize.width,center.y-250+40);

  context.beginPath();
  context.font = "40px tahoma";
  context.fillStyle="#fff";
  context.fillText(info.level,center.x-45,center.y-250+40);
}
Building.prototype.drawHint = function (context) {
  drawPopUp(context,this.center,this.info)
};

Building.prototype.drawBuilding = function (context) {
  var building = this.transparentByJpgAlphaMask();
  context.drawImage(building, this.position.left, this.position.top);
};

Building.prototype.transparentByJpgAlphaMask = function () {
  var mask = this.mask;
  var image = this.image;

  var buffer = document.createElement('canvas');
  buffer.width = this.position.width;
  buffer.height = this.position.height;
  var ctx = buffer.getContext('2d');
  ctx.drawImage(mask, 0, 0);
  ctx.globalCompositeOperation = 'xor';
  ctx.drawImage(image, 0, 0);
  return buffer;
};
