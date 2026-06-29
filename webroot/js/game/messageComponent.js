var fc = fc || {};
fc.Message = function (target){
  this.data = null;
  this.target = target;
  this.messages = [];
  this.submitBtn = null;
  this.gotData = 0;
  this.gettingData = false;
  this.url = fc.address + 'messages/' + target;
  this.translate={sender:{text:lang.sender,key:'sender'}};
  this.hasMore=false;
  if(target=='support'){
    this.url = fc.address+'issues/getIssueList';
    this.translate={sender:{text:lang.state,key:'sender'}};
  }else if(target=='outbox'){
    this.translate.sender.text=lang.reciver;
  }
  this.inboxContainer = $('.' + target + ' .message-box-container .nano-content');
  this.init();
};
fc.Message.prototype.initSupport=function(){
  //$('.js-remove').click(function(){
  //  var arr =[];
  //  var body = $(this).parents('.message-body');
  //  var type = 'support';
  //  var list = body.find('.oneTick');
  //  list.each(function(index,item){
  //    if($(item).prop('checked')) {
  //      arr.push(parseInt(Mes[type][index]['Issues']['id']));
  //      $(item).parent().parent().remove();
  //    }
  //  });
  //  $.ajax({
  //    url:fc.address+'issues/changeTicketStatus',
  //    method:'POST',
  //    data:'issueId='+arr.join(',')+'&state=5&priority=-'
  //  }).success(function(d){
  //    d=JSON.parse(d);
  //    console.log(d);
  //  })
  //});
  $('.js-save-ticket').click(function(){
    fc.dialog.call(this,{
      title:lang.newTicket,
      message:"",
      form:'<div class="vex-custom-field-wrapper">'+
      '<div class="vex-custom-input-wrapper"><label for="subject1">'+lang.category+'</label>' +
      '<select name="subject1" id="subject1">' +
      '<option value="5">'+lang.paymentProblem+'</option>' +
      '<option value="6">'+lang.penaltyProblem+'</option>' +
      '<option value="7">'+lang.helpProblem+'</option>' +
      '<option value="4">'+lang.otherProblem+'</option>' +
      '</select>' +
      '</div>'+
      '<div class="vex-custom-input-wrapper"><label for="subject2">'+lang.subject+'</label>' +
      '<input type="text" name="subject2" id="subject2">' +
      '</div>'+
      '<div class="vex-custom-input-wrapper"><textarea id="content1" name="content" style="width:100%"></textarea></div>'+
      '</div>',
      callback:function(data){
        if(!data){
          tinyMCE.get('content1').remove();
          return;
        }
        var bod = tinyMCE.get('content1').getContent();
        tinyMCE.get('content1').remove();
        var sub = data['subject1'];
        var sub2 = data['subject2'];
        $.ajax({
          url:fc.address+'issues/submitNewIssueByUser',
          method:'POST',
          data: 'explaination='+bod+'&issuecategoryid='+sub+'&subject='+sub2,
          success: function(){
            this.getDataFromServer();
          }.bind(this)
        });
      }.bind(this),
      afterOpen:function(){
        editor=tinymce.init({
          selector: "#content1",
          theme: "modern",
          statusbar : false,
          plugins: [
            "autolink link charmap preview hr anchor pagebreak",
            "visualblocks visualchars",
            "nonbreaking contextmenu directionality",
            "emoticons paste textcolor colorpicker textpattern"
          ],
          directionality:'rtl',
          toolbar1: "undo redo | styleselect bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link",
          toolbar2: "forecolor backcolor emoticons",
          menubar: false,
          toolbar_items_size: 'small'
        });
      }
    },[{color:'green'},{color:'red'}]);
  }.bind(this));
};
fc.Message.prototype.init=function(){
  if(this.target=='support'){
    this.initSupport();
    return;
  }
  Calendar.setup({
    inputField: this.target + "_date_input1",   // id of the input field
    button: this.target + "_date_input1",   // trigger for the calendar (button ID)
    ifFormat: "%Y/%m/%d",       // format of the input field
    dateType: 'jalali',
    weekNumbers: false,
    langNumbers: true
  });
  Calendar.setup({
    inputField: this.target + "_date_input2",   // id of the input field
    button: this.target + "_date_input2",   // trigger for the calendar (button ID)
    ifFormat: "%Y/%m/%d",       // format of the input field
    dateType: 'jalali',
    weekNumbers: false,
    langNumbers: true
  });
  $('#' + this.target + '_type').selectmenu({
    width: 105
  });
  var cont = $('.message-card.' + this.target + ' .form-inline');
  this.submitBtn = cont.find('.btn');
  fc.initParsleyForm(cont).subscribe('parsley:form:success',function () {
    var start = $('#' + this.target + '_date_input1').val() || '0';
    var end = $('#' + this.target + '_date_input2').val() || '0';
    var type = $('#' + this.target + '_type').selectmenu().val();
    this.getDataFromServer({
      start: start,
      end: end,
      type: type == '-1' ? JSON.stringify([0, 1]) : type
    });
  }.bind(this));
};
fc.Message.prototype.getDataFromServer=function(opt,append){
  if(this.gettingData){
    return;
  }
  this.gettingData = true;
  this.gotData = 1;
  if(!append) {
    var options = $.extend({
      start: '0',
      end: '0',
      type: JSON.stringify([0, 1])
    }, opt);
    if (options.start == '0') {
      var d = new Date();
      options.start = 0;
      options.end = fc.convertFromTimeStamp(d.getTime() / 1000);
    }
    if (options.start != 0) {
      options.start = fc.convertToTimeStamp(options.start);
    }
    options.end = fc.convertToTimeStamp(options.end) + 24 * 3600;
    this.options = options;
    var start=0;
    this.messages=[];
  }else{
    start = this.messages.length;
  }
  $.ajax({
    url: this.url,
    method: 'POST',
    data: 'length=20&type=' + this.options.type + '&start='+start+'&startdate=' + this.options.start + '&enddate=' + this.options.end
  }).success(function (d) {
    d = fc.parseLegacyResponse(d);
    if(this.submitBtn) {
      this.submitBtn.ladda('stop');
    }
    var myTeam = fc.response['userInfo']['User']['teamname'];
    d.data.sort(function(a,b){
      var lastMes = (a['Messagecontent'] || a['Issuetrack']).slice(-1)[0] || {content: ''};
      var temp = parseInt(lastMes.date);
      lastMes = (b['Messagecontent'] || b['Issuetrack']).slice(-1)[0] || {content: ''};
      var temp2 = parseInt(lastMes.date);
      return temp2 - temp;
    });
    for (var i in d.data) {
      if (!d.data.hasOwnProperty(i)) {
        continue;
      }
      var item = d.data[i];
      var lastMes = (item['Messagecontent'] || item['Issuetrack']).slice(-1)[0] || {content: ''};
      var temp = parseInt(lastMes.date);
      if(this.target=='support'){
        var toAddObj = {
          id: item['id'],
          number: parseInt(i) + 1 + start,
          sender: item['state'],
          subject: item['subject'],
          content: this.extractHeader(lastMes.content),
          time : temp,
          hasRead : item['state']!=0,
          Message : item
        };
      }else{
        toAddObj = {
          id: item['Message']['id'],
          number: parseInt(i) + 1 + start,
          sender: (item['Senderuser']['teamname'] == myTeam ? item['Receiveruser']['teamname'] : item['Senderuser']['teamname']) +' <span></span>',
          subject: item['Message']['subject'],
          content: this.extractHeader(lastMes.content),
          time: temp,
          hasRead: item['Message']['receiverstate'] == '1',
          Message : item
        };
      }
      this.messages.push(toAddObj);
    }
    this.hasMore = ((this.messages.length%20)==0);
    this.showList(append,start);
    this.gettingData=false;
  }.bind(this));
};
fc.Message.prototype.extractHeader=function(content){
  var regex = /(<([^>]+)>)/ig;
  var tt = content.replace(regex, "");
  if (tt.length > 30) {
    tt = tt.slice(0, 30) + '...';
  }

  return tt;
};
fc.Message.prototype.showList=function(append,startED){
  if(this.gotData==0){
    this.getDataFromServer();
    return;
  }
  var Temps = {
    list: "<div class='inbox' style='direction: rtl'>{header} </div>",
    item: '<div class="clearfix {color-class} jsItem" data-message-id="{id}"><div class="number"><input type="checkbox" class="oneTick">{number}</div>' +
    '<div class="sender no-overflow">{sender}</div>' +
    '<div class="subject no-overflow">{subject}</div>' +
    '<div class="mescontent no-overflow">{content}</div>' +
    '<div class="time no-overflow">{time}</div></div>',
    header:'<div class="fheader clearfix"><div class="number"><input type="checkbox" class="globalTick"></div>' +
    '<div class="sender">'+this.translate.sender.text+'</div>' +
    '<div class="subject">'+lang.subject+'</div>' +
    '<div class="mescontent">'+lang.messageBody+'</div>' +
    '<div class="time">'+lang.time+'</div></div>'
  };
  var tt = $(Temps.list.replace(/\{header}/gi, Temps.header));
  for(var i=0;i<this.messages.length;i++){
    var item = this.messages[i];
    if(!item){
      continue;
    }
    var tempItem = ($(Temps.item.replace(/\{number}/gi,item.number)
      .replace(/\{sender}/gi,item[this.translate.sender.key])
      .replace(/\{id}/gi,item.id)
      .replace(/\{subject}/gi,item.subject)
      .replace(/\{content}/gi,item.content)
      .replace(/\{time}/gi,fc.convertFromTimeStamp(item.time))
      .replace(/\{color-class}/gi,item['hasRead'] == true ? 'read' : 'unread')
      .replace(/\{type}/gi,"'"+this.target+"'")
      .replace(/\{index}/gi,item.number-1)).click(function(index,event) {
        if($(event.target).hasClass('oneTick')){
          return;
        }
        this.showDetail(index);
      }.bind(this,item.number - 1)
    ));
    if(item['Message']['Messagecontent'] && item['Message']['Messagecontent'].length>1) {
      tempItem.find('.sender span').html(item['Message']['Messagecontent'].length);
    }
    tt.append(tempItem);
  }
  this.inboxContainer.html(tt);
  this.inboxContainer.parent().nanoScroller({
    alwaysVisible: true,
    preventPageScrolling: true,
    scroll: append?'bottom':'top',
    scrollTop: append?(startED)*22:undefined,
    scrollBottom: append && this.messages.length.length==0?-10000:undefined
  }).bind('scrollend',function(){
    this.showMoreMessage();
  }.bind(this));
  $('.globalTick').change(function(){
    var state = $(this).prop('checked');
    $(this).parents('.nano-content').find('.oneTick').prop('checked',state);
  });
};
fc.Message.prototype.showMoreMessage=function(){
  if(!this.hasMore){
    return;
  }
  this.getDataFromServer(null,true);
};
fc.Message.prototype.showDetail=function(index){
  console.log(index);
  var Temps ={
    convItem :'<div class="conv-message-card {contentPos} drop-light-shadow">' +
    '<div class="message-header clearfix"><div class="convlogo"></div><div class="conv-sender">{name}</div><div class="conv-date">{date}</div> </div>' +
    '<div class="message-body">{message}</div></div>'
  };
  var obj = $('.message-card.mesdetail');
  $('.message-card').hide();
  obj.find('#conversation-list').html('');
  obj.show();
  var mes = this.messages[index];
  var list ='';
  if(mes['hasRead']==0 && this.target=='inbox') {
    this.changeState(index);
  }
  var myTeam = fc.response['userInfo']['User']['teamname'];
  obj.find('.message-header').html(mes['subject']);
  obj.find('.message-content').attr('data-message-id',mes['id']).attr('data-message-type',this.target);
  var listED = mes['Message']['Messagecontent'] || mes['Message']['Issuetrack'];
  for(var i in listED){
    if(!listED.hasOwnProperty(i)){
      return;
    }
    var item = listED[i];
    var User = null;
    var logo = '';
    if(this.target!='support' && item.id == mes['Message']['Senderuser']['id']){
      User = mes['Message']['Senderuser'];
    }else if(this.target!='support'){
      User = mes['Message']['Receiveruser'];
    }
    var dat = new Date( parseInt(item.date)* 1000);
    var temp = '<span>'+fc.convertFromTimeStamp(item.date) + '</span>' +
      '<span style="padding-left:20px;">' + dat.getHours() +':' +dat.getMinutes() + '</span>';
    if(this.target=='support'){
      var tempItem = $(Temps.convItem.replace(/\{contentPos}/gi, (myTeam == item['teamname'] ? 'content-right' : 'content-left'))
        .replace(/\{name}/gi, item['teamname'])
        .replace(/\{date}/gi, temp)
        .replace(/\{message}/gi, item.content));
    }else {
      tempItem = $(Temps.convItem.replace(/\{contentPos}/gi, (myTeam == User['teamname'] ? 'content-right' : 'content-left'))
        .replace(/\{name}/gi, User['teamname'])
        .replace(/\{date}/gi, temp)
        .replace(/\{message}/gi, item.content));
      loadLogoIntoDiv([{
        src: fc.getTeamLogo(User),
        div: tempItem.find('.convlogo')
      }]);
    }
    obj.find('#conversation-list').append(tempItem);
  }
  obj.find('.nano').nanoScroller({
    alwaysVisible: true,
    preventPageScrolling: true,
    scroll: 'bottom'
  });

  tinymce.init({
    selector: "#mesConversation",
    theme: "modern",
    statusbar: false,
    plugins: [
      "autolink link charmap preview hr anchor pagebreak",
      "visualblocks visualchars",
      "nonbreaking contextmenu directionality",
      "emoticons paste textcolor colorpicker textpattern"
    ],
    directionality:'rtl',
    toolbar1: "undo redo | styleselect bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link | forecolor backcolor emoticons",
    menubar: false,
    height : "110",
    toolbar_items_size: 'small'
  });
};
fc.Message.prototype.changeState=function(index){
  $.ajax({
    url: fc.address + 'messages/changeStateMessage',
    method: 'POST',
    data: 'messageIds=' + [this.messages[index].id] + '&state=read',
    success: function(){
      this.messages[index]['hasRead']=true;
    }.bind(this)
  });
};
fc.Message.prototype.getMessageById=function(id){
  for(var i=0;i<this.messages.length;i++){
    if(this.messages[i] && this.messages[i]['id']==id){
      return i;
    }
  }
  return -1;
};
fc.Message.prototype.sendMessage=function(id,content,btnSend){
  var index = this.getMessageById(id);
  if(index==-1){
    return;
  }
  var sendUrl = 'messagecontents/reply';
  var sendData = 'messageId='+id + '&content=' + content;
  if(this.target=='support'){
    sendUrl = 'issuetracks/saveReply';
    sendData = 'issueId='+id + '&replycontent=' + content+'&state=0';
  }
  $.ajax({
    url: fc.address + sendUrl,
    method: 'POST',
    data: sendData,
    success: function (d) {
      btnSend.ladda('stop');
      d = fc.parseLegacyResponse(d);
      fc.inform(d);
      this.messages[index]['content'] = this.extractHeader(content);
      this.messages[index]['time'] = (new Date()).getTime() / 1000;
      if(this.target=='support'){
        this.messages[index]['Message']['Issuetrack'].push({
          'teamname': fc.response.userInfo['User']['teamname'],
          'content': content,
          'date': (new Date()).getTime() / 1000
        });
      }else{
        this.messages[index]['Message']['Messagecontent'].push({
          'user_id': fc.response.userInfo['User']['id'],
          'content': content,
          'date': (new Date()).getTime() / 1000
        });
      }
      this.showDetail(index);
    }.bind(this)
  });
};
fc.Message.prototype.removeItem=function(ids,btn){
  var removeUrl = 'messages/changeStateMessage';
  var toSaveData = 'messageIds='+ids.join(',')+'&state=delete';
  if(this.target=='support'){
    removeUrl = 'issues/changeTicketStatus';
    toSaveData = 'issueId='+ids.join(',')+'&state=5&priority=-';
  }
  $.ajax({
    url:fc.address+removeUrl,
    method:'POST',
    data:toSaveData,
    success:function(d){
      fc.showServerPrompt(true,d);
      btn.ladda('stop');
      d=fc.parseLegacyResponse(d);
      if(d.status=='success'){
        for(var i=0;i<ids.length;i++) {
          var index = this.getMessageById(ids[i]);
          this.messages[index] = null;
        }
        this.showList();
      }
    }.bind(this)
  })
};