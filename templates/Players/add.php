<div class="row">
    <div class="col-md-12 box-title">
        <p class="label-title label-success">افزودن بازیکن</p>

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
                echo $this->Form->input('type', array('value' => 0));
                echo $this->Form->input('name');
                echo $this->Form->input('age', array('value' => 18));
                echo $this->Form->input('position');
                echo $this->Form->input('foot', array('value' => 'l'));
                echo $this->Form->input('mentality', array('value' => 100));
                echo $this->Form->input('coin', array('value' => 100));
                echo $this->Form->input('credit', array('value' => 100));
                echo $this->Form->input('pspeed', array('value' => 100));
                echo $this->Form->input('pacc', array('value' => 100));
                echo $this->Form->input('speed', array('value' => 100));
                echo $this->Form->input('power', array('value' => 100));
                echo $this->Form->input('accuracy', array('value' => 100));
                echo $this->Form->input('dexterity', array('value' => 100));
                echo $this->Form->input('placekick', array('value' => 100));
                echo $this->Form->input('tackling', array('value' => 100));
                echo $this->Form->input('curve', array('value' => 100));
                echo $this->Form->input('balance', array('value' => 100));
                echo $this->Form->input('amenity', array('value' => 100));
                echo $this->Form->input('control', array('value' => 100));
                echo $this->Form->input('marking', array('value' => 100));
                echo $this->Form->input('playmaking', array('value' => 100));
                echo $this->Form->input('gktake', array('value' => 100));
                echo $this->Form->input('gkreflex', array('value' => 100));
                echo $this->Form->input('gkhandle', array('value' => 100));
                echo $this->Form->input('gkthrow', array('value' => 100));
                echo $this->Form->input('teamwork', array('value' => 100));
                echo $this->Form->input('confidence', array('value' => 100));
                echo $this->Form->input('wfaccuracy', array('value' => 100));
                echo $this->Form->input('wfusage', array('value' => 100));
                echo $this->Form->input('stamina', array('value' => 100));
                echo $this->Form->input('potential', array('value' => 100));
                echo $this->Form->input('salary', array('value' => 200));
            ?>
            </fieldset>
            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                    <?php echo $this->Form->submit('ذخیره', array('class' => 'btn btn-primary btn-lg')); ?>
                    <?php echo $this->Html->link('بازگشت به لیست', array('action' => 'index'), array('class' => 'btn btn-default btn-lg')); ?>
                </div>
            </div>
        <?php echo $this->Form->end(); ?>
        </div>
    </div>
</div>
