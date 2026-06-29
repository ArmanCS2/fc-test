<?php
//START_MINI
$this->Html->script("admin/match-settings", array("inline"=>false));
//END_MINI
?>
<div class="box-title">
    <p class=" label-title label-success">Match</p>
    <form class="form-horizontal" role="form">
        <div class="form-group">
            <label for="match-season" class="col-sm-2 control-label">Season</label>
            <div class="col-sm-10">
                <input class="form-control" id="match-season">
            </div>
        </div>
        <div class="form-group">
            <label for="match-hour" class="col-sm-2 control-label">Hour</label>
            <div class="col-sm-1">

                <a href="#" id="match-inc" class="btn btn-info btn-block" data-style="expand-left" data-size="l"><span class="ladda-label">+</span></a>
            </div>

            <div class="col-sm-8">
                <input class="form-control" id="match-hour" value="0">
            </div>
            <div class="col-sm-1">

                <a href="#" id="match-dec" class="btn btn-info btn-block " data-style="expand-left" data-size="l"><span class="ladda-label">-</span></a>
            </div>

        </div>
        <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
                <a href="#" id="match-btn" class="btn btn-primary get-data btn-lg ladda-button" data-style="expand-left" data-size="l"><span class="ladda-label">Set Match Time</span></a>
            </div>
        </div>
    </form>
    <hr/>

</div>