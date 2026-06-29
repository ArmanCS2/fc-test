<?php
//START_MINI
    $this->Html->script("jalali", array("inline"=>false));//will load the script bottom of the page
    $this->Html->script("../libs/jalalijscalendar/calendar", array("inline"=>false));//will load the script bottom of the page
    $this->Html->script("../libs/jalalijscalendar/calendar-setup", array("inline"=>false));//will load the script bottom of the page
    $this->Html->script("../libs/jalalijscalendar/lang/calendar-fa", array("inline"=>false));//will load the script bottom of the page
    $this->Html->script("admin/match-info", array("inline"=>false));


$this->Html->css("../libs/jalalijscalendar/skins/calendar-green", array("inline"=>false));
//END_MINI
?>
<div class="box-title">
    <p class=" label-title label-success">مشخصات بازی</p>
    <form class="form-horizontal" role="form">
        <div class="form-group">
            <label for="matchID" class="col-sm-2 control-label">Match ID</label>
            <div class="col-sm-10">
                <input class="form-control" id="matchID" placeholder="Match ID">
            </div>
        </div>
        <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
                <a href="#" id="get-match-data" class="btn btn-primary get-data btn-lg ladda-button" data-style="expand-left" data-size="l"><span class="ladda-label">گرفتن اطلاعات</span></a>
            </div>
        </div>
    </form>
    <form class="form-horizontal" role="form">
        <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
                <a href="#" id="run-match" class="btn btn-primary get-data btn-lg ladda-button" data-style="expand-left" data-size="l"><span class="ladda-label">اجرای مسابقه</span></a>
            </div>
        </div>
    </form>
    <hr/>

    <div id="matchinfodata" style="display: none">
        <div  class="row">
            <form class="form-horizontal" role="form">
                <div class="col-xs-12 col-md-6">
                    <div class="form-group">
                        <label class="control-label col-sm-4">ID :</label>
                        <div class="col-sm-8">
                            <label class="control-label" id="id" > </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4">Home Team ID :</label>
                        <div class="col-sm-8">
                            <input class="form-control" id="homeID" >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4">Away Team ID :</label>
                        <div class="col-sm-8">
                            <input  class="form-control" id="awayID" >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4">Match Time :</label>
                        <div class="col-sm-8">
                            <input  class="form-control" id="matchTime-datePicker" style="direction: ltr;">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-sm-4">League Id :</label>
                        <div class="col-sm-6">
                            <input  class="form-control" id="leagueId">
                        </div>
                        <div class="col-sm-2">
                            <a  id="current-league" class="btn btn-info btn-block " data-style="expand-left" data-size="l"><span class="ladda-label">Current</span></a>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4">Season :</label>
                        <div class="col-sm-6">
                            <input  class="form-control" id="season">
                        </div>
                        <div class="col-sm-2">
                        <a  id="current-season" class="btn btn-info btn-block " data-style="expand-left" data-size="l"><span class="ladda-label">Current</span></a>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4" >Match Type :</label>
                        <div class="col-sm-8">
                            <select id="matchtype" class="form-control">
                                <option value="friendly">friendly</option>
                                <option value="knockout">knockout</option>
                                <option value="league">league</option>
                                <option value="tutorial">tutorial</option>
                                <option value="subleague">subleague</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4" >State :</label>
                        <div class="col-sm-8">
                            <select id="state" class="form-control">
                                <option value="0">Not Started</option>
                                <option value="1">Started</option>
                                <option value="2">Finished</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-xs-12 col-m-12 form-group">
                   <button   id="edit-data" type="submit" class="col-sm-offset-2 btn btn-lg ladda-button btn-primary">ذخیره</button>
                </div>
            </form>
        </div>

    </div>
</div>