var reDrawPreview = function(back,arts){

};

var artDragHelper = function(tt,event) {
  var selectedDiv = event.currentTarget;
  var p=null;
  if(tt){
    p = $(selectedDiv);
  }else {
    p = $(selectedDiv).clone();
  }
  return p;
};
var removeItemFromTarget = function(item){
  $('#art-'+item.index||item).remove();
  $('#art-mirror'+item.index||item).remove();
};
var drawItemOnTarget = function(item,box){
  var div = $('<div>', {
    'class': 'art-item',
    'id' : 'art-'+item.index,
    'style': 'height: ' + (item.position.h+10) + 'px; width: ' + (item.position.w+10) + 'px; ' +
    'left:' + item.position.left + 'px; top:' + item.position.top + 'px;z-index: '+item.position.layer
  });
  div.resizable({
    handles: "ne, se, sw, nw",
    containment: '.target-container',
    aspectRatio: true,
    stop:function(event,ui){
      var index = ui.element.attr('id').split('-')[1];
      Palet.reDrawItem({index:index},{
        position:{
          top:ui.position.top, left:ui.position.left,
          w:ui.size.width, h: ui.size.height
        }
      })
    }
  });
  div.click(function(item){
    $('.target-container .selected').removeClass('selected');
    $(this).addClass('selected');
    paletSettings.slid.changeValue(item['stroke-width']);
    paletSettings.ground.changeColor(item['color']['back']);
    paletSettings.border.changeColor(item['color']['stroke']);
    paletSettings.fontType.changeType(item.img);
  }.bind(div,item)).trigger('click');

  div.draggable({
    helper: artDragHelper.bind(null, false),
    cursor: 'pointer',
    revert: "invalid",
    appendTo: ".target-container",
    containment: '.target-container',
    start: function () {
      removeItemFromTarget(item);
    }
  });

  var s = Snap();

  s.attr({
    viewBox: box || '-5 -5 ' + (item['initialSize']['w']+10) + ' ' + (item['initialSize']['h']+10)
  });
  div.append($(s.node));

  Snap.load(item.img, function (f) {
    var g = f.select("g");
    g.attr({
      fill: item.color.back,
      stroke: item.color.stroke,
      strokeWidth: item['stroke-width']
    });
    s.append(g);
    if(item.mirror){
      console.log("here");
      var div2 = $('<div>', {
        'class': 'art-mirror-item',
        'id' : 'art-mirror'+item.index,
        'style': 'height: ' + (item.position.h+10) + 'px; width: ' + (item.position.w+10) + 'px; ' +
        'right:' + (item.position.left-4) + 'px; top:' + item.position.top + 'px;z-index: '+item.position.layer+'; '+
        'transform: scaleX(-1);'
      });
      div2.append($(s.node).clone());
      div2.click(function(item){
        $('.target-container .selected').removeClass('selected');
        var id = $(this).attr('id');
        id = id.replace('mirror','');
        $('#'+id).addClass('selected');
        paletSettings.slid.changeValue(item['stroke-width']);
        paletSettings.ground.changeColor(item['color']['back']);
        paletSettings.border.changeColor(item['color']['stroke']);
        paletSettings.fontType.changeType(item.img);
      }.bind(div2,item));
      $('.target-container').append(div2);
    }
    $('.target-container').append(div);
  });

};

var reDrawBackOnTarget = function(item){
  $('.target-container .target-back').remove();
  var div = $('<div>', {
    'class': 'target-back',
    'id' : 'art-'+item.index
  });

  div.click(function(item){
    $('.target-container .selected').removeClass('selected');
    $(this).addClass('selected');
    paletSettings.slid.changeValue(item['stroke-width']);
    paletSettings.ground.changeColor(item['color']['back']);
    paletSettings.border.changeColor(item['color']['stroke']);
    paletSettings.fontType.changeType(item.img);
  }.bind(div,item)).trigger('click');

  var s = Snap();
  s.attr({
    viewBox: '0 0 200 200'
  });
  div.append(s.node);
  $('.target-container').append(div);
  Snap.load(item.img, function (f) {
    var g = f.select("g");
    g.attr({
      fill: item.color.back,
      stroke: item.color.stroke,
      strokeWidth: item['stroke-width']
    });
    s.append(g);
  });

};

var drawOnSvg = function(attr,b,isBack,done,f){
  var g = f.select('g');
  //attr.snapObj=g;
  var w = 380;
  var h = 340;
  var left= (attr.position.left+5)/w*200;
  var top= (attr.position.top+5)/h*180;
  if(attr.position.left) {
    g.attr({
      fill: attr.color.back,
      stroke: attr.color.stroke,
      strokeWidth: attr['stroke-width'],
      transform: 'matrix(' + 200 / w * (attr.position.w-10) / attr.initialSize.w + ',' +
      ' 0, 0, ' + 180 / h * (attr.position.h-10) / attr.initialSize.h + ', '
      + left  + ','
      + top  + ')'
    });
    if(attr.mirror){
      var g2 = g.clone();
      var item_W = attr.position.w * (200 / w * (attr.position.w-10) / attr.initialSize.w);
      var right = 200 - ((attr.position.left)/w*200+ item_W/2)+item_W/2-7;
      console.log(item_W);
      g2.attr({
        fill: attr.color.back,
        stroke: attr.color.stroke,
        strokeWidth: attr['stroke-width'],
        transform: 'matrix(' + - 200 / w * (attr.position.w-10) / attr.initialSize.w + ',' +
        ' 0, 0, ' + 180 / h * (attr.position.h-10) / attr.initialSize.h + ', '
        + right  + ','
        + top  + ')'
      });
      b.append(g2);
    }
  }else{
    left= (34)/w*200;
    top= (35)/h*180;
    g.attr({
      fill: attr.color.back,
      stroke: attr.color.stroke,
      strokeWidth: attr['stroke-width'],
      transform: 'matrix(' + 200 / w * 300/200 + ',' +
      ' 0, 0, ' + 180 / h * 270/200 + ', '
      + left  + ','
      + top  + ')'
    });
  }
  b.append(g);
  if(done){
    done.call(null);
  }
};

var Designer=function(){
  this.items={};
  var num=0;

  this.loadData=function(data){
    var items= JSON.parse(data);
    for(var i in items){
      if(items.hasOwnProperty(i)) {
        var item = items[i];
        if(item.img.indexOf('/')!=-1){
          item.img = item.img.match(/logoDesign\/(.*)/)[1];
        }
        item.img= fc.address + 'img/template/fcicons/logoDesign/' + item.img;
        if(i=='back'){
          this.changeBackground(item);
        }else{
          if(item.index>num){
            num=item.index+1;
          }
          this.reDrawItem(item,'load');
        }
      }
    }
    console.log(this.items);
    return num;
  };

  this.convertToText=function(){
    var results = {};
    for(var i in this.items){
      results[i] = $.extend({}, this.items[i]);
      results[i].img = results[i].img.match(/logoDesign\/(.*)/)[1];
    }
    return JSON.stringify(this.items);
  };

  this.updatePreview=function(finish){
    function imageLoaderByLayer(i,p,b,finish){
      Snap.load(p.img,drawOnSvg.bind(null,p,b,false,function(){
        if(!(p = this.getNextLayer(i)) && finish){
          finish.call(null);
        }else{
          i= p.position.layer;
          imageLoaderByLayer.call(this,i,p,b,finish);
        }
      }.bind(this)));
    }
    var i =5;
    var p = null;

    $('#preview').empty();
    var b = Snap('#preview');
    var a = this.items['back'];
    Snap.load(a.img,drawOnSvg.bind(null,a,b,true,function(){
      if(!(p = this.getNextLayer(i)) && finish){
        finish.call(null);
      }else{
        i= p.position.layer;
        imageLoaderByLayer.call(this,i,p,b,finish);
      }
    }.bind(this)));
  };

  this.getImage = function(cb){
    this.updatePreview(function(){
      var mySVG    = document.querySelector('#preview'),      // Inline SVG element
          can      = document.querySelector('#previewcanvas'), // Not shown on page
          ctx      = can.getContext('2d'),
          loader   = document.querySelector('#previewImg');                        // Not shown on page

      //loader.width  = can.width  = "134px";
      //loader.height = can.height = "134px";
      loader.onload = function(img){
        ctx.drawImage( loader, 0, 0, loader.width, loader.height );
        cb.call(null,can.toDataURL());
      };
      var svgAsXML = (new XMLSerializer()).serializeToString( mySVG );
      var da="data:image/svg+xml;base64," + btoa( svgAsXML );
      loader.src = da;
    });
  };

  this.getNextLayer=function(layer){
    var smallest=1000000;
    var result =null;
    for(var i in this.items){
      if(this.items.hasOwnProperty(i) && this.items[i]['position']['layer']>layer && this.items[i]['position']['layer']<smallest){
        smallest=this.items[i]['position']['layer'];
        result = this.items[i];
      }
    }
    if(result) {
      return result;
    }else{
      return false;
    }
  };

  this.changeBackground = function(item){
    var i = this.items[item.index];
    if(!item.img){
      item.img = i.img;
    }
    item['position']={layer:0};
    reDrawBackOnTarget(item);
    this.items[item.index]=item;
  };

  this.reDrawItem=function(item,attr){
    if(attr && attr.type){
      attr.img=this.items[item.index].img;
      attr.img = attr.img.replace(/Normal|CurvedUp|CurvedDown/g,attr.type);
      delete attr.type;
    }
    if(item.index=='back'){
      $.extend(this.items[item.index],attr);
      this.changeBackground(this.items[item.index]);
      return;
    }
    if(this.items[item.index]){
      var i = this.items[item.index];

      if(attr && (attr.color || attr['stroke-width'] || attr['img'])){  //pallet change works with palet
        $.extend(this.items[item.index],attr);
        removeItemFromTarget(item);
        drawItemOnTarget(i);
      }else if(attr && attr.position){ //resize
        attr.position.layer=this.items[item.index].position.layer;
        $.extend(this.items[item.index],attr);
        removeItemFromTarget(item);
        drawItemOnTarget(this.items[item.index]);
      }else if(item.position && (item.position.top!= i.position.top || item.position.left!= i.position.left || item.position.layer!= i.position.layer)){ //move
        i.position.top = item.position.top;
        i.position.left = item.position.left;
        i.position.layer = item.position.layer;
        removeItemFromTarget(item);
        drawItemOnTarget(i);
      }else{
        console.log('unknow change');
      }
    }else{
      if(attr=='load'){
        this.items[item.index] = item;
        drawItemOnTarget(item);
      }else {
        item.color = {back: '#ffffff', stroke: '#000000'};
        item['stroke-width'] = 1;
        item.index = num;
        num++;
        this.items[item.index] = item;
        drawItemOnTarget(item, '-5 -5 ' + (item.position.w+10) + ' ' + (item.position.h+10));
        item.initialSize = {w: item.position.w, h: item.position.h}
      }
    }
  };

  this.removeItem=function(item){
    removeItemFromTarget(item);
    var layer = this.items[item.index]['position']['layer'];
    for(var i in this.items){
      if(this.items.hasOwnProperty(i) && this.items[i]['position']['layer']>layer){
        this.items[i]['position']['layer']--;
      }
    }
    delete this.items[item.index]; // remove array index.
  };

  this.changeOrder=function(item,swap){
    var order = this.items[item.index]['position']['layer'];
    for(var i in this.items){
      if(this.items.hasOwnProperty(i) && this.items[i]['position']['layer']==order+swap){
        var temp = this.items[i]['position']['layer'];
        this.items[i]['position']['layer'] = this.items[item.index]['position']['layer'];
        this.items[item.index]['position']['layer']=temp;
        removeItemFromTarget(item);
        removeItemFromTarget(i);
        drawItemOnTarget(this.items[i]);
        drawItemOnTarget(this.items[item.index]);
        break;
      }
    }
  };
  this.setMirror=function(item) {
    this.items[item.index]['mirror']=!this.items[item.index]['mirror'];
    removeItemFromTarget(item);
    drawItemOnTarget(this.items[item.index]);
  }
};