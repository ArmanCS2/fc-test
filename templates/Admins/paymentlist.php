<?php
//$this->set('title_for_layout', 'SpeedUP User');
    $this->Html->script("admin/payment-list", array("inline"=>false));
?>


<div class="box-title">
    <label class="label-title"><?php echo __('Payment List');?></label>

    <div class="row">
        <div class="col-md-12">
            <label class="mediumb"><?php echo __('Start Date'); ?> :</label>
            <hr/>
        </div>
    </div>

    <div class="row">
        <div class="col-md-1 col-sm-12">
            <label><?php echo __('Hours'); ?> :</label>
        </div>
        <div class="col-md-11 col-sm-12">
            <form class="form-inline">
                <div class="form-group">
                    <input type="text" class="form-control" maxlength="2" id="startmin" value="0"/>
                    <span >&nbsp;&nbsp;:&nbsp;&nbsp;</span>
                    <input type="text" class="form-control" maxlength="2" id="starthour" value="0"/>
                </div>
            </form>
        </div>
    </div>

    <br/>

    <div class="row">
        <div class="col-md-1 col-sm-12">
            <label><?php echo __('Days'); ?> :</label>
        </div>
        <div class="col-md-11 col-sm-12">
            <form class="form-inline">
                <div class="form-group">
                    <input type="text" class="form-control" maxlength="2" id="startday"/>
                    <span >&nbsp;&nbsp;/&nbsp;&nbsp;</span>
                    <input type="text" class="form-control" maxlength="2" id="startmonth"  />
                    <span >&nbsp;&nbsp;/&nbsp;&nbsp;</span>
                    <input type="text" class="form-control" maxlength="4" id="startyear"/>
                </div>
            </form>
        </div>
    </div>

    <br/><br/>

    <div class="row">
        <div class="col-md-12">
            <label><?php echo __('End Date'); ?> :</label>
            <hr/>
        </div>
    </div>

    <div class="row">
        <div class="col-md-1 col-sm-12">
            <label><?php echo __('Hours'); ?> :</label>
        </div>
        <div class="col-md-11 col-sm-12">
            <form class="form-inline">
                <div class="form-group">
                    <input type="text" class="form-control" maxlength="2" id="endmin" value="59"/>
                    <span >&nbsp;&nbsp;:&nbsp;&nbsp;</span>
                    <input type="text" class="form-control" maxlength="2" id="endhour" value="23"/>
                </div>
            </form>
        </div>
    </div>

    <br/>

    <div class="row">
        <div class="col-md-1 col-sm-12">
            <label><?php echo __('Days'); ?> :</label>
        </div>
        <div class="col-md-11 col-sm-12">
            <form class="form-inline">
                <div class="form-group">
                    <input type="text" class="form-control" maxlength="2" id="endday" />
                    <span >&nbsp;&nbsp;/&nbsp;&nbsp;</span>
                    <input type="text" class="form-control" maxlength="2" id="endmonth" />
                    <span >&nbsp;&nbsp;/&nbsp;&nbsp;</span>
                    <input type="text" class="form-control" maxlength="4" id="endyear" />
                </div>
            </form>
        </div>
    </div>

    <br/><br/>

    <div class="row">
        <div class="col-md-12">
            <a href="#" id="get-data" class="btn btn-primary get-data btn-lg ladda-button" data-style="expand-left" data-size="l"><span class="ladda-label"><?php echo __('Payment list');?></span></a>
        </div>
    </div>
</div>


<div  class="row infobox" style="display: none">
    <div id="user-payment-info" class="col-md-12 column">
        <label class="label-title" ><?php echo __('User Payment list');?></label>
        <div id="user-payment-table"></div>


        <hr/>
        <div  class="col-md-6 column">
            <p id="online-payment"> <?php echo __('Online payment'); ?> : <span class="text"></span></p>
            <p id="cardtransfer-payment"><?php echo __('Card transfer payment'); ?> : <span class="text"></span></p>
        </div>
        <div class="col-md-6 column">
            <p id="bankfish-payment" ><?php echo __('Bank fish payment'); ?> : <span class="text"></span></p>
            <p id="in-payment" ><?php echo __('Tell IN payment'); ?> : <span class="text"></span></p>
            <p id="total-payment" ><?php echo __('Total payment'); ?> : <span class="text"></span></p>
        </div>

    </div>

</div>