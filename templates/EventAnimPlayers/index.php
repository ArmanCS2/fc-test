<div class="row">
    <div class="col-md-12 box-title">
        <p class="label-title label-success">لیست بازیکنان انیمیشن</p>

        <div class="clearfix" style="margin-bottom: 16px;">
            <?php echo $this->Html->link('بازیکن جدید', array('action' => 'add'), array('class' => 'btn btn-primary')); ?>
        </div>
        <div class="admin-quick-links" style="margin-bottom: 16px;">
            <?php echo $this->Html->link('لیست Eventplayers', array('controller' => 'eventplayers', 'action' => 'index'), array('class' => 'btn btn-default btn-sm')); ?>
            <?php echo $this->Html->link('Eventplayer جدید', array('controller' => 'eventplayers', 'action' => 'add'), array('class' => 'btn btn-default btn-sm')); ?>
        </div>

        <div class="table-responsive admin-wide-table">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th><?php echo $this->Paginator->sort('id', 'شناسه'); ?></th>
                        <th><?php echo $this->Paginator->sort('position', 'پست'); ?></th>
                        <th><?php echo $this->Paginator->sort('foot', 'پا'); ?></th>
                        <th><?php echo $this->Paginator->sort('pspeed'); ?></th>
                        <th><?php echo $this->Paginator->sort('pacc'); ?></th>
                        <th><?php echo $this->Paginator->sort('speed'); ?></th>
                        <th><?php echo $this->Paginator->sort('power'); ?></th>
                        <th><?php echo $this->Paginator->sort('accuracy'); ?></th>
                        <th><?php echo $this->Paginator->sort('dexterity'); ?></th>
                        <th><?php echo $this->Paginator->sort('placekick'); ?></th>
                        <th><?php echo $this->Paginator->sort('tackling'); ?></th>
                        <th><?php echo $this->Paginator->sort('curve'); ?></th>
                        <th><?php echo $this->Paginator->sort('balance'); ?></th>
                        <th><?php echo $this->Paginator->sort('amenity'); ?></th>
                        <th><?php echo $this->Paginator->sort('control'); ?></th>
                        <th><?php echo $this->Paginator->sort('marking'); ?></th>
                        <th><?php echo $this->Paginator->sort('playmaking'); ?></th>
                        <th><?php echo $this->Paginator->sort('teamwork'); ?></th>
                        <th><?php echo $this->Paginator->sort('stamina'); ?></th>
                        <th><?php echo $this->Paginator->sort('confidence'); ?></th>
                        <th><?php echo $this->Paginator->sort('wfaccuracy'); ?></th>
                        <th><?php echo $this->Paginator->sort('wfusage'); ?></th>
                        <th><?php echo $this->Paginator->sort('talent'); ?></th>
                        <th><?php echo $this->Paginator->sort('form'); ?></th>
                        <th><?php echo $this->Paginator->sort('cond'); ?></th>
                        <th><?php echo $this->Paginator->sort('iscaptain'); ?></th>
                        <th class="actions">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($eventanimplayers as $eventanimplayer): ?>
                    <tr>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['id']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['position']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['foot']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['pspeed']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['pacc']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['speed']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['power']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['accuracy']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['dexterity']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['placekick']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['tackling']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['curve']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['balance']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['amenity']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['control']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['marking']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['playmaking']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['teamwork']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['stamina']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['confidence']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['wfaccuracy']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['wfusage']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['talent']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['form']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['cond']); ?></td>
                        <td><?php echo h($eventanimplayer['Eventanimplayer']['iscaptain']); ?></td>
                        <td class="actions">
                            <?php echo $this->Html->link('مشاهده', array('action' => 'view', $eventanimplayer['Eventanimplayer']['id']), array('class' => 'btn btn-xs btn-default')); ?>
                            <?php echo $this->Html->link('ویرایش', array('action' => 'edit', $eventanimplayer['Eventanimplayer']['id']), array('class' => 'btn btn-xs btn-primary')); ?>
                            <?php echo $this->Form->postLink('حذف', array('action' => 'delete', $eventanimplayer['Eventanimplayer']['id']), array('class' => 'btn btn-xs btn-danger', 'confirm' => 'آیا از حذف #%s مطمئن هستید؟', $eventanimplayer['Eventanimplayer']['id'])); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <p class="text-muted admin-paging-info">
        <?php
        echo $this->Paginator->counter(array(
            'format' => 'صفحه {:page} از {:pages} — {:current} رکورد از {:count}'
        ));
        ?>
        </p>
        <div class="paging admin-paging">
            <ul class="pagination">
                <?php
                echo $this->Paginator->prev('« قبلی', array('tag' => 'li'), null, array('class' => 'disabled', 'tag' => 'li', 'disabledTag' => 'a'));
                echo $this->Paginator->numbers(array('separator' => '', 'tag' => 'li', 'currentClass' => 'active', 'currentTag' => 'a'));
                echo $this->Paginator->next('بعدی »', array('tag' => 'li'), null, array('class' => 'disabled', 'tag' => 'li', 'disabledTag' => 'a'));
                ?>
            </ul>
        </div>
    </div>
</div>
