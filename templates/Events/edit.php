<?php

//START_MINI
$this->Html->script("goblin/events", array("inline"=>false));
//END_MINI
//var_dump($this->request->data);
?>
<div class="row">
<div class="col-md-12 box-title">
    <p class=" label-title label-success">ویرایش ایونت</p>

    <div style="margin-bottom: 16px;">
        <?php echo $this->Html->link('بازگشت به لیست', array('action' => 'index'), array('class' => 'btn btn-default btn-sm')); ?>
        <?php echo $this->Form->postLink('حذف', array('action' => 'delete', $this->Form->value('Event.id')), array('class' => 'btn btn-danger btn-sm', 'confirm' => 'Are you sure you want to delete # %s?', $this->Form->value('Event.id'))); ?>
    </div>
    <div class="admin-quick-links" style="margin-bottom: 16px;">
        <?php echo $this->Html->link('لیست Eventplayers', array('controller' => 'eventplayers', 'action' => 'index'), array('class' => 'btn btn-default btn-sm')); ?>
        <?php echo $this->Html->link('Eventplayer جدید', array('controller' => 'eventplayers', 'action' => 'add'), array('class' => 'btn btn-default btn-sm')); ?>
    </div>

    <div id="userinfoboxtest" >
        <div  class="row">
            <form class="form-horizontal" role="form">
                <div class="col-xs-12 col-md-6">
                    <div class="form-group">
                        <label class="control-label col-sm-4">ID :</label>
                        <div class="col-sm-8">
                            <label class="control-label" id="id" ><?php echo $this->request->data['Event']['id']; ?></label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4">Event Name :</label>
                        <div class="col-sm-8">
                            <input class="form-control" id="eventname" value="<?php echo $this->request->data['Event']['name']; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4">Duration :</label>
                        <div class="col-sm-8">
                            <input  class="form-control" id="duration" value="<?php echo $this->request->data['Event']['duration'];?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4" >Avrage stats :</label>
                        <div class="col-sm-8">
                            <input  class="form-control" id="avragestat" value="<?php echo $this->request->data['Event']['avgstat']; ?>" disabled>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4" >Vertiacal position :</label>
                        <div class="col-sm-8">
                            <select id="verticalpos" class="form-control">
                                <?php $vertical_pos_selected = $this->request->data['Event']['verticalpos']; ?>
                                <option value="up" <?php if($vertical_pos_selected == 'up') echo 'selected'; ?>>Up</option>
                                <option value="down" <?php if($vertical_pos_selected == 'down') echo 'selected'; ?>>Down</option>
                                <option value="middle" <?php if($vertical_pos_selected == 'middle') echo 'selected'; ?>>Middle</option>
                            </select>
                        </div>
                    </div>


                    <div class="form-group">
                        <label class="control-label col-sm-4">Start Actor side :</label>
                        <div class="col-sm-8">
                            <select id="startactorside" class="form-control">
                                <?php $actorside_selected = $this->request->data['Event']['startactorside'];?>
                                <option value="NULL"  <?php if ($actorside_selected === 'NULL' ) echo 'selected';?>>NULL</option>
                                <option value="home"  <?php if ($actorside_selected === 'home' ) echo 'selected';?>>Home</option>
                                <option value="away" <?php if ($actorside_selected === 'away') echo 'selected';?>>Away</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-sm-4">Start Subject :</label>
                        <div class="col-sm-8">
                            <input class="form-control" id="startsubject" value="<?php echo $this->request->data['Event']['startsubject']; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4">Start Object :</label>
                        <div class="col-sm-8">
                            <input class="form-control" id="startobject" value="<?php echo $this->request->data['Event']['startobject']; ?>">
                        </div>
                    </div>


                    <div class="form-group">
                        <label class="control-label col-sm-4">Verify :</label>
                        <div class="col-sm-8">
                            <select id="startactorside" class="form-control">
                                <?php $verify = $this->request->data['Event']['verify'];?>
                                <option value="NULL"  <?php if ($verify === '1' ) echo 'selected';?>>Verified</option>
                                <option value="home"  <?php if ($verify === '0' ) echo 'selected';?>>Not Verified</option>
                            </select>
                        </div>
                    </div>

                </div>


                <div class="col-xs-12 col-md-6">

                    <div class="form-group">
                        <div class="form-group">
                            <label class="control-label col-sm-4 col-xs-3" >Horizontal position :</label>
                            <div class="col-sm-8">
                                <select id="horizontalpos" class="form-control">
                                    <?php $horizontal_pos_selected = $this->request->data['Event']['horizontalpos']; ?>
                                    <option value="left" <?php if($horizontal_pos_selected == 'left') echo 'selected'; ?>>Left</option>
                                    <option value="right" <?php if($horizontal_pos_selected == 'right') echo 'selected'; ?>>Right</option>
                                    <option value="middle" <?php if($horizontal_pos_selected == 'middle') echo 'selected'; ?>>Middle</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="form-group">
                            <label class="control-label col-sm-4 col-xs-3" >Start Event :</label>
                            <div class="col-sm-8">
                                <select id="startevent" class="form-control">
                                    <?php $start_event_selected = $this->request->data['Event']['startevent']; ?>
                                    <option value="foul" <?php if($start_event_selected == 'foul') echo 'selected'; ?>>foul</option>
                                    <option value="goal" <?php if($start_event_selected == 'goal') echo 'selected'; ?>>goal</option>
                                    <option value="out" <?php if($start_event_selected == 'out') echo 'selected'; ?>>out</option>
                                    <option value="gkout" <?php if($start_event_selected == 'gkout') echo 'selected'; ?>>gkout</option>
                                    <option value="corner" <?php if($start_event_selected == 'corner') echo 'selected'; ?>>corner</option>
                                    <option value="gktake" <?php if($start_event_selected == 'gktake') echo 'selected'; ?>>GoalKeeper Take</option>
                                    <option value="offside" <?php if($start_event_selected == 'offside') echo 'selected'; ?>>offside</option>
                                    <option value="none" <?php if($start_event_selected == 'none') echo 'selected'; ?>>none</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="form-group">
                            <label class="control-label col-sm-4 col-xs-3" >Start Foul :</label>
                            <div class="col-sm-8">
                                <select id="startfoul" class="form-control">
                                    <?php $start_foul_selected = $this->request->data['Event']['startfoul']; ?>
                                    <option value="NULL"  <?php if ($start_foul_selected == 'NULL' ) echo 'selected';?>>NULL</option>
                                    <option value="shortfreekick" <?php if($start_foul_selected == 'shortfreekick') echo 'selected'; ?>>short freekick</option>
                                    <option value="longfreekick" <?php if($start_foul_selected == 'longfreekick') echo 'selected'; ?>>long freekick</option>
                                    <option value="penalty" <?php if($start_foul_selected == 'penalty') echo 'selected'; ?>>penalty</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-sm-4">Foul Kicker :</label>
                        <div class="col-sm-8">
                            <input class="form-control" id="foulkicker" value="<?php echo $this->request->data['Event']['foulkicker']; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="form-group">
                            <label class="control-label col-sm-4 col-xs-3" >End Event :</label>
                            <div class="col-sm-8">
                                <select id="endevent" class="form-control">
                                    <?php $end_event_selected = $this->request->data['Event']['endevent']; ?>
                                    <option value="foul" <?php if($end_event_selected == 'foul') echo 'selected'; ?>>foul</option>
                                    <option value="goal" <?php if($end_event_selected == 'goal') echo 'selected'; ?>>goal</option>
                                    <option value="out" <?php if($end_event_selected == 'out') echo 'selected'; ?>>out</option>
                                    <option value="gkout" <?php if($end_event_selected == 'gkout') echo 'selected'; ?>>gkout</option>
                                    <option value="corner" <?php if($end_event_selected == 'corner') echo 'selected'; ?>>corner</option>
                                    <option value="gktake" <?php if($end_event_selected == 'gktake') echo 'selected'; ?>>GoalKeeper Take</option>
                                    <option value="offside" <?php if($end_event_selected == 'offside') echo 'selected'; ?>>offside</option>
                                    <option value="none" <?php if($end_event_selected == 'none') echo 'selected'; ?>>none</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="form-group">
                            <label class="control-label col-sm-4 col-xs-3" >Strategy :</label>
                            <div class="col-sm-8">
                                <select id="strategy" class="form-control">
                                    <?php $strategy_selected = $this->request->data['Event']['strategy']; ?>
                                    <option value="default" <?php if($strategy_selected == 'default') echo 'selected'; ?>>Default</option>
                                    <option value="corner" <?php if($strategy_selected == 'corner') echo 'selected'; ?>>Corner</option>
                                    <option value="inside" <?php if($strategy_selected == 'inside') echo 'selected'; ?>>Inside</option>
                                    <option value="counter" <?php if($strategy_selected == 'counter') echo 'selected'; ?>>Counter</option>
                                    <option value="longball" <?php if($strategy_selected == 'longball') echo 'selected'; ?>>Long Ball</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3">End Actor side :</label>
                        <div class="col-sm-8">
                            <select id="endactorside" class="form-control">
                                <?php $actorside_selected = $this->request->data['Event']['endactorside'];?>
                                <option value="NULL"  <?php if ($actorside_selected === 'NULL' ) echo 'selected';?>>NULL</option>
                                <option value="home"  <?php if ($actorside_selected === 'home' ) echo 'selected';?>>Home</option>
                                <option value="away" <?php if ($actorside_selected === 'away') echo 'selected';?>>Away</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-sm-4">End Subject :</label>
                        <div class="col-sm-8">
                            <input class="form-control" id="endsubject" value="<?php echo $this->request->data['Event']['endsubject']; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-sm-4">End Object :</label>
                        <div class="col-sm-8">
                            <input class="form-control" id="endobject" value="<?php echo $this->request->data['Event']['endobject']; ?>">
                        </div>
                    </div>

                </div>
                <div  class="row ">
                    <div id="user-player-info" class="col-md-12 column" >
                        <p class=" label-title label-success">Event Players</p>
                        <div id="event-players-table"></div>
                    </div>
                </div>
                <div class="col-sm-12 col-xs-12 col-m-12 form-group" style="float: right;">
                    <hr>
                        <button   id="save-data" type="submit" class="col-sm-offset-0 btn btn-lg ladda-button btn-primary">Save</button>
                </div>
            </form>
        </div>

</div>
</div>
</div>
