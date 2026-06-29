// Encoding: UTF-8

var fc=fc || {};

var initTransferManager = function(){
  var info = fc.response.data.transfermanager;
  var ground = fc.response.data.transferbuildingInfo;
  var elem = $('#transferManager');
  if(info && info.name){
    elem.find('.card-header').addClass('level-color-'+info['level']);
    elem.find('.top-header span').html(info['name']);
    elem.find('.right-header .type').html(info.level);
    loadImageIntoDiv(
        [
          {src:fc.getStaffByLevel('Transfermanager',info['level']),
            div:elem.find('.right-header .staff-card-avatar')}
        ]);
    elem.find('.trainer-section-info .num:eq(0)').html(info.max_transfer);
    elem.find('.trainer-section-info .num:eq(1)').html(info.done_transfer);
    if(info.fee_diamond=="0") {
      elem.find('.money-show .money').html(fc.beautyPrice(info.fee_coin));
      elem.find('.money-show').append('<span class="icon-20 coin-icon" style="float: left"></span>');
    }else{
      elem.find('.money-show .money').html(info.fee_diamond);
      elem.find('.money-show').append('<span class="icon-20 Diamond-icon" style="float: left"></span>');
    }
  }else{
    elem.find('.card-body').prepend('<a href="'+fc.address+'staff?staff=Transfermanager'+'" class="text-center" style="position: absolute; width: 100%; top: 30px">' +
        '<div class="btn btn-ok btn-lg">'+lang.employ+'</div></a> ');
    elem.find('.trainer-section-info').css('visibility','hidden');
    elem.find('.card-header').addClass('level-color-G');
    elem.find('.top-header span').html(lang.shouldEmploy);
  }

  if (ground) {
    elem.find('.card-footer').addClass('level-color-'+ground.level);
    elem.find('.card-footer .left-footer .image-container').css('background-image', 'url('+fc.getBuildingByLevel('Transferbuilding',ground['level'])+')');
    elem.find('.card-footer .type').html(ground.level);
    elem.find('.card-footer .bot-footer span span').html(ground.transfer_tax + '%');
  }

  var sellList = fc.response.data.userplayerTransferListSell;

  $('#sell-archive').dataTable({
    "paging":false,
    "order": [[ 1, "asc" ]],
    "info":false,
    "language":{
      emptyTable:lang.noTransferHistory
    },
    "scrollY":"312px",
    "data": sellList.map(function(data,index){
      return [data.name, data.buyerTeam, data.fee_coin, data.time,data];
    }),
    "columns":[
      { "title":lang.player,"width": "130px" },
      { "title":lang.toTeam,"width": "150px" },
      { "title":lang.price,"width": "90px" },
      { "title":lang.date,"width": "75px" }
    ],
    "rowCallback": function( row, data ) {
      $(row).find("td:eq(0)").css("text-align","right");
      $(row).find("td:eq(1)").css("text-align","right");

      if(data[4].fee_coin!=0) {
        $(row).find("td:eq(2)").html('<span>'+fc.beautyPrice(data[4].fee_coin)+'</span><div class="icon-20 coin-icon-dark" style="display:inline-block;float:left;margin-right:4px;"></div>');
      }else{
        $(row).find("td:eq(2)").html('<span>'+data[4].fee_diamond+'</span><div class="icon-20 Diamond-icon-dark" style="display:inline-block;float:left;margin-right:4px;"></div>');
      }
      $(row).find("td:eq(2)").addClass("td-money");
      var d = new Date(parseInt($(row).find("td:eq(3)").html()) * 1000);
      $(row).find("td:eq(3)").html( d.getJalaliFullYear() + '/' + d.getJalaliMonth() + '/' + d.getJalaliDate());
    },
    initComplete: function () {
      $('#sell-archive_filter').remove();
      var container = '#sell-archive';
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
      var container = '#sell-archive';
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
  var arr = [];
  var g=1;
  for(var i in fc.response.data.userplayerList) {
    var data = fc.response.data.userplayerList[i];
    if (data.state == 2) {
      arr.push([g,fc.POSITIONS[data.position], data.name, data.coin_price, data.diamond_price,data]);
      g++;
    }
  }
  sellPlayerListTable = $('#player-for-sell').dataTable({
    "paging":false,
    "order": [[ 0, "asc" ]],
    "info":false,
    "language":{
      emptyTable:lang.noExcessPlayer
    },
    "scrollY":"312px",
    "data": arr,
    "columns":[
      { "title":"  ","width": "25px" },
      { "title":lang.palyerPosition,"width": "39px" },
      { "title":lang.playerName,"width": "217px" },
      { "title":lang.price,"width": "164px" }
    ],
    "rowCallback": function( row, data ) {
      $(row).attr('data-id',data[5].id);
      $(row).find("td:eq(1)").addClass("color-"+data[1]).css('color','#fff');
      $(row).find("td:eq(2)").css("text-align","right");

      $(row).on('click', function (d, e) {
        $(row).parent().find(".selected").removeClass("selected");
        $(row).addClass("selected");
        fc.fillPlayerData(d,'sell');
      }.bind(null, data[5]));

      if(data[5].isCaptain) {
        $(row).find("td:eq(2)").append('<div class="cell-captain"></div>');
      }
      if(data[5].injury!="0") {
        $(row).find("td:eq(2)").append('<div class="cell-injury"></div>');
      }
      if(data[3]!=0) {
        $(row).find("td:eq(3)").html('<span>'+fc.beautyPrice(data[3])+'</span><div class="icon-20 coin-icon-dark" style="display:inline-block;float:left;margin-right:4px;"></div>');
      }else{
        $(row).find("td:eq(3)").html('<span>'+data[4]+'</span><div class="icon-20 Diamond-icon-dark" style="display:inline-block;float:left;margin-right:4px;"></div>');
      }
      $(row).find("td:eq(3)").addClass("td-money");
    },
    initComplete: function () {
      $('#player-for-sell_filter').remove();
      var container = '#player-for-sell';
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
      var container = '#player-for-sell';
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

  $('.tab-container > div:eq(1)').hide();
  fc.toggleItems($('.selectable-tab'),function(){
    console.log($('.tab-container div:eq('+$(this).index()+')'));
    $('.tab-container > div').hide();
    $('.tab-container > div:eq('+$(this).index()+')').show();
  },'green-gradiant');

};
$(function(){
  fc.setSelectedTab(3,1);

  initTransferManager();

  fc.drawUserPlayerList(fc.response.data.userplayerList,function(e,data){
    fc.fillPlayerData(data,'sell');
  });
});