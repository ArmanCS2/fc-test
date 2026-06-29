const TABHEIGHT={
  'section-general-info':{height:284},
  'section-security':{height:228},
  'section-logodesign':{height:744}
};

var Palet = new Designer();

var itemPaletChange = function(){
  var id = $('.target-container > .selected').attr('id');
  if(!id){
    return;
  }
  var index = id.split('-')[1];
  var color = paletSettings.ground.getSelected();
  var borderColor= paletSettings.border.getSelected();
  var borderThickness= paletSettings.slid.slider("value");
  var selectedType = paletSettings.fontType.getSelected();
  var attr ={
    color: {back: color, stroke: borderColor},
    "stroke-width": borderThickness
  };

  if(selectedType){
    attr.type=selectedType;
  }
  Palet.reDrawItem({index: index}, attr);
};

var backgroundPaletChange = function(img){
  var param = {
    index:'back',
    color:{back:'#ffffff',stroke:'#000000'},
    'stroke-width':1
  };
  if(img){
    param.img=img;
  }
  Palet.changeBackground(param);
};

var addToBackgrouds=function(arts){
  const elem = $('#art-select');
  if(arts) {
    elem.html(' ');
  }
  for(var i in arts) {
    if(!arts.hasOwnProperty(i)){
      continue;
    }
    var item = $('<div>', {
      'class': "logo-back",
      'data-address': arts[i]['img']
    });
    item.append($('<div>',{
      'class': 'background-type', css: {'background-image': 'url('+arts[i]['img']+')'}
    }));
    item.click(function(){
      var img = $(this).attr('data-address');
      backgroundPaletChange(img);
    });
    elem.append(item);
  }
};

var addToArts = function(arts){
  const elem = $('#art-select');
  if(arts) {
    elem.html(' ');
  }
  for(var i in arts) {
    if(!arts.hasOwnProperty(i)){
      continue;
    }
    var item = $('<div>', {
      'class': "art-item-select",
      'data-address': arts[i]['img'],
      'data-width': arts[i]['w'],
      'data-height': arts[i]['h']
    });
    item.append($('<div>',{
      'class': 'background-type', css: {'background-image': 'url('+arts[i]['img']+')'},
    }));
    elem.append(item);
  }
};

var LG = {};
LG.layersNum = 10;

LG.addDroppable = function () {
  $('.target-container').droppable({
    hoverClass: "drop-hover",
    drop: function (event, ui) {
      var mover = $(ui.draggable);
      var layer = LG.layersNum;
      var left = ui.position.left;
      var top =  ui.position.top;
      if(mover.css('z-index')!="auto"){
        layer=parseInt(mover.css('z-index'));
      }else{
        LG.layersNum++;
        left = left-300;
        top = top-100;
      }
      var item = {
        img:mover.attr('data-address'),
        position: {left: left, top: top, w: parseInt(mover.attr('data-width')), h: parseInt(mover.attr('data-height')), layer: layer},
        index: mover.attr('id') ? parseInt(mover.attr('id').split('-')[1]):-1
      };
      Palet.reDrawItem(item);
    }
  });
};

var toolsDrawer=function(data){
  var clicked = function(i){
    var id = $('.target-container > .art-item.selected').attr('id');
    if(!id){
      return;
    }
    var index = id.split('-')[1];
    data[i].clicked(index);
  };
  var Temps = {
    div: '<div class="palet-item"><div title="{title}" class="palet-logo {logo}" data-title="{text}"></div></div>'
  };
  var wrapper = $(this);
  for (var i = 0; i < data.length; i++) {
    var tab = $(Temps.div.replace(/\{text}/gi,data[i].text)
        .replace(/\{logo}/gi,data[i].logo)
        .replace(/\{title}/gi,data[i].text))
        .appendTo(wrapper);
    tab.click(clicked.bind(null,i));
  }
};
var colorPaletDrawer = function (data, cb) {
  var clicked = function(target,caly, e){
    $(this).siblings().removeClass('selected');
    $(this).addClass('selected');

    if(caly){
      caly.call(this,target,e);
    }
  };
  var Temps = {
    color: '<div class="color-palet-item" data-color="{color}" style="background-color: {color};{border};"></div>'
  };
  var wrapper = $(this);
  for (var i = 0; i < data.length; i++) {
    var tab = $(Temps.color.replace(/\{color}/gi,'#'+data[i].color)
        .replace(/\{border}/gi,data[i].border?data[i].border:""))
        .appendTo(wrapper);
    tab.click(clicked.bind(tab,data[i].target,cb));
  }
  return {
    changeColor:function(color){
      clicked.call(wrapper.find('.color-palet-item[data-color="'+color+'"]'),null);
    },
    getSelected:function(){
      return wrapper.find('.color-palet-item.selected').attr('data-color');
    }
  };
};

fc.categorySelected=function(input){
  $(this).siblings('.selected').removeClass('selected');
  $(this).addClass('selected');
  var items = null;

  switch(input){
    case "shapes":
        var preA = fc.address+'img/template/fcicons/logoDesign/motifs/shapes/';
      items = [{img:preA+'1.svg',w:32,h:30},
        {img:preA+'2.svg',w:60,h:52},
        {img:preA+'3.svg',w:85,h:42},
        {img:preA+'4.svg',w:58,h:58},
        {img:preA+'5.svg',w:50,h:50},
        {img:preA+'6.svg',w:92,h:38},
        {img:preA+'7.svg',w:54,h:76}];
      break;
    case "animals":
      preA = fc.address+'img/template/fcicons/logoDesign/motifs/animals/';
      items = [{img:preA+'1.svg',w:70,h:82},
        {img:preA+'2.svg',w:78,h:85},
        {img:preA+'3.svg',w:50,h:52},
        {img:preA+'4.svg',w:50,h:70},
        {img:preA+'5.svg',w:50,h:41},
        {img:preA+'6.svg',w:70,h:34},
        {img:preA+'7.svg',w:50,h:45},
        {img:preA+'8.svg',w:50,h:47},
        {img:preA+'9.svg',w:50,h:40},
        {img:preA+'10.svg',w:50,h:47},
        {img:preA+'11.svg',w:70,h:55},
        {img:preA+'12.svg',w:50,h:70},
        {img:preA+'13.svg',w:70,h:43},
        {img:preA+'14.svg',w:90,h:31},
        {img:preA+'15.svg',w:60,h:49},
        {img:preA+'16.svg',w:50,h:55},
        {img:preA+'17.svg',w:60,h:31},
        {img:preA+'18.svg',w:50,h:47},
        {img:preA+'19.svg',w:50,h:50},
        {img:preA+'20.svg',w:50,h:57},
        {img:preA+'21.svg',w:50,h:42},
        {img:preA+'22.svg',w:50,h:64},
        {img:preA+'23.svg',w:50,h:67}
      ];
      break;
    case "floral":
      preA = fc.address+'img/template/fcicons/logoDesign/motifs/floral/';
      items = [{img:preA+'1.svg',w:25,h:28},
        {img:preA+'2.svg',w:34,h:80},
        {img:preA+'3.svg',w:25,h:15}];
      break;
    case "human":
      preA = fc.address+'img/template/fcicons/logoDesign/motifs/human/';
      items = [{img:preA+'1.svg',w:50,h:52},
        {img:preA+'2.svg',w:50,h:55},
        {img:preA+'3.svg',w:50,h:53},
        {img:preA+'4.svg',w:60,h:25},
        {img:preA+'5.svg',w:61,h:16},
        {img:preA+'6.svg',w:50,h:60}
      ];
      break;
    case "royal":
      preA = fc.address+'img/template/fcicons/logoDesign/motifs/royal/';
      items = [{img:preA+'1.svg',w:82,h:95},
        {img:preA+'2.svg',w:70,h:77},
        {img:preA+'3.svg',w:50,h:64},
        {img:preA+'4.svg',w:50,h:80},
        {img:preA+'5.svg',w:50,h:32},
        {img:preA+'6.svg',w:40,h:42},
        {img:preA+'7.svg',w:50,h:33},
        {img:preA+'8.svg',w:50,h:50},
        {img:preA+'9.svg',w:21,h:71},
        {img:preA+'10.svg',w:40,h:45},
        {img:preA+'11.svg',w:35,h:42},
        {img:preA+'12.svg',w:30,h:38},
        {img:preA+'13.svg',w:40,h:32}
      ];
      break;
    case "football":
      preA = fc.address+'img/template/fcicons/logoDesign/motifs/football/';
      items = [{img:preA+'1.svg',w:74,h:95},
        {img:preA+'2.svg',w:83,h:112},
        {img:preA+'3.svg',w:50,h:49},
        {img:preA+'4.svg',w:58,h:97},
        {img:preA+'5.svg',w:71,h:96},
        {img:preA+'6.svg',w:78,h:97},
        {img:preA+'7.svg',w:75,h:96}
      ];
      break;
    case "text":
      preA = fc.address+'img/template/fcicons/logoDesign/motifs/text/';
      items = [
        {img:preA+'Normal/club1.svg',w:167,h:54},
        {img:preA+'Normal/club2.svg',w:155,h:55},
        {img:preA+'Normal/club3.svg',w:138,h:54},
        {img:preA+'Normal/club4.svg',w:173,h:54},
        {img:preA+'Normal/fc1.svg',w:98,h:43},
        {img:preA+'Normal/fc2.svg',w:91,h:45},
        {img:preA+'Normal/fc3.svg',w:83,h:45},
        {img:preA+'Normal/fc4.svg',w:98,h:42},
        {img:preA+'Normal/football1.svg',w:303,h:75},
        {img:preA+'Normal/football2.svg',w:275,h:70},
        {img:preA+'Normal/football3.svg',w:223,h:67},
        {img:preA+'Normal/football4.svg',w:311,h:75},
        {img:preA+'Normal/official1.svg',w:271,h:70},
        {img:preA+'Normal/official2.svg',w:257,h:71},
        {img:preA+'Normal/official3.svg',w:203,h:64},
        {img:preA+'Normal/official4.svg',w:281,h:70},
        {img:preA+'Normal/royal1.svg',w:205,h:60},
        {img:preA+'Normal/royal2.svg',w:197,h:63},
        {img:preA+'Normal/royal3.svg',w:156,h:57},
        {img:preA+'Normal/royal4.svg',w:212,h:60},
        {img:preA+'Normal/team1.svg',w:183,h:56},
        {img:preA+'Normal/team2.svg',w:176,h:58},
        {img:preA+'Normal/team3.svg',w:141,h:53},
        {img:preA+'Normal/team4.svg',w:185,h:56}
      ];
      break;
    case "other":
      preA = fc.address+'img/template/fcicons/logoDesign/motifs/extra/';
      items = [{img:preA+'1.svg',w:34,h:34},
        {img:preA+'2.svg',w:50,h:64},
        {img:preA+'3.svg',w:50,h:47},
        {img:preA+'4.svg',w:50,h:51},
        {img:preA+'5.svg',w:50,h:60},
        {img:preA+'6.svg',w:30,h:68},
        {img:preA+'7.svg',w:50,h:50}
      ];
      break;
    default :
      items=[];
  }
  addToArts(items);

  switch(input) {
    case "typea":
      preA = fc.address+'img/template/fcicons/logoDesign/Badges/1/';
      items = [{img:preA+'B1-1.svg',w:200,h:200},
        {img:preA+'B1-2.svg',w:200,h:200},
        {img:preA+'B1-3.svg',w:200,h:200},
        {img:preA+'B1-4.svg',w:200,h:200},
        {img:preA+'B1-5.svg',w:200,h:200},
        {img:preA+'B1-6.svg',w:200,h:200}
      ];
      break;
    case "typeb":
      preA = fc.address+'img/template/fcicons/logoDesign/Badges/2/';
      items = [{img:preA+'B2-1.svg',w:200,h:200},
        {img:preA+'B2-2.svg',w:200,h:200},
        {img:preA+'B2-3.svg',w:200,h:200},
        {img:preA+'B2-4.svg',w:200,h:200},
        {img:preA+'B2-5.svg',w:200,h:200},
        {img:preA+'B2-6.svg',w:200,h:200},
        {img:preA+'B2-7.svg',w:200,h:200},
        {img:preA+'B2-8.svg',w:200,h:200}
      ];
      break;
    case "typec":
      preA = fc.address+'img/template/fcicons/logoDesign/Badges/3/';
      items = [{img:preA+'B3-1.svg',w:200,h:200},
        {img:preA+'B3-2.svg',w:200,h:200},
        {img:preA+'B3-3.svg',w:200,h:200},
        {img:preA+'B3-4.svg',w:200,h:200},
        {img:preA+'B3-5.svg',w:200,h:200},
        {img:preA+'B3-6.svg',w:200,h:200},
        {img:preA+'B3-7.svg',w:200,h:200},
        {img:preA+'B3-8.svg',w:200,h:200},
        {img:preA+'B3-9.svg',w:200,h:200},
        {img:preA+'B3-10.svg',w:200,h:200},
        {img:preA+'B3-11.svg',w:200,h:200},
        {img:preA+'B3-12.svg',w:200,h:200}
      ];
      break;
    case "typed":
      preA = fc.address+'img/template/fcicons/logoDesign/Badges/4/';
      items = [{img:preA+'B4-1.svg',w:200,h:200},
        {img:preA+'B4-2.svg',w:200,h:200},
        {img:preA+'B4-3.svg',w:200,h:200},
        {img:preA+'B4-4.svg',w:200,h:200},
        {img:preA+'B4-5.svg',w:200,h:200},
        {img:preA+'B4-6.svg',w:200,h:200},
        {img:preA+'B4-7.svg',w:200,h:200}
      ];
      break;
    case "typee":
      preA = fc.address+'img/template/fcicons/logoDesign/Badges/5/';
      items = [{img:preA+'B5-1.svg',w:200,h:200},
        {img:preA+'B5-2.svg',w:200,h:200},
        {img:preA+'B5-3.svg',w:200,h:200},
        {img:preA+'B5-4.svg',w:200,h:200},
        {img:preA+'B5-5.svg',w:200,h:200},
        {img:preA+'B5-6.svg',w:200,h:200}
      ];
      break;
    default :
      if(items.length==0){
        items=[];
      }else{
        items=null;
      }
  }
  addToBackgrouds(items);

  $('.art-item-select').draggable({
    helper: artDragHelper.bind(null,false),
    cursorAt: {top: 30, left: 30},
    cursor: 'pointer',
    revert: "invalid",
    appendTo: ".section-logodesign"
  });

};
var changeFontType=function(){
  return {
    changeType:function(url){
      var elem = $('#fontTypeContainer');
      elem.find('.text-type-item').removeClass('selected');
      if(url.indexOf('Normal')!=-1){
        elem.removeClass('disabled');
        elem.find('.normal').addClass('selected');
      }else if(url.indexOf('CurvedUp')!=-1){
        elem.removeClass('disabled');
        elem.find('.curved-top').addClass('selected');
      }else if(url.indexOf('CurvedDown')!=-1){
        elem.removeClass('disabled');
        elem.find('.curved-down').addClass('selected');
      }else{
        elem.addClass('disabled');
      }
    },
    getSelected:function(){
      var elem = $('#fontTypeContainer');
      var items =elem.find('.text-type-item.selected');
      if(items.length){
        return items.attr('data-type');
      }
      return null;
    }
  };
};
var PalletSettings = function(){
  var colorList =[
    {color:"e91b25"},{color:"ff3413"},{color:"f7cc32"},{color:"71b933"},{color:"103ae8"},{color:"220852"},
    {color:"fb7279"},{color:"ffa13f"},{color:"fad471"},{color:"eefa7c"},{color:"7b92f2"},{color:"7a5fb0"},
    {color:"ffffff",border:"border:1px solid black"},{color:"a5a5a5"},{color:"808080"},{color:"515151"},{color:"404040"},{color:"000000"}
  ];

  this.slid = $('.jsSlider').slider({
    min: 0,
    value:1,
    max: 10,
    slide: function(event,ui){
      setTimeout(function(){
        $('.jsValue').html(ui.value);
        itemPaletChange();
      },0);
    }
  });
  this.slid.changeValue=function(value){
    this.slider('value',value);
    $('.jsValue').html(value);
  };
  this.ground = colorPaletDrawer.call($('#groundColor'),colorList,itemPaletChange);
  this.border = colorPaletDrawer.call($('#borderColor'),colorList,itemPaletChange);
  this.fontType = changeFontType();
};
var paletSettings = new PalletSettings();

fc.initLogoSettings=function(data,ismobile){
  if(data && data!='' && !ismobile) {
    LG.layersNum=10+Palet.loadData(data);
  }
  var backCats = [
    {logo:'typea'},{logo:'typeb'},{logo:'typec'},{logo:'typed'},{logo:'typee'}
  ];
  var artCats = [
    {logo:'shapes'},{logo:'animals'},{logo:'floral'},{logo:'human'},
    {logo:'royal'},{logo:'football'},{logo:'text'},{logo:'other'}
  ];

  $('#save-logo').click(function(){
    var data = Palet.convertToText();
    Palet.getImage(function(img){
      $.ajax({
        url: fc.address + 'teamlogos/saveTeamLogo',
        method: 'POST',
        data: 'img='+ img + '&teamLogoData=' + btoa(data)
      }).success(function (d) {
        fc.showServerPrompt(true,d);
        d = fc.parseLegacyResponse(d);
        if(d.status=='success'){
          setTimeout(function(){
            location.href = fc.address+'setting?section=logo';
          },300);
        }
      });
    });
  });
  if(fc.response.userInfo['User']['group_id']=="1"){
    $('#save-db-logo').show().click(function(){
      var data = Palet.convertToText();
      Palet.getImage(function(img){
        var da = 'img='+ img + '&TeamlogodbData=' + btoa(data);
        if(fc.response.data.Teamlogodb && fc.response.data.Teamlogodb.id){
          da+='&id='+fc.response.data.Teamlogodb.id;
        }
        $.ajax({
          url: fc.address + 'Teamlogodbs/saveTeamlogodb',
          method: 'POST',
          data:da
        }).success(function (d) {
        });
      });
    });
    $('#save-preview').show().click(function(){
      var data = Palet.convertToText();
      Palet.getImage(function(img){
        console.log("salam");
      });
    });  }

  $('#remove-logo').click(function(){
    var data = '';
    $.ajax({
      url: fc.address + 'teamlogos/saveTeamLogo',
      method: 'POST',
      data: 'teamLogoData=' + data
    }).success(function () {
      d = fc.parseLegacyResponse(d);
      if(d.status=='success') {
        location = location.href;
      }
    });
  });


  fc.toggleItems($('.setting-toggle'),function(){
    $('.color-palet').hide();
    var target = $(this).attr('data-target');
    $('#'+target).show();
  });

  fc.toggleItems($('.background-toggle'),function(){
    var elem = $(this);
    var tar = elem.attr('data-target');
    var target = $('.categorys');
    target.html(' ');
    if(tar=='art-selection'){
      for(var i in artCats) {
        if(!artCats.hasOwnProperty(i)){
          continue;
        }
        var item = $('<div class="category-item ' + artCats[i].logo + '-logo-icon logo-design-icon"></div>');
        item.click(fc.categorySelected.bind(item,artCats[i].logo));
        target.append(item);
      }
    }else{
      for(i in backCats) {
        if(!backCats.hasOwnProperty(i)){
          continue;
        }
        item = $('<div class="category-item ' + backCats[i].logo + '-logo-icon logo-design-icon"></div>');
        item.click(fc.categorySelected.bind(item,backCats[i].logo));
        target.append(item);
      }
    }
    $('.category-item:eq(0)').trigger('click');
  });
  $('.background-toggle.selected').trigger('click');

  //colorPaletDrawer.call($('#groundColor'),colorList,backgroundPaletChange);

  $('.nano').nanoScroller({
    alwaysVisible: true,
    preventPageScrolling: true,
    scroll: 'bottom'
  });

};

$(function(){
  if(!fc.response.data['Teamlogo']){
    fc.response.data['Teamlogo']={
      data:''
    }
  }
  $('.text-type-item').click(function(){
    $('.text-type-item').removeClass('selected');
    $(this).addClass('selected');
    itemPaletChange();
  });
  if(fc.response.data['Teamlogodb']){
    fc.initLogoSettings(fc.response.data['Teamlogodb']['data'],fc.response.data['Teamlogodb']['ismobile']);
  }else{
    fc.initLogoSettings(fc.response.data['Teamlogo']['data'],fc.response.data['Teamlogo']['ismobile']);
  }
  var initial = 0;
  if(location.search) {
    var section = location.search.split('=')[1];
    if(section=='logo'){
      initial=2;
    }
  }
  fc.tabContentBuilder.call($('.section-tabs'), [
    {name: lang.personalInfo, btnImgClass: 'tab-icon info-icon', target: 'section-general-info'},
    {name: lang.securitySettings, btnImgClass: 'tab-icon amniati-icon', target: 'section-security'},
    {name: lang.logoDesign, btnImgClass: 'tab-icon logo-icon', target: 'section-logodesign'}
  ],{before:false,initial:initial}, function (target) {
    $('.animation-height').height(TABHEIGHT[target].height);
    $('.content').height(140+TABHEIGHT[target].height);
    $('.jsSection').hide();

    setTimeout(function(){
      $('.jsSection.'+target).show();
    },300);
  });

  var itemPalet = [
    {text:lang.logoClose,logo:"forward-icon",clicked:function(index){ Palet.changeOrder({index:index},1);}},
    {text:lang.logoBack,logo:"backward-icon",clicked:function(index){ Palet.changeOrder({index:index},-1);}},
    {text:lang.remove,logo:"remove-icon",clicked:function(index){ Palet.removeItem({index:index});}},
    {text:lang.mirrorLogo,logo:"forward-icon",clicked:function(index){ Palet.setMirror({index:index});}}
  ];
  toolsDrawer.call($(".palet-container"),itemPalet);


  LG.addDroppable();

  window.ParsleyValidator
      .addValidator('sameas', function (value, same) {
        var val = $('#'+same).val();
        return val === value;
      }, 32);
  var elem = $('.team-info-sec');
  elem.find('.teamname').html(fc.response.userInfo['User']['teamname']);
  loadLogoIntoDiv([{
    src: fc.getTeamLogo(),
    div: elem.find('.logo-150')
  }]);
  $('#openTeamnamePop').click(function(){
    fc.dialog({
      title:lang.changeTeamName,
      message: lang.changeTeamnameBody,
      form: /*'<form id="forgotForm" class="form-horizontal" autocomplete="off" style="line-height: 36px;" method="post">'+*/
      '<div class="form-group form-validation-relative">'+
      '<label for="newname">'+lang.newName+':</label>'+
      '<input id="newname" type="text" class="form-control" name="newname"'+
      'data-parsley-required data-parsley-required-message="'+lang.newNameReq+'"'+
      'data-parsley-pattern ="^.{3,25}$" data-parsley-pattern-message="'+lang.newNameLen+'">'+
      '<div class="error-sign" title="">!'+
      '<div class="validation-mes"></div>'+
      '</div></div><!--</form>-->',
      callback:function(e){
        if(!e){
          return;
        }
        $.ajax({
          url: fc.address + 'users/settingChangeTeamname',
          method: 'POST',
          data: 'teamName=' + e['newname'],
          success: function(d){
            fc.showServerPrompt(true,d);
            d=fc.parseLegacyResponse(d);
            if(d.status=='success') {
              window.location.href = fc.address + 'users/setting';
            }
          }
        });
      }
    },[{}])
  });

  fc.InfoFormSubmit();
  fc.passFormSubmit();
  fc.emailFormSubmit();
});

fc.InfoFormSubmit=function(){
  Calendar.setup({
    inputField: "formBirthday",   // id of the input field
    button: "formBirthday",   // trigger for the calendar (button ID)
    ifFormat: "%Y/%m/%d",       // format of the input field
    dateType: 'jalali',
    weekNumbers: false,
    langNumbers: true
  });

  var cont = $('#info-from');
  if(fc.response.data.userInfo!=null) {
    var infos = fc.response.data.userInfo;
    cont.find('#formName').val(infos['name']);
    cont.find('#formFamily').val(infos['family']);
    if (infos['Language'] == "en") {
      cont.find('#formEng').prop("checked", true);
    } else if (infos['Language'] == "ar"){
      cont.find('#formArab').prop("checked", true);
    } else{
      cont.find('#formFarsi').prop("checked", true);
    }
    if (infos['sex'] == "0") {
      cont.find('#formMan').prop("checked", true);
    } else {
      cont.find('#formWoman').prop("checked", true);
    }
    if(parseInt(infos['birthday'])>0)
      cont.find('#formBirthday').val(fc.convertFromTimeStamp(infos['birthday']));
    else {
      console.log("salam");
      cont.find('#formBirthday').val("");
    }
    cont.find('#formState').val(infos['country']);
    cont.find('#formAddress').val(infos['address']);
    cont.find('#formPhone').val(infos['cellphone']);
  }

  fc.initParsleyForm(cont).subscribe('parsley:form:success', function () {
    var name= cont.find('#formName').val();
    var family= cont.find('#formFamily').val();
    var gender= 0 ;
    if(cont.find('#formWoman').is(':checked')){
      gender =1;
    }
    var lang= 'fa' ;
    if(cont.find('#formEng').is(':checked')){
      lang ='en';
    }else if(cont.find('#formArab').is(':checked')){
      lang ='ar';
    }
    var birth = fc.convertToTimeStamp(cont.find('#formBirthday').val());
    var state = cont.find('#formState').val();
    var address = cont.find('#formAddress').val();
    var phone = cont.find('#formPhone').val();
    $.ajax({
      url: fc.address + 'userinfos/updateUserInfo',
      method: 'POST',
      data: 'name='+name + '&family=' + family + '&sex=' + gender+ '&birthday=' + birth
      + '&cellphone=' + phone + '&country=' + state+ '&address=' + address + '&lang=' + lang
    }).success(function (d) {
      cont.find('.btn-ok.ladda-button').ladda('stop');
      fc.showServerPrompt(false,d);
    });
  });
};
fc.passFormSubmit=function(){
  var cont = $('.pass-form');
  fc.initParsleyForm(cont).subscribe('parsley:form:success', function () {
    var old= cont.find('#passOld').val();
    var newP= cont.find('#passNew').val();

    $.ajax({
      url: fc.address + 'users/settingChangeUserPassword',
      method: 'POST',
      data: 'currentPassword='+old + '&newPassword=' + newP
    }).success(function (d) {
      cont.find('.btn-ok.ladda-button').ladda('stop');
      fc.showServerPrompt(false,d);
    });
  });
};
fc.emailFormSubmit=function(){
  var cont = $('.email-from');
  fc.initParsleyForm(cont).subscribe('parsley:form:success',function(){
    var old= cont.find('#formEmailOld').val();
    var newE= cont.find('#formEmailNew').val();

    $.ajax({
      url: fc.address + 'users/settingChangeUserEmail',
      method: 'POST',
      data: 'currentusername='+old + '&newUsername=' + newE
    }).success(function (d) {
      cont.find('.btn-ok.ladda-button').ladda('stop');
      fc.showServerPrompt(false,d);
    });
  });
};
