
<div class="box-title col-xs-12 col-sm-12 col-md-12 col-lg-12">
    <label class="label-title col-xs-12 col-sm-12 col-md-12 col-lg-12"><?php echo __('User Information');?></label>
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

    <div  class="col-xs-12 col-sm-12 col-md-12 col-lg-12 userinfobox" >
        <form class="form-horizontal" role="form">
            <div class="col-xs-12 col-md-6 col-lg-6">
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
            <div class="col-xs-12 col-md-6 col-md-6 col-lg-6">

                <div class="form-group">
                    <label class="control-label col-sm-4"><?php echo __('Coin');?> :</label>
                    <div class="col-sm-2">
                        <label class="control-label" id="coin" ><span class="text"></span></label>
                    </div>
                    <div class="col-sm-1">
                        <label class="control-label"> + - </label>
                    </div>
                    <div class="col-sm-5">
                        <input class="form-control" id="penaltycoin" type="number" value="0">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-sm-4"><?php echo __('Diamond');?> :</label>
                    <div class="col-sm-2">
                        <label class="control-label" id="diamond" > <span class="text"></span> </label>
                    </div>
                    <div class="col-sm-1">
                        <label class="control-label">  + - </label>
                    </div>
                    <div class="col-sm-5">
                        <input class="form-control" id="penaltydiamond" type="number" value="0">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-sm-4"><?php echo __('Score');?> :</label>
                    <div class="col-sm-2">
                        <label class="control-label" id="score" > <span class="text"></span> </label>
                    </div>
                    <div class="col-sm-1">
                        <label class="control-label"> + - </label>
                    </div>
                    <div class="col-sm-5">
                        <input class="form-control" id="penaltyscore" type="number" value="0">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-sm-4"><?php echo __('Weeklyscore');?> :</label>
                    <div class="col-sm-2">
                        <label class="control-label" id="weeklyscore" > <span class="text"></span> </label>
                    </div>
                    <div class="col-sm-1">
                        <label class="control-label"> + - </label>
                    </div>
                    <div class="col-sm-5">
                        <input class="form-control" id="penaltyweeklyscore" type="number" value="0">
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-sm-4"><?php echo __('R&D');?> :</label>
                    <div class="col-sm-2">
                        <label class="control-label" id="randd" > <span class="text"></span> </label>
                    </div>
                    <div class="col-sm-1">
                        <label class="control-label"> + - </label>
                    </div>
                    <div class="col-sm-5">
                        <input class="form-control" id="penaltyrnd" type="number" value="0">
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div  class="row userinfobox" style="display: none">
                    <div class="form-group col-md-12">
                        <label class="control-label col-sm-2" id="explaination"><?php echo __('Explanation');?> :</label>
                        <textarea class="form-control  col-sm-10" id="penaltyexplanation"rows="3"></textarea>
                    </div>
                </div>

                <div  class="row userinfobox" style="display: none">
                    <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-10 col-xs-offset-1 col-xs-11">
                            <button id="edit-data" type="submit" class="btn btn-lg ladda-button btn-success"><?php echo __('Edit information');?></button>
                        </div>
                    </div>
                </div>
                <div  class="row userinfobox" style="display: none">
                    <div class="form-group">
                        <div class="col-sm-offset-2 col-sm-10 col-xs-offset-1 col-xs-11">
                            <button id="requset-to-superadmin" type="submit" class="btn btn-lg ladda-button btn-danger"><?php echo __('submit change request to superadmin');?></button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <hr/>

    <div  class="col-xs-12 col-sm-12 col-md-12 col-lg-12 userinfobox" style="display: none">
        <div id="user-player-info" class="col-md-12 column" >
            <label class="label-title" ><?php echo __('User Player Information');?></label>
            <div id="user-player-table"></div>
        </div>
    </div>
    <hr/>
    <div  class="col-xs-12 col-sm-12 col-md-12 col-lg-12 userinfobox" style="display: none">
        <div id="user-bank-info" class="col-md-12 column">
            <label class="label-title" ><?php echo __('User Payments');?>: </label>
            <div id="user-bank-table"></div>

            <hr/>
            <div  class="col-md-6 column">
                <p id="online-payment"> <?php echo __('Online payment'); ?> : <span class="text"></span> </p>
                <p id="cardtransfer-payment"><?php echo __('Card transfer payment'); ?> : <span class="text"></span></p>
            </div>
            <div class="col-md-6 column">
                <p id="bankfish-payment" ><?php echo __('Bank fish payment'); ?> : <span class="text"></span></p>
                <p id="in-payment" ><?php echo __('Tell IN payment'); ?> : <span class="text"></span> </p>
                <p id="total-payment" ><?php echo __('Total payment'); ?> : <span class="text"></span></p>
            </div>

        </div>

    </div>

</div>