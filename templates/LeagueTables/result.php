<?php
echo $this->FCTranslate->result(['leagueTable']);

$this->set('title_for_layout', __('Result'));
//START_CSS_MINI
$this->Html->css("component/gameCalendar", array("inline"=>false));
$this->Html->css("component/smallLiveMatches", array("inline"=>false));
$this->Html->css("component/tabContentBuilder", array("inline"=>false));
$this->Html->css("component/leagueTable", array("inline"=>false));
$this->Html->css("game/result", array("inline"=>false));
//END_CSS_MINI

//START_MINI
$this->Html->script("/libs/DataTables-1.10.4/media/js/jquery.dataTables.min", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("jalali", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/smallLiveMatches", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/gamesCalendar", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/tabContentBuilder", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/leagueTable", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("game/result", array('block' => 'scriptBottom'));//will load the script bottom of the page
//END_MINI
?>

<script>
    var fc = fc || {};
    fc.response  = <?php echo(json_encode($response)); ?>;;
    console.log(fc.response);
</script>

<form class="form-inline season-select-from" autocomplete="off">
  <div class="form-group custom-select-wrapper">
    <label class="sr-only" for="season_select"><?php echo __("from"); ?></label>
    <select id="season_select">
    </select>
    <button id="showTable" class="btn btn-ok ladda-button" data-style="zoom-in" style="margin-right: 15px;margin-top: -5px"><span class="ladda-label"><?php echo __("show league result"); ?></span></button>
  </div>
  <a class="header-help top-help" id="resultIntroBtn"></a>
</form>
<div class="calenderSection"
     data-intro="<?php echo __("tutorial result 1"); ?>"
     data-position="bottom" data-step="1" data-pres="resultIntro">
</div>
<div class="content-body total">
  <div class="match-list"
       data-intro="<?php echo __("tutorial result 2"); ?>"
       data-position="top" data-step="2" data-pres="resultIntro">
  <table id="match-list">
    </table>
  </div>
  <div class="filter-match-list"
       data-intro="<?php echo __("tutorial result 3"); ?>"
       data-position="top" data-step="3" data-pres="resultIntro">
    <span class="filter league-filter"   data-target="league"> <?php echo __("today league games"); ?></span>
    <span class="filter cup-filter"      data-target="knockout"><?php echo __("today knock out games"); ?></span>
    <span class="filter friendly-filter" data-target="friendly"><?php echo __("today friendly games"); ?></span>
  </div>
</div>
<?php
/*
<!--<div class="winner-section clearfix">-->
  <!--<div class="normal-card-left drop-light-shadow">-->
    <!--<div class="card-header light-green">-->
      <!--<div class="middle-header">-->
        <!--<span>--</span>-->
      <!--</div>-->
      <!--<div class="right-header background-darker-more" style="width: 187px">-->
        <!--<img src="<?php echo $this->Url->build('/'); ?>img/template/icons/CardAvatarSize.png">-->
      <!--</div>-->
    <!--</div>-->
    <!--<div class="card-body clearfix" style="width: 785px">-->
      <!--<div class="message-card drop-light-shadow" style="height: 80px;width: 364px;display: block;float: left;margin-right: 0">-->
        <!--<div class="message-header">-->
        <!--</div>-->
        <!--<div class="message-body">-->
  <!--<span>رتبه</span>-->
  <!--<button class="regular-btn"></button>-->
        <!--</div>-->
      <!--</div>-->
      <!--<div class="message-card drop-light-shadow" style="height: 80px;width: 364px;display: block;float: left">-->
        <!--<div class="message-header">-->
        <!--</div>-->
        <!--<div class="message-body">-->
        <!--</div>-->
      <!--</div>-->
    <!--</div>-->
  <!--</div>-->
  <!--<div class="card-small-team drop-light-shadow">-->
    <!--<div class="card-header color-GK">-->
      <!--<div class="left-header">-->
        <!--<div class="col-sm-12 top-large-header">-->
          <!--<span>--</span>-->
        <!--</div>-->
      <!--</div>-->
      <!--<div class="right-header background-darker-more">-->
        <!--<img src="<?php echo $this->Url->build('/'); ?>img/template/icons/CardAvatarSize.png">-->
      <!--</div>-->
    <!--</div>-->
    <!--<div class="small-card-body">-->
      <!--<span></span>-->
      <!--<span></span>-->
    <!--</div>-->
  <!--</div>-->
  <!--<div class="card-small-team drop-light-shadow">-->
    <!--<div class="card-header color-GK">-->
      <!--<div class="left-header">-->
        <!--<div class="col-sm-12 top-large-header">-->
          <!--<span>--</span>-->
        <!--</div>-->
      <!--</div>-->
      <!--<div class="right-header background-darker-more">-->
        <!--<img src="<?php echo $this->Url->build('/'); ?>img/template/icons/CardAvatarSize.png">-->
      <!--</div>-->
    <!--</div>-->
    <!--<div class="small-card-body">-->
      <!--<span></span>-->
      <!--<span></span>-->
    <!--</div>-->
  <!--</div>-->
  <!--<div class="card-small-team drop-light-shadow">-->
    <!--<div class="card-header color-GK">-->
      <!--<div class="left-header">-->
        <!--<div class="col-sm-12 top-large-header">-->
          <!--<span>sdf</span>-->
        <!--</div>-->
      <!--</div>-->
      <!--<div class="right-header background-darker-more">-->
        <!--<img src="<?php echo $this->Url->build('/'); ?>img/template/icons/CardAvatarSize.png">-->
      <!--</div>-->
    <!--</div>-->
    <!--<div class="small-card-body">-->
      <!--<span></span>-->
      <!--<span></span>-->
    <!--</div>-->
  <!--</div>-->
<!--</div>-->
*/
?>