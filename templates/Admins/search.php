<?php


$this->Html->script("goblin/search", array("inline"=>false));

?>
<div class="box-title">
    <p class=" label-title label-success">Search Event</p>

    <div id="userinfoboxtest" >
        <div  class="row">

            <div class="col-xs-12 col-md-6">

                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3">Start Actor side :</label>
                        <div class="col-sm-8">
                            <select id="startactorside" class="form-control">

                                <option value="NULL" selected>NULL</option>
                                <option value="home" >Home</option>
                                <option value="away" >Away</option>
                            </select>
                        </div>
                    </div>


                <div class="form-group">
                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3" >Start Event :</label>
                        <div class="col-sm-8">
                            <select id="startevent" class="form-control">

                                <option value="foul">foul</option>
                                <option value="goal">goal</option>
                                <option value="out">out</option>
                                <option value="gkout">gkout</option>
                                <option value="corner">corner</option>
                                <option value="gktake">GoalKeeper Take</option>
                                <option value="offside" >offside</option>
                                <option value="none" selected >none</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3" >Start Foul :</label>
                        <div class="col-sm-8">
                            <select id="startfoul" class="form-control">

                                <option value="NULL" selected>NULL</option>
                                <option value="shortfreekick" >short freekick</option>
                                <option value="longfreekick">long freekick</option>
                                <option value="penalty">penalty</option>
                            </select>
                        </div>
                    </div>
                </div>




                </div>


                <div class="col-xs-12 col-md-6">


                    <div class="form-group">
                        <div class="form-group">
                            <label class="control-label col-sm-4 col-xs-3" >End Event :</label>
                            <div class="col-sm-8">
                                <select id="endevent" class="form-control">

                                    <option value="foul" >foul</option>
                                    <option value="goal" selected>goal</option>
                                    <option value="out" >out</option>
                                    <option value="gkout" >gkout</option>
                                    <option value="corner" >corner</option>
                                    <option value="gktake" >GoalKeeper Take</option>
                                    <option value="offside" >offside</option>
                                    <option value="none" >none</option>
                                </select>
                            </div>
                        </div>
                    </div>


                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3">End Actor side :</label>
                        <div class="col-sm-8">
                            <select id="endactorside" class="form-control">

                                <option value="NULL"  >NULL</option>
                                <option value="home" selected>Home</option>
                                <option value="away">Away</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-sm-4 col-xs-3">Verify :</label>
                        <div class="col-sm-8">
                            <select id="startactorside" class="form-control">
                                <option value="1"  selected>Verified</option>
                                <option value="0" >Not Verified</option>
                            </select>
                        </div>
                    </div>


                </div>


        <div class="col-sm-12 col-xs-12 col-m-12 form-group">
            <button id="search" class="btn btn-primary btn-lg ladda-button" data-style="expand-left" data-size="l"><span class="ladda-label">Search</span></button>
        </div>
        </form>

            <div  class="row ">
                <div id="events-info" class="col-md-12 column" >
                    <p class=" label-title label-success">Events</p>
                    <div id="events-table">

                    </div>

                </div>
            </div>

        </div>

</div>


