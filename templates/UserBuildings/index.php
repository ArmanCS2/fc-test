<?php
echo $this->FCTranslate->building();
$this->set('title_for_layout', __('Buildings'));
//START_CSS_MINI
    $this->Html->css("game/building", array("inline"=>false));
//END_CSS_MINI

//START_MINI
    $this->Html->script("game/buildings", array('block' => 'scriptBottom')); //will load the script bottom of the page
//END_MINI
?>
<script>
  var fc = fc || {};
  fc.response  = <?php echo(json_encode($response)); ?>;;
  console.log(fc.response);
</script>

<div class="title" style="display: none">
  <!--<img src="<?php echo $this->Url->build('/'); ?>img/template/fcicons/menubar/menubar-modiriat.png">-->
  <!--<span>مدیریت</span>-->
</div>
<div class="row" style="margin-top: 8px;">
  <div class="col-sm-12" style="padding-right: 32px;">
        <span>
            <?php echo __("total monthly salary buildings"); ?>:
        </span>
    <div class="highlight" style="width: 140px">
      <div id="fee_coin_price"></div>
      <div class="icon-20 coin-icon" style="float: left"></div>
    </div>
    <span class="diamond-plus">+</span>
    <div class="highlight" style="width: 70px">
      <div id="fee_diamond_price"></div>
      <div class="icon-20 Diamond-icon" style="float: left"></div>
    </div>
    <a class="header-help" id="building-intro-btn" style="top:0;left:32px;z-index: 900"></a>
  </div>
</div>
<div class="building-row-outer">
  <div class="building-left-handler"></div>
  <div class="building-right-handler"></div>
<div class="building-row"
     data-intro="<?php echo __("tutorial stadium building page intro"); ?>"
     data-position="bottom" data-step="1" data-pres="building">
  <div class="inner-scroller animation-position">
    <div class="building-type-card selected Stadium parent-select" data-building="Stadium">
      <div class="building-name">
        <?php echo __("stadium"); ?>
      </div>
      <div class="building-image">
        <div class="level"></div>
        <div class="avatar-icon"></div>
      </div>
      <div class="building-price clearfix">
        <div><span></span><?php echo __("till payment"); ?> </div>
        <div class="price"><div></div><div class="icon-19 coin-icon-dark"></div></div>
      </div>
      <div class="building-info">
        <?php echo __("current capacity"); ?>
                <span></span>
        <?php echo __("person"); ?>
      </div>
    </div>
    <div class="building-type-card Hospital parent-select" data-building="Hospital">
      <div class="building-name">
        <?php echo __("hospital"); ?>
      </div>
      <div class="building-image">
        <div class="level"></div>
        <div class="avatar-icon"></div>
      </div>
      <div class="building-price">
        <div><span></span><?php echo __("till payment"); ?> </div>
        <div class="price"><div></div><div class="icon-20 coin-icon-dark"></div></div>
      </div>
      <div class="building-info">
        <?php echo __("increase preparation"); ?>
        <span></span>
        %
      </div>
    </div>
    <div class="building-type-card Transport parent-select" data-building="Transport">
      <div class="building-name">
        <?php echo __("public transfer"); ?>
      </div>
      <div class="building-image">
        <div class="level"></div>
        <div class="avatar-icon"></div>
      </div>
      <div class="building-price">
        <div><span></span><?php echo __("till payment"); ?> </div>
        <div class="price"><div></div><div class="icon-20 coin-icon-dark"></div></div>
      </div>
      <div class="building-info">
        <?php echo __("increase satisfactory"); ?>
        <span></span>
        %
      </div>
    </div>
    <div class="building-type-card Rnd parent-select" data-building="Rnd">
      <div class="building-name">
        <?php echo __("research and development"); ?>
      </div>
      <div class="building-image">
        <div class="level"></div>
        <div class="avatar-icon"></div>
      </div>
      <div class="building-price">
        <div><span></span><?php echo __("till payment"); ?> </div>
        <div class="price"><div></div><div class="icon-20 coin-icon-dark"></div></div>
      </div>
      <div class="building-info">
        <?php echo __("research"); ?>
        <span></span>
        <?php echo __("unit per day"); ?>
      </div>
    </div>
    <div class="building-type-card Managebuilding parent-select" data-building="Managebuilding">
      <div class="building-name">
        <?php echo __("team management"); ?>
      </div>
      <div class="building-image">
        <div class="level"></div>
        <div class="avatar-icon"></div>
      </div>
      <div class="building-price">
        <div><span></span><?php echo __("till payment"); ?> </div>
        <div class="price"><div></div><div class="icon-20 coin-icon-dark"></div></div>
      </div>
      <div class="building-info">
        <?php echo __("produce"); ?>
        <span></span>
        <?php echo __("coin per hour"); ?>
      </div>
    </div>
    <div class="building-type-card Trainingground parent-select" data-building="Trainingground">
      <div class="building-name">
        <?php echo __("train court"); ?>
      </div>
      <div class="building-image">
        <div class="level"></div>
        <div class="avatar-icon"></div>
      </div>
      <div class="building-price">
        <div><span></span><?php echo __("till payment"); ?> </div>
        <div class="price"><div></div><div class="icon-20 coin-icon-dark"></div></div>
      </div>
      <div class="building-info">
        <span></span>
        <?php echo __("minutes train per day"); ?>
      </div>
    </div>
    <div class="building-type-card Transferbuilding parent-select" data-building="Transferbuilding">
      <div class="building-name">
        <?php echo __("transfer"); ?>
      </div>
      <div class="building-image">
        <div class="level"></div>
        <div class="avatar-icon"></div>
      </div>
      <div class="building-price">
        <div><span></span><?php echo __("till payment"); ?> </div>
        <div class="price"><div></div><div class="icon-20 coin-icon-dark"></div></div>
      </div>
      <div class="building-info">
        <span></span>
        <?php echo __("transfer per season"); ?>
      </div>
    </div>
    <div class="building-type-card Youthacademy parent-select" data-building="Youthacademy">
      <div class="building-name">
        <?php echo __("youth academy"); ?>
      </div>
      <div class="building-image">
        <div class="level hide"></div>
        <div class="avatar-icon youth-icon"></div>
      </div>
      <div class="building-price">
        <button class="btn btn-ok" style="margin-top:6px;margin-right: 40px"><?php echo __("buy"); ?></button>
      </div>
      <div class="building-info">
        <?php echo __("transfer young player"); ?>
      </div>
    </div>
  </div>
</div>
  </div>
<div class="building-tab-nav"
     data-intro="<?php echo __("tutorial stadium building page"); ?>"
     data-position="bottom" data-step="2" data-pres="building">
  <div class="building-tab Stadium selected">
    <div></div>
    <div><?php echo __("stadium"); ?></div>
  </div>
  <div class="building-tab Pitchgrass">
    <div></div>
    <div><?php echo __("grass"); ?></div>
  </div>
  <div class="building-tab Seat">
    <div></div>
    <div><?php echo __("seats"); ?></div>
  </div>
  <div class="building-tab Scoreboard">
    <div></div>
    <div><?php echo __("result board"); ?></div>
  </div>
  <div class="building-tab Restaurant">
    <div></div>
    <div><?php echo __("restaurant"); ?></div>
  </div>
  <div class="building-tab Museum">
    <div></div>
    <div><?php echo __("museum"); ?></div>
  </div>
  <div class="building-tab Dressing">
    <div></div>
    <div><?php echo __("dressing room"); ?></div>
  </div>
  <div class="building-tab Parking">
    <div></div>
    <div><?php echo __("parking"); ?></div>
  </div>
</div>
<div class="building-body">
</div>
<div class="building-card-item drop-light-shadow sample-card hide">
  <div class="card-header">
    <div class="left-header">
      <div class="col-sm-12 top-large-header"  style="padding-top: 3px;">
        <span></span>
      </div>
    </div>
    <div class="right-header">
      <span class="type" style="left:13px; top: 13px;">-</span>
      <div class="tik invisible"></div>
      <div class="building-avatar-icon"></div>
    </div>
  </div>
  <div class="card-body clearfix">
    <div class="row">
      <div class="col-sm-3">
        <div class="absolute-down">
          <button class="btn btn-inline ladda-button small-btn" data-style="zoom-in" style="width:90px"><span class="ladda-label"><?php echo __("upgrade"); ?></span></button>
        </div>
      </div>
      <div class="col-sm-6">
        <div class="row" style="position: absolute;bottom:-85px; left:15px; width: 265px;">
        </div>
      </div>
      <div class="col-sm-3"></div>
    </div>
  </div>
</div>
