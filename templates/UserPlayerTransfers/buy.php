<?php
echo $this->FCTranslate->transfer(['playerInfo']);

$this->set('title_for_layout', __('Buy Player'));
//START_CSS_MINI
$this->Html->css('/libs/jquery-ui/themes/base/all.css',array("inline"=>false)); //will load the script bottom of the page
$this->Html->css('game/transfer',array("inline"=>false)); //will load the script bottom of the page
$this->Html->css('component/player-info',array("inline"=>false)); //will load the script bottom of the page
//END_CSS_MINI

//START_MINI
$this->Html->script("/libs/DataTables-1.10.4/media/js/jquery.dataTables.min", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("/libs/circles/circles.min", array("inline"=>false));
$this->Html->script("jalali", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("game/transfer-buy", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("component/player-info", array('block' => 'scriptBottom')); //will load the script bottom of the page
//END_MINI

?>
<script>
  var fc = fc || {};
  fc.response  = <?php echo(json_encode($response)); ?>;
  console.log(fc.response);
</script>
<div class="title small-title">
  <!--<img src="<?php echo $this->Url->build('/'); ?>img/template/fcicons/menubar/menubar-enteghalat.png">-->
  <!--<span>انتقالات / خرید بازیکن</span>-->
</div>


<div class="normal-card-left drop-light-shadow">
  <table id="player-search-list">
  </table>
</div>
<div class="normal-card-right drop-light-shadow" id="search-card"
     data-intro="<?php echo __("tutorial buy 1"); ?>"
     data-position="left" data-step="1" data-pres="buyTransition">
  <a class="header-help" style="background-color: #18742F" href="#" id="buyTransitionBtn"></a>
  <div class="row" style="width: 350px;"
       data-intro="<?php echo __("tutorial buy 2"); ?>"
       data-position="left" data-step="2" data-pres="buyTransition">
    <div class="col-sm-10" style="direction: ltr;">
        <span class="position-btn color-ST">
          ST
        </span>
        <span class="position-btn color-MD selected">
          MD
        </span>
        <span class="position-btn color-DF selected">
          DF
        </span>
        <span class="position-btn color-GK selected">
          GK
        </span>
    </div>
    <div class="col-sm-2 text-left">
      <span><?php echo __("palyerPosition"); ?>:</span>
    </div>
  </div>
  <div class="row" style="margin-top: 4px">
    <div class="col-sm-4 skill-select-btn"  style="padding-right: 0px" data-target="general-info">
      <div class="no-overflow"
           data-intro="<?php echo __("tutorial buy 3"); ?>"
           data-position="left" data-step="4" data-pres="buyTransition">
        <div class="tab-icon tab-icon2 joziat-icon"></div>
        <span class="media-middle">
          <?php echo __("personalDetails"); ?>
        </span>
      </div>
    </div>
    <div class="col-sm-4 skill-select-btn" style="padding:0;" data-target="general-talent">
      <div class="green-gradiant no-overflow"
           data-intro="<?php echo __("tutorial buy 4"); ?>"
           data-position="left" data-step="5" data-pres="buyTransition">
        <div class="tab-icon tab-icon2 omoomi-icon"></div>
        <span class="media-middle">
          <?php echo __("publicSkills"); ?>
        </span>
      </div>
    </div>
    <div class="col-sm-4 skill-select-btn"  style="padding-left: 0;" data-target="special-talent">
      <div class="no-overflow" style="padding-right: 40px;"
           data-intro="<?php echo __("tutorial buy 5"); ?>"
           data-position="left" data-step="6" data-pres="buyTransition">
        <div class="tab-icon tab-icon2 takhassosi-icon" style="margin-right: 25px;"></div>
        <span class="media-middle">
          <?php echo __("expertSkills"); ?>
          <span class="player-position">
            ST
          </span>
        </span>

      </div>
    </div>
  </div>
  <div class="search-card-body">
    <div class="special-talent talent">

    </div>
    <div class="general-talent talent"
         data-intro="<?php echo __("tutorial buy 6"); ?>"
         data-position="left" data-step="3" data-pres="buyTransition">

    </div>
    <div class="general-info talent">

    </div>

    <form class="form-inline card-narrow-footer train-options" id="search-form"
          data-intro="<?php echo __("tutorial buy 7"); ?>"
          data-position="left" data-step="7" data-pres="buyTransition">
      <div class="form-group">
        <label for="start-amount">
          <?php echo __("price"); ?>:
        </label>
        <div class="form-validation" style="display: inline-block">
          <input class="form-control" type="text" id="start-amount" value="" style="width: 100px"
                 data-parsley-type="integer"  data-parsley-type-message="<?php echo __("you should enter number"); ?>">
          <div class="error-sign" title="">!
            <div class="validation-mes"></div>
          </div>
        </div>
      </div>
      <div class="form-group">
        <label for="end-amount">
          <?php echo __("from"); ?>
        </label>
        <div class="form-validation" style="display: inline-block">
          <input class="form-control" type="text" id="end-amount" value=""  style="width: 100px"
                 data-parsley-type="integer" data-parsley-type-message="<?php echo __("you should enter number"); ?>"">
          <div class="error-sign" title="">!
            <div class="validation-mes"></div>
          </div>
        </div>
      </div>
      <div class="form-group">
        <div class="float-r coin-icon icon-20 icon-toggle selected"></div>
        <div class="float-r Diamond-icon icon-20 icon-toggle"></div>
      </div>
      <button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in" style="font-size: 14px;margin-top: 4px;"><span class="ladda-label"> <?php echo __("search"); ?></span></button>
    </form>

  </div>
</div>
<div class="normal-card-left large-card drop-light-shadow grayscale light-overlay" id="player-skill">
  <div class="card-header color-DF">
    <div class="left-header">
      <div class="col-sm-12 top-large-header">
        <span>--</span>
      </div>
      <a class="header-info" href="#"></a>
      <a class="header-help" href="#"></a>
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
           <?php echo __("playerForm"); ?>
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
          <div  class="text">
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
      <div class="player-play-info clearfix">
        <div class="flag"></div>
        <div style="float: right; padding-right: 5px;"><span class="player-age">--</span> <span><?php echo __("years old"); ?> </span><br>
          <span class="player-play-count">--</span><span><?php echo __("games played"); ?></span></div>
      </div>
    </div>
    <div class="section-general-skills player-info-intro" data-intro='firstStep!' data-position="left" data-step="11" data-pres="playerInfo">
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
<div class="normal-card-right large-card drop-light-shadow" id="transferManager">
  <div class="card-header">
    <div class="left-header">
      <div class="col-sm-12 top-header">
        <span>--</span>
      </div>
      <div class="col-sm-12 bot-header background-darker font-tahoma">
        <?php echo __("staff manager"); ?>
      </div>
      <a class="header-info" href="<?php echo $this->Url->build('/'); ?>staff?staff=Transfermanager"></a>
      <div class="header-help"></div>
    </div>
    <div class="right-header background-darker-more">
      <span class="type">-</span>
      <div class="staff-card-avatar"></div>
    </div>
  </div>
  <div class="card-body">
    <div class="trainer-section-info">
      <div class="row">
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
        </div>
        <div class="col-sm-4 text-left" style="font-size:19px;">
          <?php echo __("monthlySalary"); ?>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-sm-6 col-sm-offset-6 text-center" style="line-height: 42px; height: 42px;">
        <div class="buy-icon icon-28"></div>
        <span class="media-middle">
          <?php echo __("history bought"); ?>
        </span>
      </div>
    </div>
    <table id="transfer-archive">

    </table>
  </div>
</div>
