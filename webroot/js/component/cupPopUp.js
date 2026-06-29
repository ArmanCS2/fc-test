var fc = fc || {};

fc.showCupPopUp = function () {
  $.ajax({
    url: fc.address + 'Usertrophies/getTrophies',
    method: 'POST',
    success: function (d) {
      var translate={
        'league_first_place':lang.leagueFirstPlace,
        'league_second_place':lang.leagueSecPlace,
        'league_third_place':lang.leagueThirdPlace,
        'league_friendly':lang.leagueFriendly,
        'league_winner_of_winner':lang.leagueWinnerOfWinner,
        'knockout':lang.knockoutWinner
      };
      var cupData = JSON.parse(d).data;
      var template = {
        container:'<div class="filters-wrapper">{filters}</div><table id="cup-table" class="cups-table-wrapper"></table>',
        filter:'<span class="filter" data-target="{key}"> {name} </span>',
      };
      var content ='';
      for(var i in translate){
        if(translate.hasOwnProperty(i)){
          content+=template.filter.replace(/\{key}/gi,i).replace(/\{name}/gi,translate[i]);
        }
      }
      fc.dialog({
        className: 'vex-theme-default vex-cup',
        title: '',
        message: template.container.replace(/\{filters}/gi,content),
        afterOpen: function () {
          var target=[];
          var api=null;

          $('.filter').click(function(){
            var _but=$(this);
            if(_but.hasClass('selected')){
              _but.removeClass('selected');
              target.splice(target.indexOf(_but.attr('data-target')),1);
            }else{
              _but.addClass('selected');
              target.push(_but.attr('data-target'));
            }
            console.log(target.join('|'));
            var column = api.column( 0 );
            column.search( target.join('|') ,true).draw();
          });

          var table = $('#cup-table').dataTable({
            "paging": false,
            "order": [[1, "asc"]],
            "info": false,
            "language":{
              emptyTable:lang.noCupYet
            },
            "scrollY": "185px",
            "data": cupData.map(function(item){
              var points = '-';
              if(item['League']['Leaguetable'][0]){
                points = item['League']['Leaguetable'][0]['points'];
              }
              return [
                item['Usertrophy']['trophy'],
                lang.seasonNum.replace(/\{0}/,item['League']['season']),
                item['League']['division'],
                points,
                fc.convertFromTimeStamp(item['Usertrophy']['time']),
              ]
            }),
            "columns": [
              {"title": lang.leagueTitle, "width": "260px"},
              {"title": lang.season, "width": "100px"},
              {"title": lang.group, "width": "100px"},
              {"title": lang.score, "width": "64px"},
              {"title": lang.date, "width": "100px"},
            ],
            "rowCallback": function( row, data ) {
              $(row).find("td:eq(0)").html(translate[data[0]]).append('<div style="display:none">'+data[0]+'</div>');
            },
            initComplete: function () {
              api = this.api();
              var container = '#cup-table';
              $(container + '_filter').remove();

              $('#last-game-table_filter').remove();
              $(container + '_wrapper .dataTables_scrollBody').css('width', 670);
              $(container + '_wrapper .dataTables_scrollHeadInner').css({
                'padding-left': 0,
                'padding-right': 15,
                width: 642
              });
              $(container + '_wrapper .dataTables_scrollHeadInner table').css({width: '100%'});

              $(container + '_wrapper .dataTables_scroll').addClass('nano');
              $(container + '_wrapper .dataTables_scrollBody').addClass('nano-content');
              $(container + '_wrapper .dataTables_scrollBody').addClass('nano-content').css('overflow-y', 'scroll');
              $(container + '_wrapper .dataTables_scroll').nanoScroller({
                alwaysVisible: true,
                preventPageScrolling: true
              });
            },
            drawCallback: function () {
              var container = '#cup-table';
              $(container + '_wrapper .dataTables_scrollBody').css('width', 670);
              $(container + '_wrapper .dataTables_scrollHeadInner').css({
                'padding-left': 0,
                'padding-right': 15,
                width: 642
              });
              $(container + '_wrapper .dataTables_scrollHeadInner table').css({width: '100%'});

              $(container + '_wrapper .dataTables_scroll').addClass('nano');
              $(container + '_wrapper .dataTables_scrollBody').addClass('nano-content').css('overflow-y', 'scroll');

              $(container + '_wrapper .dataTables_scroll').nanoScroller({
                alwaysVisible: true,
                preventPageScrolling: true
              });
            }
          });
        }
      });
    }
  });
};