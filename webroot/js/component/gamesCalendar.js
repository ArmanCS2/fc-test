fc.Days = {
  '0': lang.saturday,
  '1': lang.sunday,
  '2': lang.monday,
  '3': lang.tuesday,
  '4': lang.wednesday,
  '5': lang.thursday,
  '6': lang.friday
};

fc.gamesCalendar = function (daysInfo, cb) {
  var clicked = function (i, stamp, e) {
    if ($(this).hasClass('gciCurrentDay')) {
      return;
    }
    $(this).siblings().removeClass('gciCurrentDay');
    $(this).addClass('gciCurrentDay');
    if (cb) {
      cb.call(this, i, stamp, e);
    }
  };

  var Temp = {
    cal: "<li class='gameCalendarItem'><span class='daysNumber'>{daysinfono}</span>" +
    "<span class='daysName'>{daysinfoname}</span>" +
    "<table><tbody><tr>" +
    "<td class='bazihayelig-icon backgroundCommon {league-invisible}'></td>" +
    "<td class='jamehazfi-icon backgroundCommon {knockout-invisible}'></td>" +
    "<td class='bazidoostaneh-icon backgroundCommon {friendly-invisible}'></td></tr></tbody></table></li>"
  };

  var wrapper = $(this);
  wrapper.html('');
  var thisL = daysInfo.length;
  wrapper.append('<ul class="gameCalendarItems">');
  var newUl = $('<ul>');
  for (var i = 0; i < daysInfo.length; i++) {
    var currentDay = daysInfo[i];
    var thisLi = Temp.cal;
    thisL--;
    var tab = $(thisLi.replace(/\{daysinfono}/gi, currentDay.Number)
      .replace(/\{daysinfoname}/gi, fc.Days[currentDay.Name])
      .replace(/\{friendly-invisible}/gi, (currentDay.match.friendly ? '' : 'invisible'))
      .replace(/\{knockout-invisible}/gi, (currentDay.match.knockout ? '' : 'invisible'))
      .replace(/\{league-invisible}/gi, (currentDay.match.league) ? '' : 'invisible'));
    newUl.append(tab);
    tab.click(clicked.bind(tab, i, currentDay.stamp));
    if (currentDay.isCurrent) {
      tab.trigger('click');
    }
  }
  wrapper.find('.gameCalendarItems').append(newUl);
  setTimeout(function () {
    var currentDayEl = wrapper.find('.gciCurrentDay');
    if (!currentDayEl.length) {
      return;
    }
    var container = wrapper.find('.gameCalendarItems');
    var dayCenter = currentDayEl.offset().left + currentDayEl.outerWidth() / 2;
    var containerCenter = container.offset().left + container.outerWidth() / 2;
    container.scrollLeft(container.scrollLeft() + (dayCenter - containerCenter));
  }, 0);
};
