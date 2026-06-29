<?php
echo $this->FCTranslate->staff();

$this->set('title_for_layout', __('Staffs'));
//START_MINI
    $this->Html->script("game/staff", array('block' => 'scriptBottom')); //will load the script bottom of the page
//END_MINI
//START_CSS_MINI
    $this->Html->css("game/staff", array("inline"=>false));
//END_CSS_MINI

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
            <?php echo __("total monthly salary staff"); ?>:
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
  </div>
</div>
<div class="staff-row">
  <div class="staff-type-card Assistantcoach selected parent-select buyStaff" data-staff="Assistantcoach">
    <div class="staff-name">
        <?php echo __("assistant coach"); ?>
    </div>
    <div class="staff-image">
      <div class="avatar-icon"></div>
    </div>
    <div class="staff-price clearfix">
      <div class="level"></div>
      <div class="price"><div class="icon-20 coin-icon-dark"></div><div></div></div>
    </div>
    <div class="staff-info">
      <div class="staff-title">
      </div>
      <div class="staff-subtitle no-overflow">
        <span>
        </span>
      </div>
    </div>
  </div>
  <div class="staff-type-card Trainer parent-select buyStaff" data-staff="Trainer">
    <div class="staff-name">
        <?php echo __("coach trainer"); ?>
    </div>
    <div class="staff-image">
      <div class="avatar-icon"></div>
    </div>
    <div class="staff-price">
      <div class="level"></div>
      <div class="price"><div></div><div class="icon-20 coin-icon-dark"></div></div>
    </div>
    <div class="staff-info">
      <div class="staff-title">
      </div>
      <div class="staff-subtitle no-overflow">
        <span>
        </span>
      </div>
    </div>
  </div>
  <div class="staff-type-card Doctor parent-select buyStaff" data-staff="Doctor">
    <div class="staff-name">
        <?php echo __("doctor"); ?>
    </div>
    <div class="staff-image">
      <div class="default-icon staff-doctor-icon"></div>
      <div class="avatar-icon"></div>
    </div>
    <div class="staff-price">
        <?php echo __("decrease injury time"); ?>
    </div>
    <div class="staff-info">
      <button class="btn btn-ok" style="margin-top:6px;"> <?php echo __("hire"); ?></button>
    </div>
  </div>
  <div class="staff-type-card Bodybuildingtrainer parent-select buyStaff" data-staff="Bodybuildingtrainer">
    <div class="staff-name">
        <?php echo __("bodybyilding trainer"); ?>
    </div>
    <div class="staff-image">
      <div class="default-icon staff-builder-icon"></div>
      <div class="avatar-icon"></div>
    </div>
    <div class="staff-price">
        <?php echo __("decrease injury time and increase energy faster"); ?>
    </div>
    <div class="staff-info">
      <button class="btn btn-ok" style="margin-top:6px;"><?php echo __("hire"); ?></button>
    </div>
  </div>
  <div class="staff-type-card Transfermanager parent-select buyStaff" data-staff="Transfermanager">
    <div class="staff-name">
        <?php echo __("staff manager"); ?>
    </div>
    <div class="staff-image">
      <div class="default-icon staff-transfer-icon"></div>
      <div class="avatar-icon"></div>
    </div>
    <div class="staff-price">
        <?php echo __("increase transfer number in a season"); ?>
    </div>
    <div class="staff-info">
      <button class="btn btn-ok" style="margin-top:6px;"> <?php echo __("hire"); ?></button>
    </div>
  </div>
  <div class="staff-type-card Coachacademy parent-select buyStaff" data-staff="Coachacademy">
    <div class="staff-name">
        <?php echo __("coach academy"); ?>
    </div>
    <div class="staff-image">
      <div class="default-icon staff-youth-icon"></div>
      <div class="avatar-icon"></div>
    </div>
    <div class="staff-price">
        <?php echo __("increase academy power faster"); ?>
    </div>
    <div class="staff-info">
      <button class="btn btn-ok" style="margin-top:6px;"><?php echo __("hire"); ?></button>
    </div>
  </div>
</div>
<div class="staff-body">
</div>

<div class="staff-card-item drop-light-shadow hide sample-card">
  <div class="card-header">
    <div class="left-header">
      <div class="col-sm-12 top-large-header">
        <span>--</span>
      </div>
    </div>
    <div class="right-header">
      <span class="type">-</span>
      <div class="tik invisible"></div>
      <div class="staff-card-avatar"></div>
    </div>
  </div>
  <div class="card-body clearfix">
    <div class="row" style="height:97px;">
      <div class="col-sm-9 col-sm-offset-3" id="stats-wrapper">
      </div>
      <div class="card-narrow-footer">
        <button class="btn btn-sm ladda-button small-btn" data-style="zoom-in" style="min-width: 100px"><span class="ladda-label"><?php echo __("hire"); ?></span></button>
      </div>
    </div>
  </div>
</div>
