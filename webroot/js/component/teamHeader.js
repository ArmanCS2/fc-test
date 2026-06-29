fc.teamHeader = function (options) {
  var Temps = {
    logoSec: "<div class='logoSection backgroundCommon'></div>",
    nameSec: "<div class='teamNameSection'><span class='team-general-info'>{teamName}</span><span class='team-name no-overflow'></span>" +
    "<div class='teamFanInfo'><div class='fanPercent backgroundCommon'>"+lang.fanHappines+"</br/>{fanPercent}%</div>" +
    "<div class='fanNo backgroundCommon'>"+lang.fanNumber+"</br/>{fanNo}</div></div></div>",
    notificationSec: "<div class='teamNotificationSection nano'><div class='nano-content' style='direction:ltr; padding-right: 15px'>{noteSec}</div></div>" +
    "<div class='notifTeamLogoWrapper'></div>",
    notifCol: "<div class='teamNotificationCol'>",
    notifContent: "<a href='{href}' class='teamNotificationContent drop-light-shadow' data-id='{id}'><div class='btn btn-close'><div class='icon-18 close-icon'></div></div><span>{content}</span></a>",
    nonotif: "<div class='teamNotificationContent drop-light-shadow' style='text-align: center;margin-top:40px;padding-top: 8px;'><span>{content}</span></div>"
  };

  var stng = $.extend({
    logo: fc.getTeamLogo(),
    avatar: null,
    name: null,
    notification: null,
    stdInfos: null
  }, options || {});
  var wrapper = $(this);
  wrapper.append(Temps.nameSec.replace(/\{teamname}/gi, stng.name).replace(/\{fanPercent}/gi,
      stng.stdInfos.fanPercent).replace(/\{fanNo}/gi,
      stng.stdInfos.fanNo));
  if (stng.logo !== null) {
    var tmp = $(Temps.logoSec);
    loadLogoIntoDiv([{
      src: stng.logo,
      div: tmp
    }]);
    tmp.click(function(){
      location.href = fc.address + 'setting?section=logo'
    });
    wrapper.append(tmp);
  }
  var cols = [Temps.notifCol, Temps.notifCol, Temps.notifCol];
  var hasItem = false;
  for (var i in stng.notification) {
    hasItem = true;
    var item = stng.notification[i];
    var href = "";
    if(item.event=="2 yellow cards" || item.event=="red card" || item.event=="energy" || item.event=="spirit"
        || item.event=="age" || item.event=="injury" || item.event=="suspended"){
      href = fc.address+'userplayers/index/'+item['userplayerId'];
    }else if(item.event=="fans satisfaction"){
      href = fc.address+'leaguetables/result';
    }else if(item.event=="friend request"){
      href = fc.address+'users/userprofile/'+fc.response['userInfo']['User']['id'];
    }else if(item.event=="economic problem"){
      href = fc.address+'finance';
    }else if("friendly match request"){
      href = fc.address+'managment?tab=friendly';
    }

    cols[i % 3] += Temps.notifContent.replace(/\{content}/, item.text)
        .replace(/\{id}/, item.id)
        .replace(/\{href}/,href);
  }
  if (!hasItem) {
    cols[1] += Temps.nonotif.replace(/\{content}/, lang.noNewAnnouncment);
  }
  cols[0] += '</div>';
  cols[1] += '</div>';
  cols[2] += '</div>';
  var tt = Temps.notificationSec.replace(/\{noteSec}/, cols[0] + cols[1] + cols[2]);
  wrapper.append(tt);

  $('.teamNotificationSection.nano').nanoScroller({
    alwaysVisible: true,
    preventPageScrolling: true
  });

  $('.teamNotificationContent .btn').click(function () {

    var elem = $(this).parent();
    console.log(elem.attr('data-id'));
    $.ajax({
      url: fc.address + 'usernotifications/changeState',
      method: 'POST',
      data: 'id=' + elem.attr('data-id') +
      '&state=1'
    });
    elem.remove();
    if ($('.teamNotificationContent').length == 0) {
      wrapper.find('.teamNotificationCol:eq(1)').append(Temps.nonotif.replace(/\{content}/, lang.noNewAnnouncment));
    }
    $('.teamNotificationSection.nano').nanoScroller({
      alwaysVisible: true,
      preventPageScrolling: true
    });
  });
};
