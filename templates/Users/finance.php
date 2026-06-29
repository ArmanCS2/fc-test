<?php
echo $this->FCTranslate->finance();
$this->set('title_for_layout', __('Finance'));
//START_MINI
$this->Html->script("jalali", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/jalalijscalendar/calendar", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/jalalijscalendar/calendar-setup", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/jalalijscalendar/lang/calendar-fa", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/highcharts/js/highcharts", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("game/finance", array('block' => 'scriptBottom'));//will load the script bottom of the page
//END_MINI

$this->Html->css("/libs/jalalijscalendar/skins/calendar-green", array("inline"=>false));
$this->Html->css("game/finance", array("inline"=>false));
?>
<script>
    var fc=fc||{};
    fc.response  = <?php echo(json_encode($response)); ?>;
    console.log(fc.response);
</script>

<div class="title" style="display: none">
  <!--<img src="<?php echo $this->Url->build('/'); ?>img/template/fcicons/menubar/menubar-modiriat.png">-->
  <!--<span>حسابداری</span>-->
</div>
<form class="form-inline" autocomplete="off" style="width: 900px; margin: 16px 16px 8px;">
  <div class="form-group custom-select-wrapper">
    <select id="docType">
      <option value="all"><?php echo __("all"); ?></option>
      <option value="charge"><?php echo __("charge"); ?></option>
      <option value="income"><?php echo __("income"); ?></option>
    </select>
  </div>
  <div class="form-group custom-select-wrapper">
    <select id="docService">
      <option value="all"><?php echo __("all"); ?></option>
      <option value="transferPlayer"><?php echo __("transfer player"); ?></option>
      <option value="salaryPlayer"><?php echo __("salary player"); ?></option>
      <option value="salaryStaff"><?php echo __("salary staff"); ?></option>
      <option value="maintenanceBuilding"><?php echo __("building maintenance"); ?></option>
      <option value="buyBuilding"><?php echo __("buy building"); ?></option>
      <option value="StadiumIncome"><?php echo __("stadium income"); ?></option>
      <option value="buyDiamond"><?php echo __("buy diamond"); ?></option>
    </select>
  </div>
  <div class="form-group">
    <label for="startDate" ><?php echo __("from"); ?></label>
    <input id="startDate" type="text" class="form-control input-date" readonly>
  </div>
  <div class="form-group" >
    <label for="endDate" ><?php echo __("till"); ?></label>
    <input id="endDate" type="text" class="form-control input-date" readonly>
  </div>
  <div class="form-group"  >
    <div class="icon-20 coin-icon icon-toggle" data-currency="coin" style="float:none;display: inline-block;"> </div>
    <div class="icon-20 Diamond-icon icon-toggle" data-currency="diamond" style="float:none;display: inline-block;"> </div>
  </div>
  <button class="btn btn-ok btn-inline ladda-button jsShow" data-style="zoom-in"><span class="ladda-label">نمایش</span></button>
</form>
<div class="finance-card">
  <div class="finance-header clearfix">
    <div class="number"><?php echo __("row"); ?></div>
    <div class="type"><?php echo __("type of payment"); ?></div>
    <div class="subject"><?php echo __("payment regard"); ?></div>
    <div class="detail"><?php echo __("payment description"); ?></div>
    <div class="price text-left"> <?php echo __("price"); ?></div>
    <div class="account text-left"><?php echo __("payment balance"); ?></div>
    <div class="time text-left"><?php echo __("date"); ?></div>
  </div>
  <div class="finance-list nano clearfix drop-light-shadow">
    <div class="nano-content" style="direction: ltr">
    </div>
  </div>
</div>
<div class="finance-card">
  <div class="plot-header">
    <?php echo __("finance chart"); ?>
  </div>
  <div class="plot-container">

  </div>
  <div class="plot-footer">
    <div class="legend-item">
      <div><?php echo __("coin charge"); ?></div>
      <div class="legend-logo finance-blue-dark"></div>
    </div>
    <div class="legend-item">
      <div><?php echo __("coin income"); ?></div>
      <div class="legend-logo finance-blue"></div>
    </div>
    <div class="legend-item">
      <div><?php echo __("diamond charge"); ?></div>
      <div class="legend-logo finance-green-dark"></div>
    </div>
    <div class="legend-item">
      <div><?php echo __("diamond income"); ?></div>
      <div class="legend-logo finance-green"></div>
    </div>
  </div>
</div>
