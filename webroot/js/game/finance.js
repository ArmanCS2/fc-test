// Encoding: UTF-8


var getFinanceAndShow=function(obj,cb){
  var parts = obj.start.split('/');
  var temp= JalaliDate.jalaliToGregorian(parseInt(parts[0]), parseInt(parts[1]), parseInt(parts[2]));
  var d = new Date(temp[0], temp[1]-1, temp[2],0,0,0,0);
  obj.start = Math.round(d.getTime()/1000);

  parts = obj.end.split('/');
  temp= JalaliDate.jalaliToGregorian(parseInt(parts[0]), parseInt(parts[1]), parseInt(parts[2]));
  d = new Date(temp[0], temp[1]-1, temp[2],0,0,0,0);
  obj.end = Math.round(d.getTime()/1000)+24*3600; //one day

  $.ajax({
    url: fc.address+'finances/getFinance',
    method: 'POST',
    data: 'type='+obj.type+'&service='+obj.service+'&startDate='+obj.start+'&endDate='+obj.end+'&currency='+obj.currency
  }).success(function(d) {
    d = fc.parseLegacyResponse(d);
    if(cb){
      cb.call(null);
    }
    var l = '';
    if(!d.data){
      $('.content').height($('.main-window').outerHeight() + 76);
      d.data=[];
    }
    for(var i=0;i<d.data.length;i++) {
      var item = d.data[i];
      var des = new Date(parseInt(item['time'])*1000);
      var str = des.getJalaliFullYear()+'/'+ (des.getJalaliMonth()+1)+'/'+ des.getJalaliDate()+' '+ des.getHours()+':'+ des.getMinutes();
      var color = 'finance-blue-dark';
      if(item['type']=='charge' && item['currency']=='diamond'){
        color = 'finance-green-dark';
      }else if(item['type']=='charge' && item['currency']=='coin'){
        color='finance-blue-dark';
      }else if(item['type']=='income'  && item['currency']=='diamond'){
        color='finance-green';
      }else{
        color = 'finance-blue';
      }
      l += '<div class="parent-select finance-row clearfix '+color+'">' +
          '<div class="number">'+(parseInt(i)+1)+'</div>' +
      '<div class="type">'+lang[item['type']]+'</div>' +
      '<div class="subject">'+(lang[item['service']] || '')+'</div>' +
      '<div class="detail no-overflow" title="'+item['description']+'">'+item['description']+'</div>' +
      '<div class="price text-left"><span>'+fc.getHumanNumber(item['amount'])+
      '</span><div class="icon-20 '+(item["currency"]=='coin'?'coin':'Diamond')+'-icon-dark" data-currency="diamond" style="display:inline-block;float:left;margin-right:4px;"></div></div>' +
      '<div class="account text-left"><span>'+fc.getHumanNumber(item['newamount'])+
      '</span><div class="icon-20 '+(item["currency"]=='coin'?'coin':'Diamond')+'-icon-dark" data-currency="diamond" style="display:inline-block;float:left;margin-right:4px;"></div></div>' +
      '<div class="time text-left" style="direction: ltr">'+str+'</div></div>';
    }
    if(l==''){
      l= '<div class="empty-row">'+lang.noTransactionInRange+'</div>'
    }
    $('.finance-list .nano-content').html($(l).tooltip());
    $('.finance-list').nanoScroller({
      alwaysVisible: true,
      preventPageScrolling: true
    });
    const elementi = $('.plot-container');
    if(d.data.length==0){
      fc.initChart(elementi[0],null,{showLegend:true},true);
      return;
    }
    var financeChart = [];
    var types={
      coin:d.data[0].currency=='coin'?0:1,
      diamond:d.data[0].currency=='coin'?1:0,
    };
    for(i=0;i<d.data.length;i++) {
      if(!d.data.hasOwnProperty(i)){
        continue;
      }
      var transaction=d.data[i];
      if(!financeChart[types[transaction.currency]]) {
        var color1 = transaction.currency=='coin'?'#f3e060':'#73be47';
        financeChart[types[transaction.currency]] = {
          name: transaction.currency=='coin'?lang.coin:lang.diamond, data: [], color: color1,
          dataLabels: {
            enabled: true,
            backgroundColor: color1,
            borderColor: "#fff",
            borderRadius: 12,
            borderWidth: 2,
            crop: false,
            overflow: "none",
            color: "#fff",
            y: 15
          }
        };
      }
      financeChart[types[transaction.currency]].data.push([new Date(parseInt(transaction.time) * 1000), parseInt(transaction.newamount)]);
    }

    elementi.html('');
    fc.initChart(elementi[0],financeChart,{showLegend:true},true);
  });

};

var initHeaderSection = function(){
  $('#docType').selectmenu({
    width: 105
  });
  $('#docService').selectmenu({
    width: 105
  });
  Calendar.setup({
    inputField     :    "startDate",   // id of the input field
    button         :    "startDate",   // trigger for the calendar (button ID)
    ifFormat       :    "%Y/%m/%d",       // format of the input field
    dateType	     :	  'jalali',
    weekNumbers    :    false
  });

  Calendar.setup({
    inputField     :    "endDate",   // id of the input field
    button         :    "endDate",   // trigger for the calendar (button ID)
    ifFormat       :    "%Y/%m/%d",  // format of the input field
    dateType	     :	  'jalali',
    weekNumbers    :    false
  });
  var d = new Date();
  var week = new Date(d.getFullYear(), d.getMonth(), d.getDate()-7 );
  $('#endDate').val(d.getJalaliFullYear()+'/'+ (d.getJalaliMonth()+1)+'/'+ d.getJalaliDate());
  $('#startDate').val(week.getJalaliFullYear()+'/'+ (week.getJalaliMonth()+1)+'/'+ week.getJalaliDate());
  $('.form-inline .icon-20').click(function(){
    if($(this).hasClass('selected')){
      $(this).removeClass('selected');
    }else {
      $(this).addClass('selected');
    }
  });
  var elem =$('.form-inline button');
  elem.ladda();
  $('.finance-list').nanoScroller({
    alwaysVisible: true,
    preventPageScrolling: true
  });

  elem.click(function(e){
    e.preventDefault();
    var start = $('#startDate').val();
    var end = $('#endDate').val();
    var type = $('#docType').selectmenu().val();
    var service = $('#docService').selectmenu().val();
    var currency = $('.form-inline .icon-20.selected');
    if(currency.length==0){
      currency='all';
    }else if(currency.length==2){
      currency='all';
    }else{
      currency=currency.attr('data-currency');
    }
    getFinanceAndShow({
      start:start,
      end:end,
      type:type,
      service:service,
      currency:currency
    },function(){
      elem.ladda('stop');
    });
  }).trigger('click');
};

$(function(){
  fc.setSelectedTab(0,4);
  initHeaderSection();
});