fc.tabContentBuilder = function (data, opt, cb) {
  var isTransient=false;
  var clicked = function (target, e) {
    if(isTransient){
      isTransient=false;
      return;
    }
    isTransient=true;
    if($(this).hasClass('selected')){
      isTransient=false;
      return;
    }
    $(this).siblings().removeClass('selected');
    $(this).addClass('selected');
    if (cb) {
      cb.call(this, target, e);
    }
    setTimeout(function(){
      isTransient=false;
    },300);
  };
  var Temps = {
    tabSec: '<div class="match-type-tab-nav text-center"></div>',
    tabs: '<div class="match-item" data-target="{target}"></div>',
    content: '<div class="{tab-icon}"></div><div class="main-content">{tab-text}</div>'
  };
  var options = $.extend({before: true, initial: 0,fromSearch:false}, opt || {});
  if(options.fromSearch){
    if(location.search) {
      var page = location.search.split('=')[1];
      for(i=0;i<data.length;i++){
        if(data[i].target==page){
          options.initial=i;
        }
      }
    }
  }
  var wrapper = $(this);
  var dLenght = data.length;
  var newUI = $(Temps.tabSec).appendTo(wrapper);
  if (!options.before) {
    newUI.addClass('before-empty');
  }
  for (var i = 0; i < data.length; i++) {
    var tab = $(Temps.tabs.replace(/\{target}/gi, data[i].target)).appendTo(newUI);
    tab.click(clicked.bind(tab, data[i].target));
    if (i == options.initial) {
      tab.trigger('click');
    }
    if (i == data.length - 1 || i == 0) {
      tab.css('width', Math.floor((960) / data.length) + 16);
    } else {
      tab.css('width', Math.floor((960) / data.length));
    }
    tab.append(Temps.content.replace(/\{tab-text}/gi, data[i].name).replace(/\{tab-icon}/gi, data[i].btnImgClass));
    dLenght--;
  }

};