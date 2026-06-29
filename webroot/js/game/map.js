var global = this;
var building_list=[];
var fc=fc||{};
fc.PRE = '../img/template/';
fc.LOADING= fc.PRE+'fcicons/loading/LoadingSpriteSheet.png';

$(function(){
  var container = document.getElementById("container");
  var content = document.getElementById("Mapcontent");
  var context = content.getContext("2d");
  var zoomVlaue = 1;
  var helperMap= null;

  imageLoader("../img/template/map/map/map-1.jpg",function(img) {
    context.drawImage(img, 0, 0,img.width,img.height);
    helperMap = mapHelper(container,content,fc.response['data']['userBuilding'],img);
    setTimeout(helperMap.repaint.bind(helperMap,true),1000);
    if(location.search) {
      var build = location.search.split('=')[1];
      var pos = helperMap.getPosition(build);
      console.log(pos);
      scroller.scrollTo(pos.x,pos.y,true);
    }
  });


  var clientWidth = 0;
  var clientHeight = 0;

  var render = function(global) {

    var docStyle = document.documentElement.style;

    var engine;
    if (global.opera && Object.prototype.toString.call(opera) === '[object Opera]') {
      engine = 'presto';
    } else if ('MozAppearance' in docStyle) {
      engine = 'gecko';
    } else if ('WebkitAppearance' in docStyle) {
      engine = 'webkit';
    } else if (typeof navigator.cpuClass === 'string') {
      engine = 'trident';
    }

    var vendorPrefix = {
      trident: 'ms',
      gecko: 'Moz',
      webkit: 'Webkit',
      presto: 'O'
    }[engine];

    var helperElem = document.createElement("div");
    var undef;

    var perspectiveProperty = vendorPrefix + "Perspective";
    var transformProperty = vendorPrefix + "Transform";

    if (helperElem.style[perspectiveProperty] !== undef) {

      return function(left, top, zoom) {
        content.style[transformProperty] = 'translate3d(' + (-left) + 'px,' + (-top) + 'px,0) scale(' + zoom + ')';
      };

    } else if (helperElem.style[transformProperty] !== undef) {

      return function(left, top, zoom) {
        content.style[transformProperty] = 'translate(' + (-left) + 'px,' + (-top) + 'px) scale(' + zoom + ')';
      };

    } else {

      return function(left, top, zoom) {
        content.style.marginLeft = left ? (-left/zoom) + 'px' : '';
        content.style.marginTop = top ? (-top/zoom) + 'px' : '';
        content.style.zoom = zoom || '';
      };
    }
  }(global);


// Intialize layout

  var zoom = $('.zoom-level');
  zoom.slider({
    min:0.3,
    max:1.8,
    step:0.1,
    orientation: "vertical",
    value: 1
  });
// Initialize Scroller
  var scroller = new Scroller(render, {
    zooming: true,
    locking:false,
    minZoom:0.3
  });

  var rect = container.getBoundingClientRect();
  scroller.setPosition(rect.left + container.clientLeft, rect.top + container.clientTop);

  var reflow = function() {
    clientWidth = container.clientWidth;
    clientHeight = container.clientHeight;
    var contentWidth = content.clientWidth;
    var contentHeight = content.clientHeight;
    scroller.setDimensions(clientWidth, clientHeight, contentWidth, contentHeight);
  };
  window.addEventListener("resize", reflow, false);
  reflow();


  zoom.on('slidechange',function(e,ui){
    zoomVlaue = ui.value;
    scroller.zoomTo(ui.value);
  });

  if ('ontouchstart' in window) {

    content.addEventListener("touchstart", function(e) {
      // Don't react if initial down happens on a form element
      if (e.touches[0] && e.touches[0].target && e.touches[0].target.tagName.match(/input|textarea|select/i)) {
        return;
      }

      scroller.doTouchStart(e.touches, e.timeStamp);
      e.preventDefault();
    }, false);

    document.addEventListener("touchmove", function(e) {
      scroller.doTouchMove(e.touches, e.timeStamp, e.scale);
    }, false);

    document.addEventListener("touchend", function(e) {
      scroller.doTouchEnd(e.timeStamp);
    }, false);

    document.addEventListener("touchcancel", function(e) {
      scroller.doTouchEnd(e.timeStamp);
    }, false);

  } else {

    var mousedown = false;
    var pos={};

    content.addEventListener("mousedown", function(e) {
      if (e.target.tagName.match(/input|textarea|select/i)) {
        return;
      }

      pos.x= e.screenX;
      pos.y= e.screenY;

      scroller.doTouchStart([{
        pageX: e.pageX,
        pageY: e.pageY
      }], e.timeStamp);
      mousedown = true;
    }, false);

    document.addEventListener("mousemove", function(e) {
      if (!mousedown) {
        return;
      }

      scroller.doTouchMove([{
        pageX: e.pageX,
        pageY: e.pageY
      }], e.timeStamp);

      mousedown = true;
    }, false);

    document.addEventListener("mouseup", function(e) {
      if (!mousedown) {
        return;
      }
      if(Math.pow(pos.x - e.screenX,2)+Math.pow(pos.y - e.screenY,2)<1) {
        var nums = $('#content').css('transform').slice(7, -1).split(',');
      }
      scroller.doTouchEnd(e.timeStamp);

      mousedown = false;
    }, false);

    container.addEventListener(navigator.userAgent.indexOf("Firefox") > -1 ? "DOMMouseScroll" :  "mousewheel", function(e) {
      e.preventDefault();
      var change = e.detail;
      if(e.deltaY){
        change = e.deltaY;
      }
      if(change<0 && zoomVlaue+0.1<=1.8) {
        zoomVlaue+=0.1;
      }else if(change>0 && zoomVlaue-0.1>=0.3){
        zoomVlaue-=0.1;
      }else{
        return;
      }
      scroller.zoomTo(zoomVlaue);
      zoom.slider('value', zoomVlaue);
    }, false);

  }

});
// Reflow handling
