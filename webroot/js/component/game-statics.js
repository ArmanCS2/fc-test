fc.gameStatics = function (data) {

  var Temps = {
    stat: '<div class="row static-item">' +
    '<div class="col-xs-offset-2 col-xs-3 home">' +
    '<div class="progress-bar {home-stat-class}"></div>' +
    '<div class="progress-value text-right">{home-stat-score}</div></div>' +
    '<div class="col-xs-2 text-center">{stat-name}</div>' +
    '<div class="col-xs-3 away">' +
    '<div class="progress-value text-left">{away-stat-score}</div>' +
    '<div class="progress-bar {away-stat-class}" style="direction: ltr;"></div></div></div>'
  };

  $(this).html('');
  for (var i in data) {
    if (!data.hasOwnProperty(i)) {
      continue;
    }
    var item = data[i];
    var name = item.name;
    var homeClass = 'tie';
    var awayClass = 'tie';

    if (data[i]['homeScore'] > data[i]['awayScore']) {
      homeClass = 'win';
      awayClass = 'loose';
    } else if (data[i]['homeScore'] < data[i]['awayScore']) {
      homeClass = 'loose';
      awayClass = 'win';
    }
    var stat = Temps.stat.replace(/\{home-stat-score}/gi, data[i]['homeScore'])
      .replace(/\{home-stat-class}/gi, homeClass)
      .replace(/\{away-stat-class}/gi, awayClass)
      .replace(/\{away-stat-score}/gi, data[i]['awayScore'])
      .replace(/\{stat-name}/gi, name);
    stat = $(stat);
    stat.find('.home .progress-bar').progressbar({
      value: parseInt(data[i]['homeScore']),
      min: 0,
      max: data[i]['max'] || parseInt(data[i]['awayScore']) + parseInt(data[i]['homeScore'])
    });
    stat.find('.away .progress-bar').progressbar({
      value: parseInt(data[i]['awayScore']),
      min: 0,
      max: data[i]['max'] || parseInt(data[i]['awayScore']) + parseInt(data[i]['homeScore'])
    });
    $(this).append(stat);
  }

};