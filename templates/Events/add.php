<?php
$this->Html->script('goblin/addEvent', array('inline' => false));
?>

<div class="row">
    <div class="col-md-12 box-title">
        <p class="label-title label-success">افزودن ایونت</p>
        <p class="text-muted">فایل پکیج انیمیشن با پسوند <strong>.gpack</strong> را انتخاب و آپلود کنید.</p>

        <form id="addevent" class="form-horizontal admin-upload-form" action="<?php echo $this->request->webroot; ?>events/add" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label class="col-sm-3 control-label" for="uploadgpck">فایل Event package</label>
                <div class="col-sm-9">
                    <input type="file" name="gpack" id="uploadgpck" class="form-control"/>
                </div>
            </div>
            <div class="form-group">
                <div class="col-sm-offset-3 col-sm-9">
                    <button type="submit" class="btn btn-primary btn-lg">آپلود و افزودن</button>
                </div>
            </div>
        </form>

        <hr/>
        <div class="admin-quick-links">
            <?php echo $this->Html->link('لیست ایونت‌ها', array('action' => 'index'), array('class' => 'btn btn-default btn-sm')); ?>
            <?php echo $this->Html->link('لیست Eventplayers', array('controller' => 'eventplayers', 'action' => 'index'), array('class' => 'btn btn-default btn-sm')); ?>
            <?php echo $this->Html->link('Eventplayer جدید', array('controller' => 'eventplayers', 'action' => 'add'), array('class' => 'btn btn-default btn-sm')); ?>
            <?php echo $this->Html->link('لیست Eventreports', array('controller' => 'eventreports', 'action' => 'index'), array('class' => 'btn btn-default btn-sm')); ?>
            <?php echo $this->Html->link('Eventreport جدید', array('controller' => 'eventreports', 'action' => 'add'), array('class' => 'btn btn-default btn-sm')); ?>
        </div>
    </div>
</div>
