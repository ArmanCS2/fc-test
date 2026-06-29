<?php
echo $this->FCTranslate->training(['playerList']);

$this->set('title_for_layout', __('Training'));
//START_CSS_MINI
$this->Html->css("component/smallLiveMatches", array("inline"=>false));
$this->Html->css('game/training',array("inline"=>false)); //will load the script bottom of the page
$this->Html->css("component/faceDesign", array("inline"=>false));
$this->Html->css('component/user-player-list',array("inline"=>false)); //will load the script bottom of the page
//END_CSS_MINI
//START_MINI
$this->Html->script("/libs/DataTables-1.10.4/media/js/jquery.dataTables.min", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("/libs/jquery-ui/jquery-ui", array("inline"=>false));
$this->Html->script("/libs/circles/circles.min", array("inline"=>false));
$this->Html->script("/libs/highcharts/js/highcharts", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("jalali", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("component/faceDesign", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/smallLiveMatches", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("game/training", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("component/user-player-list", array('block' => 'scriptBottom')); //will load the script bottom of the page
//END_MINI
?>
<script>
  var fc = fc || {};
  fc.response  = <?php echo(json_encode($response)); ?>;
  console.log(fc.response);
</script>
<div class="title small-title" style="margin-bottom:4px">
  <!--<img src="<?php echo $this->Url->build('/'); ?>img/template/fcicons/menubar/menubar-tamrin.png">-->
  <!--<span>تمرین</span>-->
</div>
<div class="normal-card-right drop-light-shadow player-list">
  <table id="player-list">
  </table>
  <div class="row margin-small">
    <div class="player-type text-left" title="<?php echo __("attack"); ?>">
      <div class="color-ST"></div>
      <span>ST</span>
    </div>
    <div class="player-type text-left" title="<?php echo __("halfback"); ?>">
      <div class="color-MD"></div>
      <span>MD</span>
    </div>
    <div class="player-type text-left" title="<?php echo __("defender"); ?>">
      <div class="color-DF"></div>
      <span>DF</span>
    </div>
    <div class="player-type text-left" title="<?php echo __("goal keeper"); ?>">
      <div class="color-GK"></div>
      <span>GK</span>
    </div>
    <div class="filter-input">

    </div>
  </div>
</div>
<div class="normal-card-left drop-light-shadow" id="trainer">
  <div class="card-header"
       data-intro="<?php echo __("tutorial train 1"); ?>"
       data-position="right" data-step="2" data-pres="timeIntro">
    <div class="left-header">
      <div class="col-sm-12 top-header">
        <span>-</span>
      </div>
      <div class="col-sm-12 bot-header background-darker font-tahoma">
                <span><?php echo __("ability train for"); ?>
                    <span></span>
                  <?php echo __("minutes"); ?> </span>
      </div>
      <a class="header-info" href="<?php echo $this->Url->build('/'); ?>staff?staff=Trainer"></a>
      <div class="header-help" id="timeIntroBtn"></div>
    </div>
    <div class="right-header background-darker-more">
      <span class="type">-</span>
      <div class="staff-card-avatar"></div>
    </div>
  </div>
  <div class="card-knob-body text-center clearfix"
       data-intro="<?php echo __("tutorial train 2"); ?>"
       data-position="bottom" data-step="1" data-pres="timeIntro">
    <div class="time-free">
      <div id="time-free-circle"></div>
      <div class="text">
        <?php echo __("remain time"); ?>
      </div>
    </div>
    <div class="time-buy">
      <div id="time-buy-circle"></div>

      <div class="text">
        <span><?php echo __("buy time"); ?></span>
        <img class="buy-time-img" src="<?php echo $this->Url->build('/'); ?>img/template/icons/AddIcon.png">
      </div>
    </div>
  </div>
  <div class="card-footer"
       data-intro="<?php echo __("tutorial train 3"); ?>"
       data-position="right" data-step="3" data-pres="timeIntro">
    <div class="col-sm-5 left-footer background-darker-more">
      <span class="type">-</span>
      <div class="image-container"></div>
    </div>
    <div class="col-sm-7 right-footer">
      <div class="col-sm-12 top-footer">
        <span><?php echo __("train pitch club"); ?></span>
      </div>
      <div class="col-sm-12 bot-footer font-tahoma background-darker">
                <span><?php echo __("train for"); ?>
                    <span></span>
                  <?php echo __("minutes"); ?> </span>
        <a class="header-info" style="right:4px; top:-10px;" href="<?php echo $this->Url->build('/'); ?>building?building=Trainingground"></a>
      </div>
    </div>
  </div>
</div>
<div class="normal-card-right drop-light-shadow" id="player-train"
     data-intro="<?php echo __("tutorial train 4"); ?>"
     data-position="left" data-step="1" data-pres="playerTrainIntro">
  <div class="card-header color-DF">
    <div class="left-header">
      <div class="col-sm-12 top-large-header">
        <span>--</span>
      </div>
      <a class="header-info" href="#"></a>
      <div class="header-help" id="playerTrainBtn"></div>
    </div>
    <div class="right-header">
      <span class="type">-</span>
      <div class="player-face-container"
           data-intro="<?php echo __("tutorial train 5"); ?>"
           data-position="left" data-step="3" data-pres="playerTrainIntro">
        <div class="player-face"></div>
        <div class="player-kit"></div>
      </div>
    </div>
  </div>
  <div class="card-body text-center" style="height: 240px">
    <div class="training-knob row" style="margin-left: 0"
         data-intro="<?php echo __("tutorial train 6"); ?>"
         data-position="left" data-step="2" data-pres="playerTrainIntro">
      <div class="first col-sm-3 player-skill">
        <div id="playerskill-circle-1"></div>

        <div class="text">
          <?php echo __("gkthrow"); ?>
        </div>
      </div>
      <div class="secound col-sm-3 player-skill">
        <div id="playerskill-circle-2"></div>

        <div class="text">
          <?php echo __("gkhandle"); ?>
        </div>
      </div>
      <div class="third col-sm-3 player-skill">
        <div id="playerskill-circle-3"></div>

        <div class="text">
          <?php echo __("gkreflex"); ?>
        </div>
      </div>
      <div class="forth col-sm-3 player-skill">
        <div id="playerskill-circle-4"></div>

        <div class="text">
          <?php echo __("gktake"); ?>
        </div>
      </div>
    </div>
    <div class="chart-wrapper clearfix"
         data-intro="<?php echo __("tutorial train 7"); ?>"
         data-position="left" data-step="4" data-pres="playerTrainIntro">
    <div class="c3-chart-container" id="playerChart">
      </div>
      <div class="no-train">
        <?php echo __("this skill trained"); ?>
      </div>
    </div>
    <div class="card-narrow-footer">
      <form class="form-inline train-options" id="player-train-form"
            data-intro="<?php echo __("tutorial train 8"); ?>"
            data-position="left" data-step="5" data-pres="playerTrainIntro">
        <div class="form-group custom-select-wrapper">
          <select class="form-control" id="player-increase">
          </select>
        </div>
        <div class="form-group">
          <label for="player-increase">
            <span><?php echo __("minutes train"); ?></span><span style="font-size: 14px"> ◄ </span>
          </label>
        </div>
        <div class="highlight form-control"><?php echo __("increase"); ?>
          <span class="number"></span>
          <?php echo __("unit"); ?>
          <span class="text"></span>
        </div>
        <button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in" style="font-size: 14px"><span
            class="ladda-label"><?php echo __("personal train"); ?></span></button>
      </form>
      <div class="train-error text-left">

      </div>
    </div>
  </div>
</div>

<div class="normal-card-left drop-light-shadow" id="ground-train"
     data-intro="<?php echo __("tutorial train 9"); ?>"
     data-position="right" data-step="1" data-pres="TeamTrainIntro">
  <div class="card-header light-green">
    <div class="left-header">
      <div class="col-sm-12 top-large-header">
        <span>--</span>
      </div>
      <div class="header-help" id="teamTrainBtn"></div>
    </div>
    <div class="right-header">
      <div style="border:0" class="logo-150 logo-wrapper"></div>
    </div>
  </div>
  <div class="card-body text-center" style="height: 240px;">
    <div class="training-knob row" style="margin-left: 0"
         data-intro="<?php echo __("tutorial train 10"); ?>"
         data-position="right" data-step="2" data-pres="TeamTrainIntro">
      <div class="first col-sm-2 team-skill" style="padding: 3px 3px 0 3px">
        <div id="teamskill-circle-1"></div>

        <div class="text">
          <?php echo __("pass"); ?>
        </div>
      </div>
      <div class="secound col-sm-2 team-skill" style="padding: 3px 3px 0 3px">
        <div id="teamskill-circle-2"></div>

        <div class="text">
          <?php echo __("dexterity"); ?>
        </div>
      </div>
      <div class="third col-sm-2 team-skill" style="padding: 3px 3px 0 3px">
        <div id="teamskill-circle-3"></div>

        <div class="text">
          <?php echo __("stamina"); ?>
        </div>
      </div>
      <div class="forth col-sm-2 team-skill" style="padding: 3px 3px 0 3px">
        <div id="teamskill-circle-4"></div>

        <div class="text">
          <?php echo __("balance"); ?>
        </div>
      </div>
      <div class="fifth col-sm-2 team-skill" style="padding: 3px 3px 0 3px">
        <div id="teamskill-circle-5"></div>

        <div class="text">
          <?php echo __("wfusage"); ?>
        </div>
      </div>

    </div>
    <div class="chart-wrapper clearfix"
         data-intro="<?php echo __("tutorial train 11"); ?>"
         data-position="right" data-step="3" data-pres="TeamTrainIntro">
      <div class="c3-chart-container" id="groundChart">
      </div>
      <div class="no-train">
        <?php echo __("this skill does not trained"); ?>
      </div>
    </div>
    <div class="card-narrow-footer">
      <form class="form-inline train-options" id="team-train-form"
            data-intro="<?php echo __("tutorial train 12"); ?>"
            data-position="right" data-step="4" data-pres="TeamTrainIntro">
        <div class="form-group custom-select-wrapper">
          <select class="form-control" id="team-increase">
          </select>
        </div>
        <div class="form-group">
          <label for="team-increase">
            <span><?php echo __("train minutes"); ?></span><span style="font-size: 14px"> ◄ </span>
          </label>
        </div>
        <div class="highlight form-control"><?php echo __("increase"); ?>
          <span class="number"></span>
          <?php echo __("unit"); ?>
          <span class="text"></span>
        </div>
        <button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in" style="font-size: 14px"><span
            class="ladda-label"><?php echo __("team training"); ?></span></button>
      </form>
      <div class="train-error text-left">

      </div>
    </div>
  </div>
</div>

