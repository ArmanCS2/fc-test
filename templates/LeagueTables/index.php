<?php
echo $this->FCTranslate->manager(['leagueTable']);

$this->set('title_for_layout', __('managment'));
	//START_CSS_MINI
	$this->Html->css("/libs/jalalijscalendar/skins/calendar-green", array("inline"=>false));
$this->Html->css("component/tree", array("inline"=>false));
$this->Html->css("component/gameInfo", array("inline"=>false));
$this->Html->css("component/gameCalendar", array("inline"=>false));
$this->Html->css("component/smallLiveMatches", array("inline"=>false));
$this->Html->css("component/tabContentBuilder", array("inline"=>false));
$this->Html->css("component/teamHeader", array("inline"=>false));
$this->Html->css("component/leagueTable", array("inline"=>false));
$this->Html->css("component/faceDesign", array("inline"=>false));
$this->Html->css("game/manager", array("inline"=>false));
//END_CSS_MINI

//START_MINI
$this->Html->script("jalali", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/jalalijscalendar/calendar", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/jalalijscalendar/calendar-setup", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/jalalijscalendar/lang/calendar-fa", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/DataTables-1.10.4/media/js/jquery.dataTables.min", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("component/tree", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/gameInfo", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/gamesCalendar", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/smallLiveMatches", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/tabContentBuilder", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/teamHeader", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/leagueTable", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/faceDesign", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("game/manager", array('block' => 'scriptBottom'));//will load the script bottom of the page
//END_MINI
?>
<script>
  var fc = fc || {};
  fc.response =<?php echo(json_encode($response)); ?>;;
  console.log(fc.response);
</script>

<div class="title" style="display: none">
  <!--<div class="menu-icon menu-manager-icon inline-block"></div>-->
  <!--<span>مدیریت</span>-->
</div>
<div class="animation-height clearfix">
  <div class="contentOne clearfix">
    <div class="teamInfo"></div>
    <div class="calenderSection"></div>
    <div class="tabAndContents clearfix"></div>
    <div class="content-body clearfix league subleague">
      <div id="info-table" class="normal-card-right clearfix" style="height: auto">
      </div>
      <div class="normal-card-left ">
        <div class="league-games game-raft drop-light-shadow" style="direction: rtl;">

        </div>
        <div class="league-games game-bargasht drop-light-shadow" style="direction: rtl;">

        </div>
      </div>
    </div>
    <div class="content-body clearfix knockout">
      <div class="tournament-stage">
        <div class="stage stage-eighth">1/8</div>
        <div class="stage stage-fourth">1/4</div>
        <div class="stage stage-semi"><?php echo __("semi final"); ?></div>
        <div class="stage stage-final"><?php echo __("final"); ?></div>
        <div class="stage stage-semi"><?php echo __("semi final"); ?></div>
        <div class="stage stage-fourth">1/4</div>
        <div class="stage stage-eighth">1/8</div>
      </div>
      <div class="tree">
        <div class="information">
          <div class="remaining-time"></div>
          <div class="tournament-cup-lg-icon cup-image"></div>
          <div class="league-info"></div>
        </div>
        <div class="tree-connection">
          <div class="col-2-2 cardc">
            <div class="top-left-con">
              <div class="vertical stick-top pipe"></div>
              <div class="horizontal stick-right pipe"></div>
            </div>
            <div class="bottom-left-con">
              <div class="vertical stick-bottom pipe"></div>
              <div class="horizontal stick-right pipe"></div>
            </div>
          </div>
          <div class="col-2-6 cardc">
            <div class="top-left-con">
              <div class="vertical stick-top pipe"></div>
              <div class="horizontal stick-right pipe"></div>
            </div>
            <div class="bottom-left-con">
              <div class="vertical stick-bottom pipe"></div>
              <div class="horizontal stick-right pipe"></div>
            </div>
          </div>
          <div class="col-3-4 cardc">
            <div class="top-left-con-large">
              <div class="vertical stick-top pipe"></div>
              <div class="horizontal stick-right pipe"></div>
            </div>
            <div class="bottom-left-con-large">
              <div class="vertical stick-bottom pipe"></div>
              <div class="horizontal stick-right pipe"></div>
            </div>
          </div>


          <div class="col-6-2 cardc">
            <div class="top-right-con">
              <div class="vertical stick-top pipe"></div>
              <div class="horizontal stick-left pipe"></div>
            </div>
            <div class="bottom-right-con">
              <div class="vertical stick-bottom pipe"></div>
              <div class="horizontal stick-left pipe"></div>
            </div>
          </div>
          <div class="col-6-6 cardc">
            <div class="top-right-con">
              <div class="vertical stick-top pipe"></div>
              <div class="horizontal stick-left pipe"></div>
            </div>
            <div class="bottom-right-con">
              <div class="vertical stick-bottom pipe"></div>
              <div class="horizontal stick-left pipe"></div>
            </div>
          </div>
          <div class="col-5-4 cardc">
            <div class="top-right-con-large">
              <div class="vertical stick-top pipe"></div>
              <div class="horizontal stick-left pipe"></div>
            </div>
            <div class="bottom-right-con-large">
              <div class="vertical stick-bottom pipe"></div>
              <div class="horizontal stick-left pipe"></div>
            </div>
          </div>

          <div class="col-4-6 cardc">
            <div class="top-right-con-large" style="right:-35%">
              <div class="vertical stick-top pipe"></div>
              <div class="horizontal stick-left pipe"></div>
            </div>
            <div class="top-left-con-large" style="left:-35%">
              <div class="vertical stick-top pipe"></div>
              <div class="horizontal stick-right pipe"></div>
            </div>
          </div>

        </div>
        <div class="tree-back">
          <div class="col-1-1 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-1-3 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-1-5 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-1-7 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper-big">
              </div>
            </div>
            <div class="part-down">
              <div class="bottom-big"></div>
            </div>
          </div>

          <div class="col-7-1 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-7-3 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-7-5 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-7-7 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper-big">
              </div>
            </div>
            <div class="part-down">
              <div class="bottom-big"></div>
            </div>
          </div>

          <div class="col-2-2 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-2-6 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>

          <div class="col-6-2 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-6-6 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>

          <div class="col-3-4 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>

          <div class="col-5-4 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>

          <div class="col-4-6 cardb drop-light-shadow">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
        </div>
        <div class="hover">
          <div class="col-1-1 cardh">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-1-3 cardh">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-1-5 cardh">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-1-7 cardh">
            <div class="part-top">
              <div class="upper-big">
              </div>
            </div>
            <div class="part-down">
              <div class="bottom-big"></div>
            </div>
          </div>

          <div class="col-7-1 cardh">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-7-3 cardh">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-7-5 cardh">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-7-7 cardh">
            <div class="part-top">
              <div class="upper-big">
              </div>
            </div>
            <div class="part-down">
              <div class="bottom-big"></div>
            </div>
          </div>

          <div class="col-2-2 cardh">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-2-6 cardh">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>

          <div class="col-6-2 cardh">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>
          <div class="col-6-6 cardh">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>

          <div class="col-3-4 cardh">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>

          <div class="col-5-4 cardh">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>

          <div class="col-4-6 cardh">
            <div class="part-top">
              <div class="upper"></div>
              <div class="right"></div>
              <div class="right-skew"></div>
            </div>
            <div class="part-down">
              <div class="bottom"></div>
              <div class="left"></div>
              <div class="left-skew"></div>
            </div>
          </div>

        </div>
        <div class="tree-text">

        </div>
      </div>
    </div>
    <div class="content-body clearfix friendly match-list">
      <form class="form-inline search-form clearfix" autocomplete="off" method="post" id="team-search-form">
        <div class="form-group" style="float: right">
          <div class="input-group">
					<span class="input-group-btn">
						<button id="search-users" class="btn btn-default" type="button"><?php echo __("search friendly"); ?></button>
					</span>
            <label for="search-field" class="sr-only"></label>
            <input id="search-field" type="text" class="form-control" style="direction: rtl">
          </div>
        </div>
        <button id="friendly-match" class="btn btn-ok btn-inline ladda-button" data-style="zoom-in" style="float: left">
          <span class="ladda-label"><?php echo __("request friendly match"); ?></span></button>
      </form>
      <hr>
      <table id="match-list">
      </table>
    </div>
  </div>
  <div class="lastMatchInf"></div>
  <div class="futureMatchesInf"></div>
</div>
