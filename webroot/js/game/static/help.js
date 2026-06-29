// Encoding: UTF-8

var selectedKey=null;
var moving=false;
fc.collapse = function(e){
  if(moving){
    return;
  }
  moving=true;
  var elem = $(e.target);
  if(!elem.hasClass('outer')){
    elem=elem.parent();
  }
  if(elem.hasClass('colapsed')){
    elem.removeClass('colapsed');
    setTimeout(function(){
      elem.find('article').hide();
    },100);
  }else{
    elem.find('article').show();
    setTimeout(function(){
      elem.addClass('colapsed');
    },100);
  }
  setTimeout(function(){
    $('.topic-body').nanoScroller({
      alwaysVisible: true,
      preventPageScrolling: true
    });
    moving=false;
  },300);
};

function showHelpTopic($key,q){
  $('.topic').removeClass('selected');
  $('.'+$key).addClass('selected');
  selectedKey = $key;
  var template='<section class="outer" {id}><h3 onclick="fc.collapse(event)" >{question}</h3>'+
    '<article>{answer}</article></section>';

  var container='<p style="margin-top: 20px;">'+fc.topics[$key].desc.replace(/\{href:(.*),text:(.*)}/gi,function(match,p1,p2){
        return '<a href="'+fc.address+p1+'">'+p2+'</a>';
      })+'</p>';
  for(var i in fc.topics[$key].content) {
    var tempD = fc.topics[$key].content[i];
    objId=null;
    if(tempD[1]){
      var objId = tempD[1];
    }
    tempD = tempD[0];
    var parts = tempD.split('\n');
    var content='';
    for(var j=0;j<parts.length;j++){
      parts[j] = parts[j].replace(/\{src:(.*?)}/gi,function(match,p1){
        return '<img src="'+fc.address+p1+'">';
      });
      parts[j] = parts[j].replace(/\{href:(.*?),text:(.*?)}/gi,function(match,p1,p2){
        console.log(p1);
        return '<a href="'+fc.address+p1+'">'+p2+'</a>';
      });

      var tt = parts[j].split(':');
      if(tt.length>1 && tt[1].trim()){
        content += '<p><b>'+ tt[0] +' : </b>'+tt[1]+'</p>';
      }else {
        content += '<p>' + parts[j] + '</p>';
      }
    }
    container+=template.replace(/\{question}/gi,i)
        .replace(/\{answer}/gi,content);
    if(objId){
      container = container.replace(/\{id}/,'id="'+objId+'"');
    }else{
      container = container.replace(/\{id}/,'');
    }
  }
  $('#help-desc').html(container);
  $('#topicHeader').html(fc.topics[$key].title);
  if(q){
    $('#'+q).addClass('colapsed');
  }
  $('.topic-body').nanoScroller({
    alwaysVisible: true,
    preventPageScrolling: true
  }).nanoScroller({ scroll: 'top' });
}
function showSupportPage(e){
  e.preventDefault();
  fc.dialog({
    title:"تیکت جدید",
    message:"",
    form:'<div class="vex-custom-field-wrapper">'+
    '<div class="vex-custom-input-wrapper"><label for="subject1">دسته بندی</label>' +
    '<select name="subject1" id="subject1"><option value="0">متفرقه</option><option value="1">مدیریت</option></select>' +
    '</div>'+
    '<div class="vex-custom-input-wrapper"><textarea id="content1" name="content" style="width:100%"></textarea></div>'+
    '</div>',
    callback:function(data){
      if(!data){
        return;
      }
      var bod = tinyMCE.get('content1').getContent();
      var sub = data['subject1'];
      console.log(data);
      $.ajax({
        url:fc.address+'issues/submitNewIssueByUser',
        method:'POST',
        data: 'explaination='+bod+'&issuecategoryid='+sub
      }).success(function(d){
        d=fc.parseLegacyResponse(d);
        console.log(d);
      });
    },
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
        toolbar1: "undo redo | styleselect bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link",
        toolbar2: "forecolor backcolor emoticons",
        menubar: false,
        toolbar_items_size: 'small'
      });
    },
    afterClose:function(){
      tinyMCE.get('content1').remove();
    }
  },[{color:'green'},{color:'red'}]);
}
$(function(){
  var topic='start';
  var question=null;
  if(location.search) {
    var parts = location.search.split('&');
    topic = parts[0].split('=')[1];
    if(parts[1]) {
      question = parts[1].split('=')[1];
    }
  }

  showHelpTopic(topic,question);
});