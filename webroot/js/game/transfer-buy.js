// Encoding: UTF-8

var fc=fc || {};
var PaginateStart=0;
var serachTable=null;

var drawSlider = function(elem,imin,imax,sliderMin,sliderMax){
  elem.find('.slider').slider({
    range: true,
    values:[imin,imax],
    min: sliderMin || 20,
    max: sliderMax || 100,
    slide: function(event,ui){
      elem.find('.min').html(ui.values[0]);
      elem.find('.max').html(ui.values[1]);
    }
  });
  elem.find('.min').html(imin);
  elem.find('.max').html(imax);

};
var getPlayerAge=function() {
  return [
    {   //should be first.!!!
      key: "age",
      name: lang.age
    },
    {   //should be first.!!!
      key: "overall_power",
      name: lang.overallPower
    }
  ];
};
var drawAllSliders = function(elem,data){
  elem.find('.search-slider').remove();
  for ( var i in data){
    var item = data[i];
    elem.prepend(
    '<div class="row search-slider" id="search-'+item.key+'">'+
    '<div class="col-sm-10">'+
    '<div class="min"></div>'+
    '<div class="slider"></div>'+
    '<div class="max"></div>'+
    '</div>'+
    '<div class="col-sm-2 text-left">'+
      item.name+
    '</div></div>');
    var sliderMax = 100;
    var sliderMin = 20;
    if(item.key=="age"){
      sliderMax=45;
      sliderMin=15;
      item.min=15;
      item.max=45;
    }
    if(item.key=="talent"){
      sliderMax=10;
      sliderMin=2;
      item.min=2;
      item.max=10;
    }
    if(item.key=="overall_power"){
      sliderMax=3000;
      sliderMin=200;
      item.min=200;
      item.max=3000;
    }
    drawSlider($('#search-'+item.key),item.min || 20,item.max || 100,sliderMin,sliderMax);
  }
};
var updateTable =function(d){
  var arr = d.data.map(function(item,index){
    var data = item;

    return [index+1,
      fc.POSITIONS[data['position']],
      data['name'],
      data['coin_price'],
      data['diamond_price'],
      data
    ];
  });
  serachTable.api().rows().remove().draw();
  serachTable.api().rows.add(arr).draw();
  fc.toggleItems($(".player-select"),function() {
    console.log("clicked");
    fc.fillPlayerData(serachTable.api().data()[parseInt($(this).find('td:eq(0)').html().trim()) - 1][5],'buy');
  });
};
var initSearchCard=function(){
  $('.icon-toggle').click(function(){
    if(!$(this).hasClass('selected')){
      $(this).addClass('selected');
    }else{
      $(this).removeClass('selected');
    }
  });

  var posReverse = {MD:"MID",ST:"ATT",DF:"DEF",GK:"GK"};
  var t = fc.getPlayerSpecialTalents({ position: posReverse[$(".position-btn").not('.selected').html().trim()]});
  drawAllSliders($(".special-talent"),t);

  $(".position-btn").click(function(){
    $(".position-btn").addClass('selected');
    $(this).removeClass('selected');
    $(".player-position").html($(this).html());
    var posReverse = {MD:"MID",ST:"ATT",DF:"DEF",GK:"GK"};
    var data = fc.getPlayerSpecialTalents({ position: posReverse[$(this).html().trim()]});
    drawAllSliders($(".special-talent"),data);
  });

  fc.toggleItems($(".skill-select-btn"),function(){
    $(this).children().first().addClass("green-gradiant");
    $(this).siblings().children('.green-gradiant').removeClass("green-gradiant");

    $('.search-card-body div.talent').hide();
    $(".search-card-body").find('.'+$(this).data('target')).fadeIn(300)
  });
  var searchElem=$('#search-card');
  fc.initParsleyForm($('#search-form')).subscribe('parsley:form:success', function () {
    var minPrice = searchElem.find('#start-amount').val() || 0;
    var maxPrice = searchElem.find('#end-amount').val() || 0;
    if(maxPrice<minPrice){
      fc.inform({message:lang.inputRangeIsWrong});
      return;
    }
    $.ajax({
      url: fc.address + 'Userplayers/searchUserplayer',
      method: 'POST',
      data: (function () {
        var res = "";
        var data=fc.getPlayerGeneralTalents();
        for (var i in data) {
          var item = data[i];
          var contDiv = $('#search-' + item.key);
          res += 'min' + item.key + '=' + contDiv.find('.min').html() + '&';
          res += 'max' + item.key + '=' + contDiv.find('.max').html() + '&';
        }
        var posReverse = {MD:"MID",ST:"ATT",DF:"DEF",GK:"GK"};
        var positionTemp=posReverse[$(".player-position").html().trim()];
        var items = fc.getPlayerSpecialTalents({position: positionTemp});
        for (i in items) {
          item = items[i];
          contDiv = $('#search-' + item.key);
          res += 'min' + item.key + '=' + contDiv.find('.min').html() + '&';
          res += 'max' + item.key + '=' + contDiv.find('.max').html() + '&';
        }
        items = getPlayerAge();
        for (i in items) {
          item = items[i];
          contDiv = $('#search-' + item.key);
          res += 'min' + item.key + '=' + contDiv.find('.min').html() + '&';
          res += 'max' + item.key + '=' + contDiv.find('.max').html() + '&';
        }

        PaginateStart=12;
        res+='length=12&start=0&position='+positionTemp;
        res+='&minPrice='+minPrice;
        res+='&maxPrice='+maxPrice;
        var type="both";

        if(searchElem.find('.icon-toggle.coin-icon').hasClass('selected')) {
          type="coin";
        }
        if(searchElem.find('.icon-toggle.Diamond-icon').hasClass('selected')) {
          if(type=="coin"){
            type="both"
          }else{
            type="diamond";
          }
        }
        res+='&priceType='+type;
        return res;
      })(),
      success:function (d) {
        d = fc.parseLegacyResponse(d);
        searchElem.find('.btn').ladda('stop');
        if (d.status === 'success' && d.data) {
          updateTable(d);
        } else if (d.message) {
          fc.inform(d);
        }
      },
      fail: function () {
        searchElem.find('.btn').ladda('stop');
        fc.inform({status: 'fail', message: lang.error || 'error'});
      }
    });
  });
  drawAllSliders($('.general-talent'),fc.getPlayerGeneralTalents());
  drawAllSliders($('.general-info'),getPlayerAge());
};
var initTransferManager = function(){
  var info = fc.response.data['transfermanager'];
  var elem = $('#transferManager');
  if(info && info.name){
    elem.find('.card-header').addClass('level-color-'+info['level']);
    elem.find('.top-header span').html(info['name']);
    elem.find('.right-header .type').html(info['level']);
    loadImageIntoDiv(
      [
        {src:fc.getStaffByLevel('Transfermanager',info['level']),
          div:elem.find('.right-header .staff-card-avatar')}
      ]);
    elem.find('.trainer-section-info .num:eq(0)').html(info['max_transfer']);
    elem.find('.trainer-section-info .num:eq(1)').html(info['done_transfer']);
    if(info['fee_diamond']=="0") {
      elem.find('.money-show .money').html(fc.beautyPrice(info['fee_coin']));
      elem.find('.money-show').append('<span class="icon-20 coin-icon" style="float: left"></span>');
    }else{
      elem.find('.money-show .money').html(info['fee_diamond']);
      elem.find('.money-show').append('<span class="icon-20 Diamond-icon" style="float: left"></span>');
    }
  }else{
    elem.find('.card-body').prepend('<a href="'+fc.address+'staff?staff=Transfermanager'+'" class="text-center" style="position: absolute; width: 100%; top: 30px">' +
        '<div class="btn btn-ok btn-lg">'+lang.employ+'</div></a> ');
    elem.find('.trainer-section-info').css('visibility','hidden');
    elem.find('.card-header').addClass('level-color-G');
    elem.find('.top-header span').html(lang.shouldEmploy);
  }
  var list = fc.response.data['userplayerTransferList'];

  $('#transfer-archive').dataTable({
    "paging":false,
    "order": [[ 1, "asc" ]],
    "info":false,
    "language":{
      emptyTable:lang.noTransferHistory
    },
    "scrollY":"162px",
    "data":list.map(function(data){
      return [data.name, data['sellerTeam'], data['fee_coin'], data['time'],data];
    }),
    "columns":[
      { "title":lang.player,"width": "130px" },
      { "title":lang.fromTeam,"width": "150px" },
      { "title":lang.price,"width": "90px" },
      { "title":lang.date,"width": "75px" }
    ],
    "rowCallback": function( row, data ) {
      $(row).find("td:eq(0)").css('text-align','right');
      $(row).find("td:eq(1)").css('text-align','right');
      if(data[4]['fee_coin']!=0) {
        $(row).find("td:eq(2)").html('<span>'+fc.beautyPrice(data[4]['fee_coin'])+
        '</span><div class="icon-20 coin-icon-dark" style="display:inline-block; float:left; margin-right: 4px"></div>');
      }else{
        $(row).find("td:eq(2)").html('<span>'+data[4]['fee_diamond']+
        '</span><div class="icon-20 Diamond-icon-dark" style="display:inline-block; float:left; margin-right: 4px"></div>');
      }
      $(row).find("td:eq(2)").addClass("td-money");
      var d = new Date(parseInt($(row).find("td:eq(3)").html()) * 1000);
      $(row).find("td:eq(3)").html( d.getJalaliFullYear() + '/' + d.getJalaliMonth() + '/' + d.getJalaliDate());
    },
    initComplete: function () {
      $('#transfer-archive_filter').remove();

      var container = '#transfer-archive';
      $(container + '_wrapper .dataTables_scrollBody').css('width', 481);
      $(container + '_wrapper .dataTables_scrollHeadInner').css({'padding-left': 0, 'padding-right': 15, width: 449});
      $(container + '_wrapper .dataTables_scrollHeadInner table').css({width: '100%'});

      $(container + '_wrapper .dataTables_scroll').addClass('nano');
      $(container + '_wrapper .dataTables_scrollBody').addClass('nano-content');
      $(container + '_wrapper .dataTables_scrollBody').addClass('nano-content').css('overflow-y', 'scroll');
      $(container + '_wrapper .dataTables_scroll').nanoScroller({
        alwaysVisible: true,
        preventPageScrolling: true
      });
    },drawCallback: function () {
      var container = '#transfer-archive';
      $(container + '_wrapper .dataTables_scrollBody').css('width', 481);
      $(container + '_wrapper .dataTables_scrollHeadInner').css({'padding-left': 0, 'padding-right': 15, width: 449});
      $(container + '_wrapper .dataTables_scrollHeadInner table').css({width: '100%'});

      $(container + '_wrapper .dataTables_scroll').addClass('nano');
      $(container + '_wrapper .dataTables_scrollBody').addClass('nano-content');

      $(container + '_wrapper .dataTables_scroll').nanoScroller({
        alwaysVisible: true,
        preventPageScrolling: true
      });
    }
  });

};
$(function(){
  fc.setSelectedTab(3,0);

  initSearchCard();

  initTransferManager();


  serachTable = $('#player-search-list').dataTable({
    "paging":false,
    "order": [[ 1, "asc" ]],
    "info":false,
    "language":{
      emptyTable:lang.noPlayerFound
    },
    "data":fc.response.data['userplayerSaleList'].map(function(item,index){
      item['Userplayer']['kit']=item['Team']['homekit'];
      var data = item['Userplayer'];

      return [index+1,
        fc.POSITIONS[data['position']],
        data['name'],
        data['coin_price'],
        data['diamond_price'],
        data
      ];
    }),
    "scrollY":"272px",
    "columns":[
      { "title":"  ","width": "25px" },
      { "title":lang.palyerPosition,"width": "39px" },
      { "title":lang.playerName,"width": "217px" },
      { "title":lang.price,"width": "162px" }
    ],
    "rowCallback": function( row, data ) {
      $(row).addClass("player-select");
      $(row).addClass(data[1]);
      $(row).find("td:eq(1)").addClass("color-"+data[1]);
      $(row).find("td:eq(2)").css("text-align","right");
      if(data[5]['isCaptain']) {
        $(row).find("td:eq(2)").append('<div class="cell-captain"></div>');
      }
      if(data[5].injury!="0") {
        $(row).find("td:eq(2)").append('<div class="cell-injury"></div>');
      }
      if(data[3] && data[3]!=0) {
        $(row).find("td:eq(3)").html('<span>'+fc.beautyPrice(data[3])+'</span><div class="icon-20 coin-icon-dark" style="display:inline-block; float:left;"></div>');
      }else{
        $(row).find("td:eq(3)").html('<span>'+data[4]+'</span><div class="icon-20 Diamond-icon-dark" style="display:inline-block; float: left;"></div>');
      }
      $(row).find("td:eq(3)").addClass("td-money");
    },
    initComplete: function () {
      $('#player-search-list_filter').remove();
      const container = '#player-search-list';
      $(container + '_wrapper .dataTables_scrollBody').css('width', 481);
      $(container + '_wrapper .dataTables_scrollHeadInner').css({'padding-left': 0, 'padding-right': 15, width: 449});
      $(container + '_wrapper .dataTables_scrollHeadInner table').css({width: '100%'});

      $(container + '_wrapper .dataTables_scroll').addClass('nano');
      $(container + '_wrapper .dataTables_scrollBody').addClass('nano-content');
      $(container + '_wrapper .dataTables_scrollBody').addClass('nano-content').css('overflow-y', 'scroll');
      $(container + '_wrapper .dataTables_scroll').nanoScroller({
        alwaysVisible: true,
        preventPageScrolling: true
      });

      fc.toggleItems($(".player-select"),function() {
        fc.fillPlayerData(serachTable.api().data()[parseInt($(this).find('td:eq(0)').html().trim()) - 1][5],'buy');
      });
    },
    drawCallback: function () {
      const container = '#player-search-list';
      $(container + '_wrapper .dataTables_scrollBody').css('width', 481);
      $(container + '_wrapper .dataTables_scrollHeadInner').css({'padding-left': 0, 'padding-right': 15, width: 449});
      $(container + '_wrapper .dataTables_scrollHeadInner table').css({width: '100%'});

      $(container + '_wrapper .dataTables_scroll').addClass('nano');
      $(container + '_wrapper .dataTables_scrollBody').addClass('nano-content');

      $(container + '_wrapper .dataTables_scroll').nanoScroller({
        alwaysVisible: true,
        preventPageScrolling: true
      });
    }
  });
});