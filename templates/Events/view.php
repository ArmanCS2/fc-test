<div class="row">
    <div class="col-md-12 box-title">
        <p class="label-title label-success">مشاهده ایونت</p>

        <table class="table table-bordered table-striped">
            <tbody>
                <tr><th>شناسه</th><td><?php echo h($event['Event']['id']); ?></td></tr>
                <tr><th>نام</th><td><?php echo h($event['Event']['name']); ?></td></tr>
                <tr><th>مدت</th><td><?php echo h($event['Event']['duration']); ?></td></tr>
                <tr><th>میانگین</th><td><?php echo h($event['Event']['avgstat']); ?></td></tr>
                <tr><th>عمودی</th><td><?php echo h($event['Event']['verticalpos']); ?></td></tr>
                <tr><th>افقی</th><td><?php echo h($event['Event']['horizontalpos']); ?></td></tr>
                <tr><th>شروع</th><td><?php echo h($event['Event']['startevent']); ?></td></tr>
                <tr><th>پایان</th><td><?php echo h($event['Event']['endevent']); ?></td></tr>
                <tr><th>استراتژی</th><td><?php echo h($event['Event']['strategy']); ?></td></tr>
            </tbody>
        </table>

        <div style="margin: 16px 0;">
            <?php echo $this->Html->link('ویرایش', array('action' => 'edit', $event['Event']['id']), array('class' => 'btn btn-primary')); ?>
            <?php echo $this->Form->postLink('حذف', array('action' => 'delete', $event['Event']['id']), array('class' => 'btn btn-danger', 'confirm' => 'آیا از حذف #%s مطمئن هستید؟', $event['Event']['id'])); ?>
            <?php echo $this->Html->link('بازگشت به لیست', array('action' => 'index'), array('class' => 'btn btn-default')); ?>
            <?php echo $this->Html->link('ایونت جدید', array('action' => 'add'), array('class' => 'btn btn-default')); ?>
        </div>

        <?php if (!empty($event['Eventplayer'])): ?>
        <p class="label-title label-success" style="font-size: 16px; margin-top: 24px;">Eventplayers مرتبط</p>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Event Id</th>
                        <th>Eventanimplayer Id</th>
                        <th>Importance</th>
                        <th>Verticalpos</th>
                        <th>Horizontalpos</th>
                        <th class="actions">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($event['Eventplayer'] as $eventplayer): ?>
                    <tr>
                        <td><?php echo h($eventplayer['id']); ?></td>
                        <td><?php echo h($eventplayer['event_id']); ?></td>
                        <td><?php echo h($eventplayer['eventanimplayer_id']); ?></td>
                        <td><?php echo h($eventplayer['importance']); ?></td>
                        <td><?php echo h($eventplayer['verticalpos']); ?></td>
                        <td><?php echo h($eventplayer['horizontalpos']); ?></td>
                        <td class="actions">
                            <?php echo $this->Html->link('مشاهده', array('controller' => 'eventplayers', 'action' => 'view', $eventplayer['id']), array('class' => 'btn btn-xs btn-default')); ?>
                            <?php echo $this->Html->link('ویرایش', array('controller' => 'eventplayers', 'action' => 'edit', $eventplayer['id']), array('class' => 'btn btn-xs btn-primary')); ?>
                            <?php echo $this->Form->postLink('حذف', array('controller' => 'eventplayers', 'action' => 'delete', $eventplayer['id']), array('class' => 'btn btn-xs btn-danger', 'confirm' => 'آیا از حذف #%s مطمئن هستید؟', $eventplayer['id'])); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php echo $this->Html->link('Eventplayer جدید', array('controller' => 'eventplayers', 'action' => 'add'), array('class' => 'btn btn-default btn-sm')); ?>
        <?php endif; ?>

        <?php if (!empty($event['Eventreport'])): ?>
        <p class="label-title label-success" style="font-size: 16px; margin-top: 24px;">Eventreports مرتبط</p>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Event Id</th>
                        <th>Eventplayer 1</th>
                        <th>Eventplayer 2</th>
                        <th>Keyframe</th>
                        <th>Reporttype</th>
                        <th class="actions">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($event['Eventreport'] as $eventreport): ?>
                    <tr>
                        <td><?php echo h($eventreport['id']); ?></td>
                        <td><?php echo h($eventreport['event_id']); ?></td>
                        <td><?php echo h($eventreport['eventplayer_1']); ?></td>
                        <td><?php echo h($eventreport['eventplayer_2']); ?></td>
                        <td><?php echo h($eventreport['keyframe']); ?></td>
                        <td><?php echo h($eventreport['reporttype']); ?></td>
                        <td class="actions">
                            <?php echo $this->Html->link('مشاهده', array('controller' => 'eventreports', 'action' => 'view', $eventreport['id']), array('class' => 'btn btn-xs btn-default')); ?>
                            <?php echo $this->Html->link('ویرایش', array('controller' => 'eventreports', 'action' => 'edit', $eventreport['id']), array('class' => 'btn btn-xs btn-primary')); ?>
                            <?php echo $this->Form->postLink('حذف', array('controller' => 'eventreports', 'action' => 'delete', $eventreport['id']), array('class' => 'btn btn-xs btn-danger', 'confirm' => 'آیا از حذف #%s مطمئن هستید؟', $eventreport['id'])); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php echo $this->Html->link('Eventreport جدید', array('controller' => 'eventreports', 'action' => 'add'), array('class' => 'btn btn-default btn-sm')); ?>
        <?php endif; ?>
    </div>
</div>
