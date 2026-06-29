<?php
//START_MINI
$this->Html->script("jalali", array("inline"=>false));//will load the script bottom of the page
$this->Html->script("../libs/jalalijscalendar/calendar", array("inline"=>false));//will load the script bottom of the page
$this->Html->script("../libs/jalalijscalendar/calendar-setup", array("inline"=>false));//will load the script bottom of the page
$this->Html->script("../libs/jalalijscalendar/lang/calendar-fa", array("inline"=>false));//will load the script bottom of the page
$this->Html->script("admin/league-settings", array("inline"=>false));
//END_MINI

$this->Html->css("../libs/jalalijscalendar/skins/calendar-green", array("inline"=>false));
?>
<div class="box-title">
    <p class=" label-title label-success">Remove</p>
    <form class="form-horizontal" role="form">
        <div class="form-group">
            <label for="remove-season" class="col-sm-2 control-label">Remove League</label>
            <div class="col-sm-10">
                <input class="form-control" id="remove-season">
            </div>
        </div>
        <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
                <a href="#" id="remove-btn" class="btn btn-primary get-data btn-lg ladda-button" data-style="expand-left" data-size="l"><span class="ladda-label">Remove League</span></a>
            </div>
        </div>
    </form>
    <hr/>
    <p class=" label-title label-success">Create League</p>
    <form class="form-horizontal" role="form">
        <div class="form-group">
            <label class="control-label col-sm-4">Start Time :</label>
            <div class="col-sm-8">
                <input  class="form-control" id="create-datePicker" style="direction: ltr;">
            </div>
        </div>
        <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
                <a href="#" id="create-btn" class="btn btn-primary get-data btn-lg ladda-button" data-style="expand-left" data-size="l"><span class="ladda-label">Create League</span></a>
            </div>
        </div>
    </form>

</div>