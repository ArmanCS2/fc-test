<?php
echo $this->FCTranslate->tactic(['playerList','playerInfo','tacticDesigner']);

$this->set('title_for_layout', __('Tactics'));
//START_CSS_MINI
$this->Html->css('component/FCRange',array("inline"=>false)); //will load the script bottom of the page
$this->Html->css('component/user-player-list',array("inline"=>false)); //will load the script bottom of the page
$this->Html->css("component/faceDesign", array("inline"=>false));
$this->Html->css('component/player-info',array("inline"=>false)); //will load the script bottom of the page
$this->Html->css("component/smallLiveMatches", array("inline"=>false));
$this->Html->css("game/tactic", array("inline"=>false));
//END_CSS_MINI

//START_MINI
$this->Html->script("/libs/jqueryui-touch-punch/jquery.ui.touch-punch.min", array("inline"=>false));
$this->Html->script("/libs/circles/circles.min", array("inline"=>false));
$this->Html->script("/libs/datatables/media/js/jquery.dataTables", array("inline"=>false));
$this->Html->script("component/FCRange", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("component/user-player-list", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("component/faceDesign", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/player-info", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("component/smallLiveMatches", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/tacticDesigner", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("game/tactic", array("inline"=>false));
//END_MINI
?>
<script>
  var fc=fc||{};
  fc.response =<?php echo(json_encode($response)); ?>;
  console.log(fc.response);
</script>
<div class="title small-title">
  <!--<img src="<?php echo $this->Url->build('/'); ?>img/template/fcicons/menubar/menubar-tactic.png">-->
  <!--<span>تاکتیک</span>-->
</div>
<div class="normal-card-left drop-light-shadow xlarge-card" style="height: 671px;"
     data-intro="<?php echo __("tutorial tactic 1"); ?>"
     data-position="right" data-step="1" data-pres="tactic">
  <div class="after-save-inform text-center"><div class="saving-icon"></div></div>
  <div class="pitch" id="pitch">
  </div>
  <div class="strategy-select clearfix"
       data-intro="<?php echo __("tutorial tactic 2"); ?>"
       data-position="right" data-step="5" data-pres="tactic">
    <div class="form-group col-sm-6 text-center custom-select-wrapper">
      <a class="header-help" id="tactic-intro-btn" style="top:0;left:5px;z-index: 900"></a>
      <label for="strategy-selector-select"><?php echo __("tactic"); ?></label>
      <select id="strategy-selector-select"></select>
    </div>
    <div class="form-group  col-sm-6 text-center custom-select-wrapper">
      <label for="formation-selector-select"><?php echo __("tactic format"); ?></label>
      <select id="formation-selector-select"></select>
    </div>
  </div>
  <div class="strategy-sliders clearfix" id="strategy"
       data-intro="<?php echo __("tutorial tactic 3"); ?>"
       data-position="right" data-step="6" data-pres="tactic">

  </div>
  <div style="padding-right: 20px; padding-top: 5px;"><ul>
    <li><?php echo __("click save after edit"); ?></li>
    <li><?php echo __("help tactic"); ?></li>
  </ul></div>
  <div class="card-narrow-footer"
       data-intro="<?php echo __("tutorial tactic 4"); ?>"
       data-position="right" data-step="7" data-pres="tactic">
    <div>
      <div>
        <input type="checkbox" id="autoSave" style="margin-left:10px">
        <label for="autoSave"><?php echo __("auto save"); ?></label>
      </div>
    </div>
    <button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in"><span class="ladda-label"><?php echo __("save"); ?></span></button>
  </div>
</div>
<div class="normal-card-right drop-light-shadow player-list"  id="player-list-container">
</div>

<div class="normal-card-right large-card drop-light-shadow grayscale light-overlay  player-info-intro" id="player-skill"
     style="height: 356px;">
  <div class="card-header color-DF">
    <div class="left-header">
      <div class="col-sm-12 top-large-header">
        <span>--</span>
      </div>
      <a class="header-info" href="#"></a>
      <a class="header-help" id="player-skill-helper"></a>
    </div>
    <div class="right-header background-darker-more">
      <span class="type">-</span>
      <div class="player-face-container">
        <div class="player-face"></div>
        <div class="player-kit"></div>
      </div>
    </div>
  </div>
  <div class="card-body">
    <div class="section-special-skills">
      <div class="skill player-info-intro">
        <div class="skill-body">
          <div class="for-color-DF text">
            --
          </div>
        </div>
        <div class="skill-footer">
          <span>
          <?php echo __("palyerPosition"); ?>
          </span>
        </div>
      </div>
      <div class="skill player-info-intro">
        <div class="skill-body">
          <div class="left-leg-black"></div>
          <div class="right-leg-black"></div>
          <div class="left-leg-green"></div>
          <div class="right-leg-green"></div>
        </div>
        <div class="skill-footer">
          <span>
             <?php echo __("expert foot"); ?>
          </span>
        </div>
      </div>
      <div class="skill player-info-intro">
        <div class="skill-body">
          <div class="text">
            --
          </div>
        </div>
        <div class="skill-footer">
          <span>
            <?php echo __("overallPower"); ?>
          </span>
        </div>
      </div>
      <div class="skill player-info-intro">
        <div class="skill-body">

        </div>
        <div class="skill-footer">
          <span>
            <?php echo __("Status"); ?>
          </span>
        </div>
      </div>
    </div>
    <div style="direction: ltr; width: 100%; float: left" class="clearfix">
      <div class="general-skill-knob player-info-intro">
        <div id="knob-input-1"></div>
        <div class="text">
          <?php echo __("playerEnergy"); ?>
        </div>
      </div>
      <div class="general-skill-knob player-info-intro">
        <div id="knob-input-2"></div>
        <div class="text">
          <?php echo __("confidence"); ?>
        </div>
      </div>
      <div class="general-skill-knob player-info-intro">
        <div id="knob-input-3"></div>
        <div class="text">
          <?php echo __("amenity"); ?>
        </div>
      </div>
      <div class="general-skill-knob player-info-intro">
        <div id="knob-input-4" class="form-input"></div>
        <div class="text">
          <?php echo __("playerForm"); ?>
        </div>
      </div>
      <div class="player-play-info player-info-intro">
        <div class="flag"></div>
        <div style="float: right; padding-right: 5px;"><span class="player-age">--</span> <span><?php echo __("years old"); ?> </span><br>
          <span class="player-play-count">--</span><span><?php echo __("games played"); ?></span></div>
      </div>
    </div>
    <div class="section-general-skills player-info-intro">
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("teamwork"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("pass"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("dexterity"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("stamina"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("balance"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("talent"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div></div>
    </div>
  <div class="card-narrow-footer">
  </div>
</div>
