<div class="row">
    <div class="col-md-12 box-title">
        <p class="label-title label-success">مشاهده بازیکن انیمیشن</p>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <tbody>
                    <?php foreach ($eventanimplayer['Eventanimplayer'] as $field => $value): ?>
                    <tr>
                        <th><?php echo h($field); ?></th>
                        <td><?php echo h($value); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="margin: 16px 0;">
            <?php echo $this->Html->link('ویرایش', array('action' => 'edit', $eventanimplayer['Eventanimplayer']['id']), array('class' => 'btn btn-primary')); ?>
            <?php echo $this->Form->postLink('حذف', array('action' => 'delete', $eventanimplayer['Eventanimplayer']['id']), array('class' => 'btn btn-danger', 'confirm' => 'Are you sure you want to delete # %s?', $eventanimplayer['Eventanimplayer']['id'])); ?>
            <?php echo $this->Html->link('بازگشت به لیست', array('action' => 'index'), array('class' => 'btn btn-default')); ?>
            <?php echo $this->Html->link('بازیکن جدید', array('action' => 'add'), array('class' => 'btn btn-default')); ?>
        </div>

        <?php if (!empty($eventanimplayer['Eventplayer'])): ?>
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
                        <th>N</th>
                        <th class="actions">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($eventanimplayer['Eventplayer'] as $eventplayer): ?>
                    <tr>
                        <td><?php echo h($eventplayer['id']); ?></td>
                        <td><?php echo h($eventplayer['event_id']); ?></td>
                        <td><?php echo h($eventplayer['eventanimplayer_id']); ?></td>
                        <td><?php echo h($eventplayer['importance']); ?></td>
                        <td><?php echo h($eventplayer['verticalpos']); ?></td>
                        <td><?php echo h($eventplayer['horizontalpos']); ?></td>
                        <td><?php echo h($eventplayer['n']); ?></td>
                        <td class="actions">
                            <?php echo $this->Html->link('مشاهده', array('controller' => 'eventplayers', 'action' => 'view', $eventplayer['id']), array('class' => 'btn btn-xs btn-default')); ?>
                            <?php echo $this->Html->link('ویرایش', array('controller' => 'eventplayers', 'action' => 'edit', $eventplayer['id']), array('class' => 'btn btn-xs btn-primary')); ?>
                            <?php echo $this->Form->postLink('حذف', array('controller' => 'eventplayers', 'action' => 'delete', $eventplayer['id']), array('class' => 'btn btn-xs btn-danger', 'confirm' => 'Are you sure you want to delete # %s?', $eventplayer['id'])); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php echo $this->Html->link('Eventplayer جدید', array('controller' => 'eventplayers', 'action' => 'add'), array('class' => 'btn btn-default btn-sm')); ?>
        <?php endif; ?>
    </div>
</div>
