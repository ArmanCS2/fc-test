// Encoding: UTF-8

var fc=fc||{};

fc.searchResult=function(result,cb){
  var count = result['count'];
  result = result['list'];
  function hideSearch(){
    $('#searchBackOver').remove();
  }
  const Template={
    ul:'<div id="searchBackOver" class="search-back-over"><div class="search-res-container"></div></div>',
    li:'<div class="search-item" data-id="{id}" data-name="{name}">' +
    '<div class="search-logo"></div><div class="search-name">{name}</div>' +
    '</div>'
  };

  const target = $(this);
  const pos = target.offset();
  pos.top = pos.top + parseInt(target.css('height'))+2;
  pos.right = pos.left + parseInt(target.css('width'));
  const body = $('body');
  body.append(Template.ul);
  const container = $('#searchBackOver').css('height',body.css('height')).find('.search-res-container');
  container.empty();
  var h = 48;
  if(result.length){
    h = result.length<10 ? result.length*44+4 : 490
  }else{
    result=[];
  }
  container.css({top:pos.top,left:pos.right-300,height:h});

  for(var i=0;i<result.length && i<10;i++){
    var temp = $(Template.li.replace(/\{id}/gi,result[i]['User']['id'])
        .replace(/\{name}/gi,result[i]['User']['teamname']))
        .click(function(){
          target.val($(this).find('.search-name').html());
          var id = $(this).attr('data-id');
          var name = $(this).attr('data-name');
          target.attr('data-id',id);
          hideSearch();
          if(cb){
            cb.call(null,id,name);
          }
        });
    loadLogoIntoDiv([{
      src: fc.getTeamLogo(result[i]['User']),
      div: temp.find('.search-logo')
    }]);
    container.append(temp);
  }
  if(count>10){
    temp = $(Template.li.replace(/\{id}/gi, 0)
        .replace(/\{logo}/gi, 'url( )')
        .replace(/\{name}/gi, lang.more))
        .click(function () {
          location.href = fc.address + 'users/searchUserIndex?userIdentifier='+$(this).val();
        }.bind(this));
    container.append(temp);
  }else if(result.length==0){
    temp = $(Template.li.replace(/\{id}/gi, 0)
        .replace(/\{logo}/gi, 'url( )')
        .replace(/\{name}/gi, lang.nothingFound))
        .click(function () {
          if(cb){
            cb.call(null,-1,'');
          }
        });
    container.append(temp);
  }
  $('#searchBackOver').click(hideSearch);
};