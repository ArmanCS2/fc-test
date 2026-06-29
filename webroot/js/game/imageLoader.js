var imageLoader = function(src,cb){
  var imageObj = new Image();

  imageObj.onload = function() {
    if(cb){
      cb.call(null,imageObj);
    }
  };
  imageObj.src = src;
};
var loadImageIntoDiv = function(d,cb){
  var handle=null;
  var counter = Math.floor(Math.random()*12);

  function finishLoading(){
    if(handle){
      clearInterval(handle);
    }
    if(d.parent){
      d.parent.find('.inner-item').css('opacity',0);
    }
    setTimeout(function(){
      if(d.parent) {
        d.parent.find('.inner-item').remove();
      }
      for (var i = 0; i < d.images.length; i++) {
        var image = d.images[i];
        image.div.css('opacity', 1);
        image.div.removeClass('loading');
      }
      if(cb && cb.onLoad){
        cb.onLoad.call(null);
      }
    },300);
  }
  if(!d.parent){
    d={
      images: d
    }
  }
  for(var i=0;i<d.images.length;i++) {
    var image = d.images[i];
    image.div.css('opacity', 0);
  }
  setTimeout(function(){
    if(d.parent) {
      d.parent.append($('<div></div>',{
        class: 'loading inner-item',
        css: {
          "background": "url("+fc.address+"img/template/fcicons/loading/FaceLoadingSpriteSheet.png) 0 0",
          "height": '123px',
          "width": '105px',
          "z-index": '300',
          "position": 'absolute',
          opacity: 1
        }
      })); //126 123
      handle = setInterval(function(){
        d.parent.find('.inner-item').css('background-position',(counter%12)*105 +'px 0');
        counter++;
      },100);
    }

    var g=0;
    for(i=0;i<d.images.length;i++){
      image = d.images[i];
      image.div.addClass('loading');
      imageLoader(image.src,function(div,img){
        div.css('background-image','url('+img.src+')');
        g++;
        if(g== d.images.length){
          finishLoading();
        }
      }.bind(null,image.div));
    }
  },10);
};

var loadLogoIntoDiv = function(d,cb){
  var handle=null;
  var counter = Math.floor(Math.random()*11);

  function finishLoading(){
    if(handle){
      clearInterval(handle);
    }
    d.images[0].div.find('.inner-item').css('opacity',0);

    setTimeout(function(){
      d.images[0].div.find('.inner-item').remove();

      for (var i = 0; i < d.images.length; i++) {
        var image = d.images[i];
        image.div.removeClass('loading');
      }
      if(cb && cb.onLoad){
        cb.onLoad.call(null);
      }
    },300);
  }
  if(!d.parent){
    d={
      images: d
    }
  }

  setTimeout(function(){
    d.images[0].div.append($('<div></div>',{
      class: 'loading inner-item',
      css: {
        "background": "url("+fc.address+"img/template/fcicons/loading/LogoLoadingSSh.png) 0 0",
        "height": d.images[0].div.css('height'),
        "width": d.images[0].div.css('width'),
        "z-index": '300',
        "position": 'absolute',
        "background-size": '500% 300%',
        opacity: 1
      }
    })); //126 123
    handle = setInterval(function(){
      d.images[0].div.find('.inner-item').css('background-position',(counter%5)*25 +'% '+Math.floor(counter/5)*50+'%');
      counter++;
      if(counter==11){
        counter=0;
      }
    },100);
    var g=0;
    for(var i=0;i<d.images.length;i++){
      var image = d.images[i];
      imageLoader(image.src,function(div,img){
        div.css('background-image','url('+img.src+')');
        g++;
        if(g== d.images.length){
          finishLoading();
        }
      }.bind(null,image.div));
    }
  },10);
};