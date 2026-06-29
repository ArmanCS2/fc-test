<?php
$inputOpts = array('class' => 'form-control', 'div' => 'form-group');
?>

<div class="row">
    <div class="col-md-12 box-title">
        <p class="label-title label-success">ویرایش بازیکن انیمیشن</p>

        <div class="eventanimplayers form">
        <?php echo $this->Form->create('Eventanimplayer', array('class' => 'form-horizontal')); ?>
            <fieldset>
            <div class="row">
                <div class="col-md-6">
                    <?php
                    echo $this->Form->input('id', $inputOpts);
                    echo $this->Form->input('position', $inputOpts);
                    echo $this->Form->input('foot', $inputOpts);
                    echo $this->Form->input('pspeed', $inputOpts);
                    echo $this->Form->input('pacc', $inputOpts);
                    echo $this->Form->input('speed', $inputOpts);
                    echo $this->Form->input('power', $inputOpts);
                    echo $this->Form->input('accuracy', $inputOpts);
                    echo $this->Form->input('dexterity', $inputOpts);
                    echo $this->Form->input('placekick', $inputOpts);
                    ?>
                </div>
                <div class="col-md-6">
                    <?php
                    echo $this->Form->input('tackling', $inputOpts);
                    echo $this->Form->input('curve', $inputOpts);
                    echo $this->Form->input('balance', $inputOpts);
                    echo $this->Form->input('amenity', $inputOpts);
                    echo $this->Form->input('control', $inputOpts);
                    echo $this->Form->input('marking', $inputOpts);
                    echo $this->Form->input('playmaking', $inputOpts);
                    echo $this->Form->input('teamwork', $inputOpts);
                    echo $this->Form->input('stamina', $inputOpts);
                    echo $this->Form->input('confidence', $inputOpts);
                    ?>
                </div>
                <div class="col-md-6">
                    <?php
                    echo $this->Form->input('wfaccuracy', $inputOpts);
                    echo $this->Form->input('wfusage', $inputOpts);
                    echo $this->Form->input('talent', $inputOpts);
                    echo $this->Form->input('form', $inputOpts);
                    echo $this->Form->input('cond', $inputOpts);
                    echo $this->Form->input('iscaptain', $inputOpts);
                    ?>
                </div>
            </div>
            </fieldset>
            <div class="form-group">
                <?php echo $this->Form->submit('ذخیره', array('class' => 'btn btn-primary btn-lg')); ?>
                <?php echo $this->Html->link('بازگشت به لیست', array('action' => 'index'), array('class' => 'btn btn-default btn-lg')); ?>
                <?php echo $this->Form->postLink('حذف', array('action' => 'delete', $this->Form->value('Eventanimplayer.id')), array('class' => 'btn btn-danger btn-lg', 'confirm' => 'Are you sure you want to delete # %s?', $this->Form->value('Eventanimplayer.id'))); ?>
            </div>
            <div class="admin-quick-links">
                <?php echo $this->Html->link('لیست Eventplayers', array('controller' => 'eventplayers', 'action' => 'index'), array('class' => 'btn btn-default btn-sm')); ?>
                <?php echo $this->Html->link('Eventplayer جدید', array('controller' => 'eventplayers', 'action' => 'add'), array('class' => 'btn btn-default btn-sm')); ?>
            </div>
        <?php echo $this->Form->end(); ?>
        </div>
    </div>
</div>
