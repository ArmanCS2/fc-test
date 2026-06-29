<?php
    $this->Html->script("admin/support", array("inline"=>false));
?>

<div  class="row ">
    <div id="issues" class="col-md-12 column" >
        <p class=" label-title label-success"><?php echo __('Tickets');?></p>
        <div id="issue-table"></div>
    </div>
</div>


<div id="ticketinfobox" style="display: none;">
    <div  class="row">
            <p class="label-title label-success" style="margin-top:10px;"><?php echo __('Ticket info changer');?></p>
            <form role="form">
                <div class="form-group">
                    <label class="control-label col-sm-2" ><?php echo __('state');?> :</label>
                    <div class="col-sm-2">
                        <select id="ticket-state" class="form-control">
                            <option value="-"><?php echo __('-');?></option>
                            <option value="3"><?php echo __('Solve');?></option>
                            <option value="4"><?php echo __('Close');?></option>
                            <option value="5"><?php echo __('Delete');?></option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-sm-2" ><?php echo __('Pass this ticket to');?> :</label>
                    <div class="col-sm-2">
                        <select id="priority" class="form-control">
                            <option value="-"><?php echo __('-');?></option>
                            <option value="3"><?php echo __('Admin');?></option>
                            <option value="4"><?php echo __('Superadmin');?></option>
                        </select>
                    </div>
                </div>
                    <button id="change-ticket-status" type="submit" class="col-sm-offset-2 col-sm-2 btn btn-default ladda-button btn-primary"><?php echo __('change');?></button>
            </form>
        </div>

        <div  class="row">
        <p class="label-title label-success" style="margin-top:10px;"><?php echo __('Replies');?></p>
            <div class="form-group">
                <label class="control-label col-sm-2" "><?php echo __('Ticket content');?> :</label>
                <div class="col-sm-10" id="ticketcontent">
                    <label class="control-label" id="content" > <span class="text"></span> </label>
                </div>
            </div>
            <hr/>
            <div id="replies"> <!--this div will fill by js -->

            </div>
            <form class="form-horizontal" role="form">
                <div class="col-sm-12 col-xs-12 col-m-12 form-group">
                    <div id="adminreply">
                        <div class="form-group">
                            <label class="control-label col-sm-1" "><?php echo __('Reply');?> :</label>
                            <textarea class="form-control  col-sm-11" id="replycontent"rows="3"></textarea>
                        </div>

                        <button id="reply-btn" type="submit" class="col-sm-2 btn btn-lg ladda-button btn-primary"><?php echo __('Reply');?></button>

                    </div>
                </div>
            </form>


    </div>

    <div  class="row" id="assetchange">
        <p class="label-title label-success" style="margin-top:10px;"><?php echo __('Change User Info');?></p>
        <div id="changeUserInfo">
            <form class="form-horizontal" role="form">
                <div class="col-xs-12 col-md-6">
                    <div class="form-group">
                        <label class="control-label col-sm-4"><?php echo __('Team name');?> :</label>
                        <div class="col-sm-8">
                            <input class="form-control" id="teamname" >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4" ><?php echo __('Status');?> :</label>
                        <div class="col-sm-8">
                            <select id="user-state" class="form-control">
                                <option value="1"><?php echo __('Enable');?></option>
                                <option value="2"><?php echo __('Mute');?></option>
                                <option value="0"><?php echo __('Disable');?></option>
                                <option value="4"><?php echo __('Kick');?></option>
                            </select>
                        </div>
                    </div>
                    <button id="submitchange" type="submit" class="col-sm-4 btn btn-lg ladda-button btn-primary"><?php echo __('go to change page');?></button>
                </div>
                <div class="col-xs-12 col-md-6">
                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3" "><?php echo __('Coin');?> :</label>
                        <div class="col-sm-1 col-xs-1">
                            <label class="control-label">+ -</label>
                        </div>
                        <div class="col-sm-5 col-xs-5">
                            <input class="form-control" id="penaltycoin" type="number" value="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3" "><?php echo __('Diamond');?> :</label>
                        <div class="col-sm-1 col-xs-1">
                            <label class="control-label">+ -</label>
                        </div>
                        <div class="col-sm-5 col-xs-5">
                            <input class="form-control" id="penaltydiamond" type="number" value="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3" "><?php echo __('Score');?> :</label>
                        <div class="col-sm-1  col-xs-1">
                            <label class="control-label">+ -</label>
                        </div>
                        <div class="col-sm-5 col-xs-5">
                            <input class="form-control" id="penaltyscore" type="number" value="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3"><?php echo __('Weeklyscore');?> :</label>
                        <div class="col-sm-1 col-xs-1">
                            <label class="control-label">+ -</label>
                        </div>
                        <div class="col-sm-5 col-xs-5">
                            <input class="form-control" id="penaltyweeklyscore" type="number" value="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3"><?php echo __('R&D');?> :</label>
                        <div class="col-sm-1 col-xs-1">
                            <label class="control-label">+ -</label>
                        </div>
                        <div class="col-sm-5 col-xs-5">
                            <input class="form-control" id="penaltyrnd" type="number" value="0">
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>


</div>