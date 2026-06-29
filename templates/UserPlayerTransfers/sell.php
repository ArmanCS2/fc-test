<?php
echo $this->FCTranslate->transfer(['playerList','playerInfo']);

$this->set('title_for_layout', __('Sell Player'));
//START_CSS_MINI
$this->Html->css('/libs/jquery-ui/themes/base/all.css',array("inline"=>false)); //will load the script bottom of the page
$this->Html->css('component/user-player-list',array("inline"=>false)); //will load the script bottom of the page
$this->Html->css('game/transfer',array("inline"=>false)); //will load the script bottom of the page
$this->Html->css('component/player-info',array("inline"=>false)); //will load the script bottom of the page
//END_CSS_MINI

//START_MINI
$this->Html->script("/libs/DataTables-1.10.4/media/js/jquery.dataTables.min", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("/libs/circles/circles.min", array("inline"=>false));
$this->Html->script("jalali", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("component/user-player-list", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("component/player-info", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("game/transfer-sell", array('block' => 'scriptBottom')); //will load the script bottom of the page
//END_MINI

?>
<script>
  var fc = fc || {};
  fc.response  = <?php echo(json_encode($response)); ?>;
  console.log(fc.response);
</script>
<div class="title small-title">
  <!--<img src="<?php echo $this->Url->build('/'); ?>img/template/fcicons/menubar/menubar-enteghalat.png">-->
  <!--<span>انتقالات / فروش</span>-->
</div>

<div class="normal-card-left xlarge-card drop-light-shadow" id="transferManager">
  <div class="card-header">
    <div class="left-header">
      <div class="col-sm-12 top-header">
        <span>--</span>
      </div>
      <div class="col-sm-12 bot-header med-green font-tahoma background-darker">
        <?php echo __("staff manager"); ?>
      </div>
      <a class="header-info" href="<?php echo $this->Url->build('/'); ?>staff?staff=Trainer"></a>
      <div class="header-help" id="staffTransferBtn"></div>
    </div>
    <div class="right-header background-darker-more">
      <span class="type">-</span>
      <div class="staff-card-avatar"
           data-intro="<?php echo __("tutorial sell 1"); ?>"
           data-position="left" data-step="1" data-pres="staffTransition"></div>
    </div>
  </div>
  <div class="card-body">
    <div class="trainer-section-info">
      <div class="row"
           data-intro="<?php echo __("tutorial sell 2"); ?>"
          data-position="bottom" data-step="2" data-pres="staffTransition">
        <div class="col-sm-8">
          <span class="num">
            -
          </span>
          <span>
           <?php echo __("player in season"); ?>
          </span>
        </div>
        <div class="col-sm-4 text-left">
          <?php echo __("allowed transfer"); ?>
        </div>
        <div class="col-sm-8">
          <span class="num">
            -
          </span>
          <span>
            <?php echo __("player in season"); ?>
          </span>
        </div>
        <div class="col-sm-4 text-left">
          <?php echo __("done trasfered"); ?>
        </div>
      </div>
      <div class="row"  style="margin-top:20px">
        <div class="col-sm-8">
          <div class="money-show">
            <span class="money">-</span>
          </div>
          <div class="regular-btn">
            <?php echo __("hire"); ?>
          </div>
        </div>
        <div class="col-sm-4 text-left" style="font-size:19px;">
          <?php echo __("monthly salary"); ?>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <div class="col-sm-5 left-footer background-darker-more">
        <span class="type">A</span>
        <div class="image-container"
             data-intro="<?php echo __("tutorial sell 3"); ?>"
             data-position="top" data-step="3" data-pres="staffTransition"></div>
      </div>
      <div class="col-sm-7 right-footer">
        <div class="col-sm-12 top-footer">
          <span><?php echo __("transfer building"); ?></span>
        </div>
        <div class="col-sm-12 bot-footer font-tahoma background-darker">
                <span><?php echo sprintf(__("%s decreased for tax"),"<span></span>"); ?></span>
          <a class="header-info" style="right:4px; top:-10px;" href="<?php echo $this->Url->build('/'); ?>building?building=Transferbuilding"></a>
        </div>
      </div>
      <div class="nav-item">
        <div class="col-sm-6 text-center green-gradiant selectable-tab">
          <div class="tab-icon3 tab-icon list-icon"></div>
          <span class="media-middle">
             <?php echo __("player for sale list"); ?>
          </span>
        </div>
        <div class="col-sm-6 text-center selectable-tab">
          <div class="tab-icon3 tab-icon tarikhcheh-icon"></div>
          <span class="media-middle">
             <?php echo __("player sale history"); ?>
          </span>
        </div>
      </div>
      <div class="tab-container">
      <div >
        <table id="player-for-sell"></table>
      </div>
      <div >
        <table id="sell-archive"></table>
      </div>
      </div>
    </div>
  </div>

</div>

<div class="normal-card-right drop-light-shadow player-list">
  <table id="player-list">
  </table>
  <div class="row margin-small">
    <div class="player-type text-left">
      <div class="color-ST"></div>
      <span>ST</span>
    </div>
    <div class="player-type text-left">
      <div class="color-MD"></div>
      <span>MD</span>
    </div>
    <div class="player-type text-left">
      <div class="color-DF"></div>
      <span>DF</span>
    </div>
    <div class="player-type text-left">
      <div class="color-GK"></div>
      <span>GK</span>
    </div>
    <div class="filter-input">
    </div>
  </div>
</div>

<div class="normal-card-right large-card drop-light-shadow grayscale light-overlay" id="player-skill">
  <div class="card-header color-DF">
    <div class="left-header">
      <div class="col-sm-12 top-large-header">
        <span>--</span>
      </div>
      <a class="header-info" href="#"></a>
      <a class="header-help"  id="player-skill-helper"></a>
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
      <div class="skill">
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
      <div class="skill">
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
      <div class="skill">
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
      <div class="skill">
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
      <div class="player-play-info">
        <div class="flag"></div>
        <div style="float: right; padding-right: 5px;"><span class="player-age">--</span> <span><?php echo __("years old"); ?> </span><br>
          <span class="player-play-count">--</span><span><?php echo __("games played"); ?></span></div>
      </div>
    </div>
    <div class="section-general-skills">
      <div class="skill-progress progress-large"><div class="progress-value">--</div><div class="progress-name"><?php echo __("teamwork"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("pass"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("dexterity"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("stamina"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("balance"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("confidence"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("wfusage"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("talent"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div>
      <div class="skill-progress progress-normal"><div class="progress-value">--</div><div class="progress-name"><?php echo __("amenity"); ?></div><div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
        <div style="width: 0%;" class="ui-progressbar-value ui-widget-header ui-corner-left"></div></div></div></div>  </div>
  <div class="card-narrow-footer">
  </div>
</div>
