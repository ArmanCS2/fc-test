<div class="row">
    <div class="col-md-12 box-title">
        <p class="label-title label-success">ویرایش بازیکن</p>

        <div class="players form">
        <?php echo $this->Form->create('Player', array('class' => 'form-horizontal', 'inputDefaults' => array(
            'div' => 'form-group',
            'class' => 'form-control',
            'label' => array('class' => 'col-sm-3 control-label'),
            'between' => '<div class="col-sm-9">',
            'after' => '</div>',
            'format' => array('before', 'label', 'between', 'input', 'after', 'error')
        ))); ?>
            <fieldset>
            <?php
                echo $this->Form->input('id');
                echo $this->Form->input('type');
                echo $this->Form->input('name');
                echo $this->Form->input('age');
                echo $this->Form->input('position');
                echo $this->Form->input('foot');
                echo $this->Form->input('mentality');
                echo $this->Form->input('coin');
                echo $this->Form->input('credit');
                echo $this->Form->input('pspeed');
                echo $this->Form->input('pacc');
                echo $this->Form->input('speed');
                echo $this->Form->input('power');
                echo $this->Form->input('accuracy');
                echo $this->Form->input('dexterity');
                echo $this->Form->input('placekick');
                echo $this->Form->input('tackling');
                echo $this->Form->input('curve');
                echo $this->Form->input('balance');
                echo $this->Form->input('amenity');
                echo $this->Form->input('control');
                echo $this->Form->input('marking');
                echo $this->Form->input('playmaking');
                echo $this->Form->input('gktake');
                echo $this->Form->input('gkreflex');
                echo $this->Form->input('gkhandle');
                echo $this->Form->input('gkthrow');
                echo $this->Form->input('teamwork');
                echo $this->Form->input('confidence');
                echo $this->Form->input('wfaccuracy');
                echo $this->Form->input('wfusage');
                echo $this->Form->input('stamina');
                echo $this->Form->input('potential');
                echo $this->Form->input('salary');
            ?>
            </fieldset>
            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                    <?php echo $this->Form->submit('ذخیره', array('class' => 'btn btn-primary btn-lg')); ?>
                    <?php echo $this->Html->link('بازگشت به لیست', array('action' => 'index'), array('class' => 'btn btn-default btn-lg')); ?>
                    <?php echo $this->Form->postLink('حذف', array('action' => 'delete', $this->Form->value('Player.id')), array('class' => 'btn btn-danger btn-lg', 'confirm' => 'آیا از حذف بازیکن #%s مطمئن هستید؟', $this->Form->value('Player.id'))); ?>
                </div>
            </div>
        <?php echo $this->Form->end(); ?>
        </div>
    </div>
</div>
