<?php
  $this->Html->script("../libs/jquery-ui/jquery-ui.min.js", array("inline"=>false));
  $this->Html->script("admin/balance", array("inline"=>false));

  $this->Html->css("../libs/jquery-ui/themes/smoothness/jquery-ui", array("inline"=>false));
?>
<script>
  var fc=fc||{};
  fc.response  = <?php echo(json_encode($response)); ?>;
  console.log(fc.response);
</script>

<style>
  .col-table{
    line-height: 30px;
    text-align: center;
  }
  .col-header{
    background-color: green;
    line-height: 40px;
    color: #fff;
  }
</style>
<div class="row" style="margin-bottom: 40px">
  <div class="col-xs-3">
    <?php echo __("how many spectators are in stadium"); //چقدر پر میشه ورزشگاه ?>
  </div>
  <div class="col-xs-3">
  <input type="text" id="howFull">
  </div>
  <div class="col-xs-3">
    <?php echo __("diamond sponsor"); //الماس اسپانسر?>
  </div>
  <div class="col-xs-3">
    <input type="text" id="sponserAmount" value="1">
  </div>
</div>
<div class="building-container">
  <div class="row">
    <div class="col-xs-3 col-table col-header">
      <?php echo __("buildings"); //ساختمان ها?>
    </div>
    <div class="col-xs-1 col-table col-header">
      <?php echo __("level");// سطح?>
    </div>
    <div class="col-xs-2 col-table col-header">
      <?php echo __("maintenance fee");//  هزینه نگهداری?>
    </div>
    <div class="col-xs-2 col-table col-header">
      <?php echo __("income");//درآمد  ?>
    </div>
    <div class="col-xs-2 col-table col-header">
      <?php echo __("round daily");//چرخه (روز)  ?>
    </div>
  </div>
</div>
<br>
<div id="result-1" class="row" style="border-top: 2px solid black;">
  <div class="col-xs-3 col-table">
  </div>
  <div class="col-xs-1 col-table">
  </div>
  <div class="col-xs-2 col-table  maintain">
  </div>
  <div class="col-xs-2 col-table income">

  </div>
  <div class="col-xs-2 col-table">
  </div>
</div>
<br>
<div class="staff-container">
  <div class="row">
    <div class="col-xs-3 col-table col-header">
     کارمند
    </div>
    <div class="col-xs-1 col-table col-header">
      سطح
    </div>
    <div class="col-xs-2 col-table col-header">
      حقوق
    </div>
    <div class="col-xs-2 col-table col-header">
      -
    </div>
    <div class="col-xs-2 col-table col-header">
        چرخه (روز)
    </div>
  </div>
</div>
<br>
<div id="result-2" class="row" style="border-top: 2px solid black;">
  <div class="col-xs-3 col-table">
  </div>
  <div class="col-xs-1 col-table">
  </div>
  <div class="col-xs-2 col-table  maintain">
  </div>
  <div class="col-xs-2 col-table income">

  </div>
  <div class="col-xs-2 col-table">
  </div>
</div>
<br>
<div class="player-container">
  <div class="row">
    <div class="col-xs-3 col-table col-header">
      بازی کنان
    </div>
    <div class="col-xs-1 col-table col-header">
<button class="btn btn-primary btn-sm" onclick="fc.addPlayer()">اضافه</button>
    </div>
    <div class="col-xs-2 col-table col-header">
      حقوق
    </div>
    <div class="col-xs-2 col-table col-header">
      -
    </div>
    <div class="col-xs-2 col-table col-header">
        چرخه (روز)
    </div>
  </div>
</div>
<br>
<div id="result-3" class="row" style="border-top: 2px solid black;">
  <div class="col-xs-3 col-table">
  </div>
  <div class="col-xs-1 col-table">
  </div>
  <div class="col-xs-2 col-table maintain">
  </div>
  <div class="col-xs-2 col-table income">
  </div>
  <div class="col-xs-2 col-table">
  </div>
</div>
<br>
<div class="game-info" style="position: fixed; top: 100px; left: 20px; width: 400px;  border: 1px solid black;padding: 20px;background-color: #fff">

  <div class="row">
    <div class="col-xs-3 col-table col-header">
      time
    </div>
    <div class="col-xs-3 col-table col-header">
      سکه
    </div>
    <div class="col-xs-3 col-table col-header">
      الماس
    </div>
    <div class="col-xs-3 col-table col-header">
      r&d
    </div>
    <div class="row">
      <div class="col-xs-3 col-table" id="time">
        0
      </div>
      <div class="col-xs-3 col-table" >
        <input type="text" id="coin" style="width: 100%;direction: ltr">
      </div>
      <div class="col-xs-3 col-table">
        <input type="text" id="diamond" style="width: 100%;direction: ltr">
      </div>
      <div class="col-xs-3 col-table">
        <input type="text" id="rd" style="width: 100%;direction: ltr">
      </div>
    </div>
  </div>

    <div class="col-xs-12">
        <div class="slider" style="direction: ltr;margin-top: 30px;">
            <button class="btn btn-primary" id="nextDay">برو روز بعد</button>
        </div>
    </div>
</div>