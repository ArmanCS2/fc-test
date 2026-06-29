const heights={
  'online-payment':648,
  'card2card':822,
  'fishebanki':848,
  'phone':628,
  'paymentList':752
};
function InsertOnlinePayment(amount,elem)
{
  $.ajax({
    type: "POST",
    url: fc.address+'banks/goToBank',
    data: 'money=' + amount,
    success: function(response)
    {
      elem.ladda('stop');
      var data = fc.parseLegacyResponse(response);
      if(data.status=='success') {
        GoToBank(amount,data.data);
      } else if (data.message) {
        fc.inform(data);
      }
    }
  });
}

function GoToBank(amount,ResNum)
{
  var params = new Array();
  params['Amount'] = amount;
  params['MID'] = '2989';
  params['ResNum'] = ResNum;
  params['RedirectURL'] = 'http://www.profc.ir/banks/index';

  var method = "post";
  var path = "https://sep.shaparak.ir/Payment.aspx";
  var form = document.createElement("form");
  form.setAttribute("method", method);
  form.setAttribute("action", path);

  for (var key in params)
  {
    var hiddenField = document.createElement("input");
    hiddenField.setAttribute("type", "hidden");
    hiddenField.setAttribute("name", key);
    hiddenField.setAttribute("value", params[key]);

    form.appendChild(hiddenField);
  }

  document.body.appendChild(form);
  form.submit();
}

fc.paymentList = function(response){
  $(this).html(' ');
  var Temps = {
    list: "<div class='payment-list' style='direction: rtl'>{header}{content}</div>",
    item: '<div class="clearfix jsItem"><div class="number no-overflow"><input type="checkbox" class="oneTick" data-id="{payment_id}">{number}</div>' +
    '<div class="card-number no-overflow">{cardNumber}</div>' +
    '<div class="coin-number no-overflow">{coin}</div>' +
    '<div class="payment-list-time no-overflow">{paymentTime}</div>' +
    '<div class="refrence-number no-overflow">{refrenceNumber}</div>' +
    '<div class="payment-type no-overflow">{paymentType}</div>' +
    '<div class="payment-state no-overflow">{paymentState}</div>' +
    '<div class="payment-delete no-overflow">'+lang.remove+'</div></div>',
    header:'<div class="fheader clearfix"><div class="number">'+lang.num+'</div>' +
    '<div class="card-number">'+lang.cardNum+'</div>' +
    '<div class="coin-number">'+lang.coin+'</div>' +
    '<div class="payment-list-time">'+lang.date+'</div>' +
    '<div class="refrence-number">'+lang.refrenceNum+'</div>' +
    '<div class="payment-type">'+lang.paymentMehtod+'</div>' +
    '<div class="payment-state">'+lang.state+'</div>' +
    '<div class="payment-delete">'+lang.remove+'</div></div>'
  };
  var list = '';
  var types={
    0:lang.online,
    1:lang.card2card,
    2:lang.bankFish,
    3:lang.phonePayment
  };
  var states={
    0:lang.waiting,
    1:lang.accepted
  };
  var data=response['data'];
  for(var i in data){
    if(!data.hasOwnProperty(i)){continue;}
    var item = data[i];
    list += Temps.item.replace(/\{number}/gi,parseInt(i)+1)
        .replace(/\{cardNumber}/gi,item['Bank']['accountnum'] || item['Bank']['fishbank'] || '-')
        .replace(/\{coin}/gi,item['Bank']['money']  || '-')
        .replace(/\{paymentTime}/gi,fc.convertFromTimeStamp(item['Bank']['paidtime']))
        .replace(/\{refrenceNumber}/gi,item['Bank']['tracecode'] || '-')
        .replace(/\{paymentType}/gi,types[item['Bank']['type']])
        .replace(/\{paymentState}/gi,states[item['Bank']['state']])
        .replace(/\{payment_id}/gi,item['Bank']['id'] || '-')
  }
  var header = Temps.header;
  var tt ='';
  if(data){
    tt = Temps.list.replace(/\{header}/gi, header)
      .replace(/\{content}/gi, list);
  }else{
    tt = Temps.list.replace(/\{header}/gi, header)
      .replace(/\{content}/gi, '<div style="width: 100%">'+(lang.noPayment || 'no payment')+'</div>');
  }
  $(this).html(tt);
  setTimeout(function(){
    $(this).parent().nanoScroller({
      alwaysVisible: true,
      preventPageScrolling: true
    });
  }.bind(this),1000);
};


$(function(){
  if(fc.response && fc.response.message && fc.response.message !== '' && fc.response.message !== 'Done'){
    fc.inform(fc.response);
  }
  window.ParsleyValidator
    .addValidator('lessthan', function (value, same) {
        var elem = $('#'+same);
        var val = elem.val() || elem.html();
        value = parseInt(value.replace(/,/gi,''));
        return parseInt(value) <= parseInt(val);
    }, 32);

  fc.setSelectedTab(5);  // select top menu

  $('#gem-converter').on('input',function(){
    var res = parseInt($(this).val().replace(/,/gi,''))*6000;
    $('.gem-converter-result').html(fc.getHumanNumber(res ||0));
  }).trigger('input');

  fc.initParsleyForm($('#gem-convert-form'),false,{my: "right", at: "right"}).subscribe('parsley:form:success', function (e) {
    var value = parseInt($('#gem-converter').val().replace(/,/gi,''));
    $.ajax({
      url: fc.address+'users/convertCredit',
      method: 'POST',
      data: 'diamond='+value
    }).success(function(resp){
      e.$element.find('.btn-ok.ladda-button').ladda('stop');
      var data = fc.parseLegacyResponse(resp);
      if(data.status=="fail"){
        fc.showNotEnoughCoinDialog('diamond');
      } else if (data.status === 'success') {
        fc.inform(data);
      }
    });
  });

  $('#online-gem').on('input',function(){
    var res = parseInt($(this).val());
    var gift = Math.ceil(1.42*res - 3)-res;
    $('.online-gem-gift').html(gift>0?gift:0);
    $('.online-gem-price').html(fc.beautyPrice(Math.floor(res*0.2*1000) || 0));
  }).trigger('input');

  fc.initParsleyForm($('#online-gem-form')).subscribe('parsley:form:success', function (e) {
    var price = parseInt($('.online-gem-price').html().replace(/,/gi,''));
    InsertOnlinePayment(price*10, e.$element.find('.btn-ok.ladda-button')); // we should send rial to server.
  });

  $('.user-id').html(fc.response['userInfo'] && fc.response['userInfo']['User'] ? fc.response['userInfo']['User']['id'] : '');

  $('#card-gem-price').on('input',function(){
    var res = parseInt($(this).val());
    $('#card-gem-number .gem-number').html(res);
  }).trigger('input');

  fc.initParsleyForm($('#card-gem-form')).subscribe('parsley:form:success', function (e) {
    var money = $('#card-gem-price').val();
    var date = fc.convertToTimeStamp($('#payment-date').val());
    var card = $('#card-number').val();
    $.ajax({
      url: fc.address+'banks/submitPayment',
      method: 'POST',
      data: 'type=1&money='+money+'&paidtime='+date+'&fishbank=1'
      +'&bankname=card'+'&tracecode=0'+'&accountnum='+card
    }).success(function(data){
      e.$element.find('.btn-ok.ladda-button').ladda('stop');
      data = fc.parseLegacyResponse(data);
      if (data.status === 'success') {
        fc.inform(data);
      } else if (data.message) {
        fc.inform(data);
      }
    });
  });

  $('#fish-gem-price').on('input',function(){
    var res = parseInt($(this).val());
    $('#fish-gem-number .gem-number').html(res);
  }).trigger('input');

  fc.initParsleyForm($('#fish-gem-form')).subscribe('parsley:form:success', function (e) {
    var money = $('#fish-gem-price').val();
    var date = fc.convertToTimeStamp($('#payment-date2').val());
    var card = $('#fish-hesab').val();
    $.ajax({
      url: fc.address+'banks/submitPayment',
      method: 'POST',
      data: 'type=2&money='+money+'&paidtime='+date+'&fishbank=1'
      +'&bankname=fish'+'&tracecode=0'+'&accountnum='+card
    }).success(function(data){
      e.$element.find('.btn-ok.ladda-button').ladda('stop');
      data = fc.parseLegacyResponse(data);
      if (data.status === 'success') {
        fc.inform(data);
      } else if (data.message) {
        fc.inform(data);
      }
    });
  });

  $('.jsRemove').click(function(){
    var arr =[];
    var body = $(this).parents('.message-body');
    var list = body.find('.oneTick');
    list.each(function(index,item){
      if($(item).prop('checked')) {
        arr.push($(item).attr('data-id'));
      }
    });
    $.ajax({
      url:fc.address+'banks/deletePayment',
      method:'POST',
      data:'ids='+arr.join(',')
    }).success(function(){
      $('.paymentList .jsShow').trigger('click');
    });
  });

  $('.paymentList .jsShow').click(function(e){
    e.preventDefault();
    var start = $('#inbox_date_input1').val();
    var end = $('#inbox_date_input2').val();
    var d = new Date();
    var week = new Date(d.getFullYear(), d.getMonth(), d.getDate()-7 );
    if(!start){
      start = '0';
    }
    if(!end){
      end = '0';
    }
    end = fc.convertToTimeStamp(end);
    start = fc.convertToTimeStamp(start);
    $.ajax({
      url: fc.address+'banks/showUserPaymentList',
      method: 'POST',
      data: 'starttime='+start+'&endtime='+end
    }).success(function(data){
      data = fc.parseLegacyResponse(data);
      fc.paymentList.call($('.message-box-container > .nano-content'),data);
    });
  }).trigger('click');
  var isChanging=false;
  fc.toggleItems($('.staff-type-card'), function(){
    if(isChanging){
      return;
    }
    isChanging=true;
    var type = $(this).attr('id');
    $('.content').height(heights[type]+90);
    $('.change-wrapper').height(heights[type]);
    $('.change.jsselected').removeClass('jsselected');
    setTimeout(function(){
      $('.change.' + type).addClass('jsselected');
      isChanging=false;
    },300);
  });

  Calendar.setup({
    inputField     :    "payment-date",   // id of the input field
    button         :    "payment-date",   // trigger for the calendar (button ID)
    ifFormat       :    "%Y/%m/%d",       // format of the input field
    dateType	     :	  'jalali',
    weekNumbers    :    false,
    langNumbers : true
  });
  Calendar.setup({
    inputField     :    "payment-date2",   // id of the input field
    button         :    "payment-date2",   // trigger for the calendar (button ID)
    ifFormat       :    "%Y/%m/%d",       // format of the input field
    dateType	     :	  'jalali',
    weekNumbers    :    false,
    langNumbers : true
  });
  Calendar.setup({
    inputField     :    "inbox_date_input1",   // id of the input field
    button         :    "inbox_date_input1",   // trigger for the calendar (button ID)
    ifFormat       :    "%Y/%m/%d",       // format of the input field
    dateType	     :	  'jalali',
    weekNumbers    :    false,
    langNumbers : true
  });

  Calendar.setup({
    inputField     :    "inbox_date_input2",   // id of the input field
    button         :    "inbox_date_input2",   // trigger for the calendar (button ID)
    ifFormat       :    "%Y/%m/%d",       // format of the input field
    dateType	     :	  'jalali',
    weekNumbers    :    false,
    langNumbers : true
  });
});
