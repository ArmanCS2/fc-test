<?php
//START_MINI
    $this->Html->script("admin/user-info", array("inline"=>false));
//END_MINI
?>
<div class="box-title">
    <p class=" label-title label-success"><?php echo __('User Information');?></p>
    <form class="form-horizontal" role="form">
        <div class="form-group">
            <label for="inputEmailorID" class="col-sm-2 control-label">Email or User ID</label>
            <div class="col-sm-10">
                <input class="form-control" id="inputEmailorID" placeholder="Email or User ID">
            </div>
        </div>
        <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
                <a href="#" id="form-submit" class="btn btn-primary get-data btn-lg ladda-button" data-style="expand-left" data-size="l"><span class="ladda-label"><?php echo __('Get user data');?></span></a>
            </div>
        </div>
    </form>
    <hr/>

    <div id="userinfoboxtest" style="display: none">
        <div  class="row">
            <form class="form-horizontal" role="form">
                <div class="col-xs-12 col-md-6">
                    <div class="form-group">
                        <label class="control-label col-sm-4"><?php echo __('ID');?> :</label>
                        <div class="col-sm-8">
                            <label class="control-label" id="id" > </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4"><?php echo __('Team name');?> :</label>
                        <div class="col-sm-8">
                            <input class="form-control" id="teamname" >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4"><?php echo __('Email');?> :</label>
                        <div class="col-sm-8">
                            <input  class="form-control" id="email" >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4" ><?php echo __('Password');?> :</label>
                        <div class="col-sm-8">
                            <input class="form-control" id="pwd" placeholder="To change user password write a new password" >
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4" ><?php echo __('Status');?> :</label>
                        <div class="col-sm-8">
                            <select id="state" class="form-control">
                                <option value="1"><?php echo __('Enable');?></option>
                                <option value="2"><?php echo __('Mute');?></option>
                                <option value="0"><?php echo __('Disable');?></option>
                                <option value="4"><?php echo __('Kick');?></option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-md-6">

                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3"><?php echo __('Coin');?> :</label>
                        <div class="col-sm-2 col-xs-3">
                            <label class="control-label" id="coin" ><span class="text"></span></label>
                        </div>
                        <div class="col-sm-1 col-xs-1">
                            <label class="control-label">+ -</label>
                        </div>
                        <div class="col-sm-5 col-xs-5">
                            <input class="form-control" id="penaltycoin" type="number" value="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3"><?php echo __('Diamond');?> :</label>
                        <div class="col-sm-2 col-xs-3">
                            <label class="control-label" id="diamond" > <span class="text"></span> </label>
                        </div>
                        <div class="col-sm-1 col-xs-1">
                            <label class="control-label">+ -</label>
                        </div>
                        <div class="col-sm-5 col-xs-5">
                            <input class="form-control" id="penaltydiamond" type="number" value="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3"><?php echo __('Score');?> :</label>
                        <div class="col-sm-2  col-xs-3">
                            <label class="control-label" id="score" > <span class="text"></span> </label>
                        </div>
                        <div class="col-sm-1  col-xs-1">
                            <label class="control-label">+ -</label>
                        </div>
                        <div class="col-sm-5 col-xs-5">
                            <input class="form-control" id="penaltyscore" type="number" value="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3"><?php echo __('Weeklyscore');?> :</label>
                        <div class="col-sm-2 col-xs-3">
                            <label class="control-label" id="weeklyscore" > <span class="text"></span> </label>
                        </div>
                        <div class="col-sm-1 col-xs-1">
                            <label class="control-label">+ -</label>
                        </div>
                        <div class="col-sm-5 col-xs-5">
                            <input class="form-control" id="penaltyweeklyscore" type="number" value="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3"><?php echo __('R&D');?> :</label>
                        <div class="col-sm-2 col-xs-3">
                            <label class="control-label" id="randd" > <span class="text"></span> </label>
                        </div>
                        <div class="col-sm-1 col-xs-1">
                            <label class="control-label">+ -</label>
                        </div>
                        <div class="col-sm-5 col-xs-5">
                            <input class="form-control" id="penaltyrnd" type="number" value="0">
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-xs-12 col-m-12 form-group">
                    <label class="control-label col-sm-2" id="explaination"><?php echo __('Explanation'); ?> :</label>
                    <textarea class="form-control  col-sm-10" id="penaltyexplanation"rows="3"></textarea>
                </div>
                <div class="col-sm-12 col-xs-12 col-m-12 form-group">
                   <button   id="edit-data" type="submit" class="col-sm-offset-2 btn btn-lg ladda-button btn-primary"><?php echo __('Edit information');?></button>
                   <button   id="requset-to-superadmin"  type="submit" class="col-sm-offset-2 col-sm-offset-2 btn btn-lg ladda-button btn-primary"><?php echo __('submit change request to superadmin');?></button>
                </div>
            </form>
        </div>

        <div  class="row ">
            <div id="user-player-info" class="col-md-12 column" >
                <p class=" label-title label-success"><?php echo __('User Player Information');?></p>
                <div id="user-player-table"></div>
            </div>
        </div>

        <div  class="row">
            <div id="user-bank-info" class="col-md-12 column">
                <p class=" label-title label-success" style="margin-top:20px;"><?php echo __('User Payments');?></p>
                <div id="user-bank-table"></div>

                <hr/>
                <div  class="col-md-6 column">
                    <p id="online-payment" class=""> <?php echo __('Online payment'); ?> : <span  class="text "></span>
                    <p id="cardtransfer-payment" class=""><?php echo __('Card transfer payment'); ?> : <span class="text"></span></p>
                </div>
                <div class="col-md-6 column">
                    <p id="bankfish-payment" ><?php echo __('Bank fish payment'); ?> : <span class="text"></span></p>
                    <p id="in-payment" ><?php echo __('Tell IN payment'); ?> : <span class="text"></span> </p>
                    <p id="total-payment" ><?php echo __('Total payment'); ?> : <span class="text"></span></p>
                </div>
            </div>
        </div>
    </div>
</div>