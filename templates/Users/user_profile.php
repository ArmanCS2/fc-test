<?php
echo $this->FCTranslate->userProfile(['playerList','playerInfo','cupPopUp']);

$this->set('title_for_layout', __('User Profile'));
//START_CSS_MINI
$this->Html->css('../libs/jquery-ui/themes/base/all.css',array("inline"=>false)); //will load the script bottom of the page
$this->Html->css("component/faceDesign", array("inline"=>false));
$this->Html->css('component/player-info',array("inline"=>false)); //will load the script bottom of the page
$this->Html->css('component/cupPopUp',array("inline"=>false)); //will load the script bottom of the page
$this->Html->css("game/userProfile", array("inline"=>false));
//END_CSS_MINI

//START_MINI
$this->Html->script("../libs/DataTables-1.10.4/media/js/jquery.dataTables.min", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("../libs/circles/circles.min", array("inline"=>false));
$this->Html->script("jalali", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("../libs/highcharts/js/highcharts", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("../libs/tinymce/tinymce.jquery.min", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("component/faceDesign", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/player-info", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("component/cupPopUp", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("game/userProfile", array('block' => 'scriptBottom')); //will load the script bottom of the page
//END_MINI
?>
<script>
  var fc = fc || {};
    fc.response  = <?php echo(json_encode($response)); ?>;
    console.log(fc.response);
</script>

<div class="normal-card-left drop-light-shadow"
     data-intro='<?php echo __("tutorial userprofile 1"); ?>'
     data-position="top" data-step="1" data-pres="userProfile">
  <div class="card-header light-green" id="userInfo">
    <div class="middle-header"
         data-intro='<?php echo __("tutorial userprofile 2"); ?>'
         data-position="bottom" data-step="2" data-pres="userProfile">
      <div class="col-sm-6 top-header" style="text-align:left;">
        <div class="level-progress progress-normal"><div class="progress-level">3</div><div class="progress-name"></div>
          <div aria-valuenow="80" aria-valuemax="100" aria-valuemin="0" role="progressbar" class="prog-bar ui-progressbar ui-widget ui-widget-content ui-corner-all">
          </div></div>
      </div>
      <div class="col-sm-6 top-header" style="padding-right: 180px;">
        <span>--</span>
      </div>
      <a class="header-help" href="#" id="userProfileBtn"></a>
      <div class="col-sm-12 bottom-header background-darker-more" style="width: 772px">
        <span><?php echo __("online"); ?></span>
      </div>
    </div>
    <div class="right-header background-darker-more">
      <a class="logo-150" style="height: 180px;display: block" href="<?php echo $this->Url->build('/'); ?>users/setting?section=logo"
         data-intro='<?php echo __("tutorial userprofile 3"); ?>'
           data-position="left" data-step="3" data-pres="userProfile"></a>
    </div>
  </div>
  <div class="card-body clearfix">
    <div class="card-stats" style="padding-right: 180px;">
      <div class="player-stats">
        <div class="stat-item totalrank">
          <div class="text"><span>
            <?php echo __("total rank"); ?>
          </span></div>
          <div class="number">

          </div>
        </div>
        <div class="stat-item weeklyrank">
          <div class="text">
            <?php echo __("weekly rank"); ?>

          </div>
          <div class="number">

          </div>
        </div>
        <div class="stat-item score">
          <div class="text">
            <?php echo __("total score"); ?>

          </div>
          <div class="number">

          </div>
        </div>
        <div class="stat-item weeklyscore">
          <div class="text">
            <?php echo __("weekly score"); ?>

          </div>
          <div class="number">

          </div>
        </div>
        <div class="stat-item reputation">
          <div class="text">
            <?php echo __("reputation"); ?>

          </div>
          <div class="number">

          </div>
        </div>
      </div>
    </div>
    <div class="card-stats" style="padding-right: 10px;"
         data-intro='<?php echo __("tutorial userprofile 4"); ?>'
         data-position="left" data-step="4" data-pres="userProfile">
      <div class="stat-fans fanclub">
        <div class="text">
          <?php echo __("fans number"); ?>

        </div>
        <div class="number">
        </div>
      </div>
      <div class="stat-fans fanhappiness" style="padding-right: 10px">
        <div class="text">
          <?php echo __("fans happiness"); ?>
        </div>
        <div class="number">
        </div>
      </div>
      <div class="stat-scores clearfix">
        <div class="stat-score-win" style="float: left;">
          <div class="stat-item clearfix goalsfor" style="border-color: green">
            <div class="text" style="background-color: green; float: left;text-align: right;">
              <?php echo __("goal how many"); ?>
            </div>
            <div class="number" style="text-align: left">

            </div>
          </div>
        </div>
        <div class="stat-score-lost" style="float: right">
          <div class="stat-item clearfix goalsagainst" style="border-color: red">
            <div class="text" style="background-color: red; float:right">
              <?php echo __("goal how many lose"); ?>
            </div>
            <div class="number">

            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card-stats text-left" style="padding-left: 180px">
      <div class="player-stats">
        <div class="stat-item total-game">
          <div class="text"><span>
              <?php echo __("total games"); ?>
          </span></div>
          <div class="number">

          </div>
        </div>
        <div class="stat-item friendly">
          <div class="text">
            <?php echo __("friendly matches"); ?>
          </div>
          <div class="number">

          </div>
        </div>
        <div class="stat-item win">
          <div class="text">
            <?php echo __("win"); ?>
          </div>
          <div class="number">

          </div>
        </div>
        <div class="stat-item draw">
          <div class="text">
            <?php echo __("draw"); ?>
          </div>
          <div class="number">

          </div>
        </div>
        <div class="stat-item loss">
          <div class="text">
            <?php echo __("loose"); ?>
          </div>
          <div class="number">

          </div>
        </div>
      </div>
    </div>
    <div class="sponsor-wrapper">
      <div class="sponsor-logo"></div>
      <div class="sponsor-desc">
        <?php echo __("team sponsor"); ?>
      </div>
    </div>
    <div class="card-player-info"
         data-intro='<?php echo __("tutorial userprofile 5"); ?>'
         data-position="left" data-step="5" data-pres="userProfile">
      <div class="tab-icon2 tab-icon roshd-icon"></div>
      <div class="head">
        <?php echo __("team chart grow"); ?>

      </div>
      <div class="body">
        <div id="c3-chart" class="c3-chart-container"></div>
      </div>
    </div>
    <div class="card-player-info" >
      <div class="tab-icon2 tab-icon achievements-icon"></div>
      <div class="head">
        <?php echo __("team achievement"); ?>
      </div>
      <div class="body">
        <div class="achievement league-first"
             data-intro='<?php echo __("tutorial userprofile 6"); ?>'
             data-position="left" data-step="6" data-pres="userProfile">
          <div class="achievement-image"><div class="league-first-cup-icon cup-icon"></div></div>
          <div class="achievement-number">-</div>
          <div class="achievement-title"><?php echo __("championship"); ?><br><?php echo __("League"); ?></div>
        </div>
        <div class="achievement league-sec"
             data-intro='<?php echo __("tutorial userprofile 7"); ?>'
             data-position="left" data-step="7" data-pres="userProfile">
          <div class="achievement-image"><div class="league-second-cup-icon cup-icon"></div></div>
          <div class="achievement-number">-</div>
          <div class="achievement-title"><?php echo __("secondPlace"); ?> <br> <?php echo __("League"); ?></div>
        </div>
        <div class="achievement league-third"
             data-intro='<?php echo __("tutorial userprofile 8"); ?>'
             data-position="left" data-step="8" data-pres="userProfile">
          <div class="achievement-image"><div class="league-third-cup-icon cup-icon"></div></div>
          <div class="achievement-number">-</div>
          <div class="achievement-title"><?php echo __("third"); ?><br><?php echo __("League"); ?></div>
        </div>
        <div class="achievement tour-winner"
             data-intro='<?php echo __("tutorial userprofile 9"); ?>'
             data-position="left" data-step="9" data-pres="userProfile">
          <div class="achievement-image"><div class="tournament-cup-icon cup-icon"></div></div>
          <div class="achievement-number">-</div>
          <div class="achievement-title"><?php echo __("championship knock out"); ?></div>
        </div>
        <div class="achievement friendly-tour"
             data-intro='<?php echo __("tutorial userprofile 10"); ?>'
             data-position="left" data-step="10" data-pres="userProfile">
          <div class="achievement-image"><div class="friendly-cup-icon cup-icon"></div></div>
          <div class="achievement-number">-</div>
          <div class="achievement-title"><?php echo __("championship friendly"); ?></div>
        </div>
        <div class="achievement total-winner"
             data-intro='<?php echo __("tutorial userprofile 11"); ?>'
             data-position="left" data-step="11" data-pres="userProfile">
          <div class="achievement-image"><div class="best-player-cup-icon cup-icon"></div></div>
          <div class="achievement-number">-</div>
          <div class="achievement-title"><?php echo __("top championship"); ?></div>
        </div>
      </div>
    </div>
    <div class="card-player-info" style="height: 275px;"
         data-intro='<?php echo __("tutorial userprofile 12"); ?>'
         data-position="left" data-step="12" data-pres="userProfile">
      <div class="tab-icon2 tab-icon recent-game-icon"></div>
      <div class="head">
        <?php echo __("last played games"); ?>
      </div>
      <div class="body drop-light-shadow">
        <table id="last-game-table"></table>
      </div>
    </div>
    <div class="card-player-info" style="margin-left: 0; width: 472px;"
         data-intro='<?php echo __("tutorial userprofile 13"); ?>'
         data-position="right" data-step="13" data-pres="userProfile">
      <div class="tab-icon2 tab-icon friends-icon"></div>
      <div class="head">
        <?php echo __("friends list"); ?>
      </div>
      <div class="nano">
        <div class="body friend-list drop-light-shadow nano-content" style="direction: ltr;">
          <div class="friend drop-light-shadow sample-card hide" style="direction: rtl">
            <div class="avatar"></div>
            <div class="friend-icon">
              <span>+</span>
            </div>
            <a class="player-name">
              <span></span>
            </a>
          </div>
        </div>
      </div>
    </div>
    <div class="card-player-info"
         data-intro='<?php echo __("tutorial userprofile 14"); ?>'
         data-position="left" data-step="14" data-pres="userProfile">
      <div class="tab-icon2 tab-icon player-list-icon"></div>
      <div class="head">
        <?php echo __("playerList"); ?>
      </div>
      <div class="body">
        <div class="normal-card-right drop-light-shadow grayscale light-overlay" id="player-skill" style="height: 354px;">
          <div class="card-header color-DF">
            <div class="left-header">
              <div class="col-sm-12 top-large-header">
                <div class="form-group text-center custom-select-wrapper large-select" style="margin-top:3px;">
                  <label class="sr-only" for="select-player"><?php echo __("playerName"); ?></label>
                  <select id="select-player"></select>
                </div>
              </div>
              <a class="header-info" href="#"></a>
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
            <?php echo __("playerPosition"); ?>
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
        </div>
      </div>
    </div>
    <div class="card-player-info "
         data-intro='<?php echo __("tutorial userprofile 15"); ?>'
         data-position="right" data-step="15" data-pres="userProfile">
      <div class="tab-icon2 tab-icon buildings-icon"></div>
      <div class="head">
        <?php echo __("building team"); ?>
      </div>
      <div class="body">
        <div class="building-card-item drop-light-shadow Userstadium" STYLE="width: 100%">
          <div class="building-header-right">
            <span></span>
            <div class="building-img"></div>
          </div>
          <div class="building-header-left" style="padding-top: 10px;width: 250px;font-size:20px">
            <span> </span>
            <span class="number">-</span>
            <span> </span>
          </div>
          <div class="building-header-bottom background-darker-more">
              <?php echo __("stadium"); ?>
          </div>
        </div>
        <div class="building-card-item drop-light-shadow Hospital">
          <div class="building-header-right">
            <span>A</span>
            <div class="building-img"></div>
          </div>
          <div class="building-header-left">
            <span><?php echo __("increase preparation"); ?> </span>
            <span class="number"></span>
            <span> %</span>
          </div>
          <div class="building-header-bottom background-darker-more">
              <?php echo __("hospital"); ?>
          </div>
        </div>
        <div class="building-card-item drop-light-shadow Transport">
          <div class="building-header-right">
            <span>A</span>
            <div class="building-img"></div>
          </div>
          <div class="building-header-left">
            <span><?php echo __("increase fan satisfactory"); ?> </span>
            <span class="number">-</span>
            <span> %</span>
          </div>
          <div class="building-header-bottom background-darker-more">
              <?php echo __("public transfer"); ?>
          </div>
        </div>
        <div class="building-card-item drop-light-shadow Rnd">
          <div class="building-header-right">
            <span>A</span>
            <div class="building-img"></div>
          </div>
          <div class="building-header-left">
            <span><?php echo __("research"); ?> </span>
            <span class="number">-</span>
            <span> <?php echo __("unit per hour"); ?></span>
          </div>
          <div class="building-header-bottom background-darker-more">
              <?php echo __("researchBuilding"); ?>
          </div>
        </div>
        <div class="building-card-item drop-light-shadow Managebuilding">
          <div class="building-header-right">
            <span>A</span>
            <div class="building-img"></div>
          </div>
          <div class="building-header-left">
            <span><?php echo __("produce"); ?></span>
              <span class="number">-</span>
            <span><?php echo __("coin per hour"); ?></span>
          </div>
          <div class="building-header-bottom background-darker-more">
              <?php echo __("team management"); ?>
          </div>
        </div>
        <div class="building-card-item drop-light-shadow Transferbuilding" style="margin-bottom: 0">
          <div class="building-header-right">
            <span>A</span>
            <div class="building-img"></div>
          </div>
          <div class="building-header-left">
            <span class="number">-</span>
            <span> <?php echo __("transfer per season"); ?></span>
          </div>
          <div class="building-header-bottom background-darker-more">
              <?php echo __("transfer-title"); ?>
          </div>
        </div>
        <div class="building-card-item drop-light-shadow Youthacademy" style="margin-bottom: 0;">
          <div class="building-header-right">
            <span>A</span>
            <div class="building-img"></div>
          </div>
          <div class="building-header-left">
            <span class="number">-</span>
            <span><?php echo __("youthPlayerTransfer"); ?></span>
          </div>
          <div class="building-header-bottom background-darker-more">
              <?php echo __("youth-title"); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="card-narrow-footer">

  </div>
</div>