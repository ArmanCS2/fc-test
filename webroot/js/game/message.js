/**
 * Created by Hamid on 2/11/2015.
 */
var Mes = {
  inbox : null,
  outbox : null,
  support: null
};

$(function(){
  Mes.inbox = new fc.Message('inbox');
  Mes.outbox = new fc.Message('outbox');
  Mes.support = new fc.Message('support');

  fc.tabContentBuilder.call($('.section-tabs'), [
    {name: lang.newMessage, btnImgClass: 'tab-icon newmessage-icon', target: 'compose'},
    {name: lang.recivedMessage+(fc.response['userInfo']['messages']>0?'<span class="res-mes">('+fc.response['userInfo']['messages']+')</span>':''), btnImgClass: 'tab-icon inbox-icon', target: 'inbox'},
    {name: lang.sentMessage, btnImgClass: 'tab-icon outbox-icon', target: 'outbox'},
    {name: lang.supportMessage+(fc.response['userInfo']['issue']>0?'<span class="res-mes">('+fc.response['userInfo']['issue']+')</span>':''), btnImgClass: 'tab-icon supportmes-icon', target: 'support'}
  ],{before:false,initial:1,fromSearch:true}, function (target) {
    $('.message-card').hide();
    $('.message-card.'+target).show();
    if(target!='compose') {
      Mes[target].showList();
    }
  });

  tinymce.init({
    selector: "#mesContent",
    theme: "modern",
    statusbar : false,
    plugins: [
      "autolink link charmap preview hr anchor pagebreak",
      "visualblocks visualchars",
      "nonbreaking contextmenu directionality",
      "emoticons paste textcolor colorpicker textpattern"
    ],
    directionality:'rtl',
    toolbar1: "undo redo | styleselect bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link | forecolor backcolor emoticons",
    menubar: false,
    height : "286",
    toolbar_items_size: 'small',
    setup: function(editor) {
      editor.on('init', function () {
        setTimeout(function() {
          $('.content').height($('.main-window').outerHeight() + 76);
        },100);
      });
    }
  });
  function reGetSearch(){
    const elem = $('#reciever');
    var inp = elem.val();
    if(!inp){
      return;
    }
    $.ajax({
      type: "POST",
      url: fc.address + "users/searchUser",
      data: 'start=0&length=10&userIdentifier=' + inp,
      success: function (response) {
        response = fc.parseLegacyResponse(response);
        fc.searchResult.call(elem,response['data'],function(id,name){
          elem.val(name);
        });
      }.bind(this)
    })
  }
  var handle=null;
  $('#reciever').bind('input',function(){
    if(handle){
      clearTimeout(handle);
    }
    handle=setTimeout(reGetSearch,600);
  });
  var btnSend = $('.jsSend');
  btnSend.ladda();
  btnSend.click(function(){
    btnSend.ladda('start');
    if($(this).hasClass('conversation')){
      body = tinyMCE.activeEditor.getContent();
      var elementM = $('#mesConversation');
      var id = elementM.attr('data-message-id');
      var type = elementM.attr('data-message-type');
      var content = encodeURIComponent(body);
      if(type=='support') {
        Mes['support'].sendMessage(id, content, btnSend);
      }else{
        Mes['inbox'].sendMessage(id, content, btnSend);
        Mes['outbox'].sendMessage(id, content, btnSend);
      }
    }else {
      var body = tinyMCE.get('mesContent').getContent();
      var reciever = $('#reciever').val();
      var subject = $('#subject').val();

      $.ajax({
        url: fc.address + 'messages/sendMessage',
        method: 'POST',
        data: 'toTeamName=' + reciever + '&subject=' + subject + '&content=' + encodeURIComponent(body)
      }).success(function (d) {
        btnSend.ladda('stop');
        d = fc.parseLegacyResponse(d);
        if(d['status']=='success') {
          $('#reciever').val(' ');
          $('#subject').val(' ');
        }
        fc.inform(d);
      });
    }
  });
  var removeBtn = $('.remove.btn');
  removeBtn.ladda();
  removeBtn.click(function(){
    removeBtn.ladda('start');
    var body = $(this).parents('.message-body');
    var type = 'outbox';
    if(body.parent().hasClass('inbox')){
      type='inbox';
    }else if(body.parent().hasClass('support')){
      type='support';
    }
    var list = body.find('.oneTick');
    var arr=[];
    list.each(function(index,item){
      if($(item).prop('checked')) {
        arr.push(parseInt($(item).parent().parent().attr('data-message-id')));
      }
    });
    Mes[type].removeItem(arr,removeBtn);
  });
});