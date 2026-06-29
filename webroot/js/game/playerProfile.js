// Encoding: UTF-8
var fc = fc || {};

fc.redrawPlayerInfo=function(){
  console.log("redrawing");
  var teamname = fc.response.data['Team']['User']['teamname'];
  fc.fillPlayerData(fc.response.data['Userplayer'],teamname==fc.response['userInfo']['User']['teamname']?'sell':'buy');

  $('.card-header .team-name').html(teamname);
  loadLogoIntoDiv([{
    src: fc.getTeamLogo(),
    div: $('.left-header .logo-150')
  }]);
  $('.price-box.salary .price').html(fc.beautyPrice(fc.response.data['Userplayer']['salary']));
  $('.price-box.stim-price .price').html(fc.beautyPrice(fc.response.data['Userplayer']['cost']));

  if(parseInt(fc.response.data['Userplayer']['state'])==2){
    if(fc.response.data['Userplayer']['coin_price']!='0'){
      $('.player-price').append('<div class="price-box sell-price"><div class="item">'+
      'قیمت:'+
      '</div><div class="item"><div class="highlight"> <div class="price">'+ fc.beautyPrice(fc.response.data['Userplayer']['coin_price']) +
      '</div><div class="icon-20 coin-icon" style="float: left"></div></div> </div> </div>' );
    }else if(fc.response.data['Userplayer']['diamond_price']!='0'){
      $('.player-price').append('<div class="price-box sell-price"><div class="item">'+
      'قیمت:'+
      '</div><div class="item"><div class="highlight"> <div class="price">'+ fc.response.data['Userplayer']['diamond_price'] +
      '</div><div class="icon-20 Diamond-icon" style="float: left"></div></div> </div> </div>' );
    }else{
      $('.sell-price').remove();
    }
  }else if(parseInt(fc.response.data['Userplayer']['state'])==3){
    $('.sell-price').remove();
    $('.card-narrow-footer').hide();
  } else{
    $('.sell-price').remove();
  }
};

$(function(){
  playerTrainCharts = [];
  var g =0;
  for(var type in fc.response.data['Userplayertrainchart']) {
    var chart=fc.response.data['Userplayertrainchart'][type];
    playerTrainCharts[g] = {
      name: type, data: [], color: fc.colorDB[type],
      dataLabels: {
        enabled: true,
        backgroundColor: fc.colorDB[type],
        borderColor: "#fff",
        borderRadius: 12,
        borderWidth: 2,
        crop: false,
        overflow: "none",
        color: "#fff",
        y: 15
      }
    };
    for (i in chart) {
      playerTrainCharts[g].data.push([(parseInt(chart[i]['time']) * 1000), parseInt(chart[i]['newvalue'])]);
    }
    g++;
  }
  fc.initChart($('#playerChart')[0],playerTrainCharts,{showLegend:true});

  var transferHistory = $('#transfer-history').dataTable({
    "paging":false,
    "order": [[ 1, "asc" ]],
    "info":false,
    "language":{
      emptyTable:lang.noTransferHistory
    },
    data: fc.response.data['Userplayertransfer'].map(function(item){
      return[
        item['sellerTeam'],
        item['buyerTeam'],
        item.fee_coin,
        item.time,
        item
      ];
    }),
    "scrollY":"200px",
    "columns":[
      { "title":lang.fromTeam,"width": "130px" },
      { "title":lang.toTeam,"width": "130px" },
      { "title":lang.price,"width": "100px" },
      { "title":lang.date,"width": "90px" }
    ],
    "rowCallback": function( row, data ) {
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
      $('#transfer-history_filter').remove();
      var container = '#transfer-history';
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
      var container = '#transfer-history';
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

  for(var i in fc.response.data['Matchevent']){
    $('.stat-item.'+i+' .number').html(fc.response.data['Matchevent'][i]);
  }


  fc.redrawPlayerInfo();
});