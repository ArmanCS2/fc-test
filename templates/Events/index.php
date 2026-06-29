<div class="row">
    <div class="col-md-12 box-title">
        <p class="label-title label-success">لیست ایونت‌ها</p>

        <div class="clearfix" style="margin-bottom: 16px;">
            <?php echo $this->Html->link('ایونت جدید', array('action' => 'add'), array('class' => 'btn btn-primary')); ?>
            <?php echo $this->Html->link('جستجو', array('controller' => 'admins', 'action' => 'search'), array('class' => 'btn btn-default')); ?>
        </div>
        <div class="admin-quick-links" style="margin-bottom: 16px;">
            <?php echo $this->Html->link('لیست Eventplayers', array('controller' => 'eventplayers', 'action' => 'index'), array('class' => 'btn btn-default btn-sm')); ?>
            <?php echo $this->Html->link('Eventplayer جدید', array('controller' => 'eventplayers', 'action' => 'add'), array('class' => 'btn btn-default btn-sm')); ?>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th><?php echo $this->Paginator->sort('id', 'شناسه'); ?></th>
                        <th><?php echo $this->Paginator->sort('name', 'نام'); ?></th>
                        <th><?php echo $this->Paginator->sort('duration', 'مدت'); ?></th>
                        <th><?php echo $this->Paginator->sort('avgstat', 'میانگین'); ?></th>
                        <th><?php echo $this->Paginator->sort('verticalpos', 'عمودی'); ?></th>
                        <th><?php echo $this->Paginator->sort('horizontalpos', 'افقی'); ?></th>
                        <th><?php echo $this->Paginator->sort('startevent', 'شروع'); ?></th>
                        <th>Start foul</th>
                        <th>Foul kicker</th>
                        <th><?php echo $this->Paginator->sort('endevent', 'پایان'); ?></th>
                        <th><?php echo $this->Paginator->sort('strategy', 'استراتژی'); ?></th>
                        <th class="actions">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?php echo h($event['Event']['id']); ?></td>
                        <td><?php echo h($event['Event']['name']); ?></td>
                        <td><?php echo h($event['Event']['duration']); ?></td>
                        <td><?php echo h($event['Event']['avgstat']); ?></td>
                        <td><?php echo h($event['Event']['verticalpos']); ?></td>
                        <td><?php echo h($event['Event']['horizontalpos']); ?></td>
                        <td><?php echo h($event['Event']['startevent']); ?></td>
                        <td><?php echo h($event['Event']['startfoul']); ?></td>
                        <td><?php echo h($event['Event']['foulkicker']); ?></td>
                        <td><?php echo h($event['Event']['endevent']); ?></td>
                        <td><?php echo h($event['Event']['strategy']); ?></td>
                        <td class="actions">
                            <?php echo $this->Html->link('مشاهده', array('action' => 'view', $event['Event']['id']), array('class' => 'btn btn-xs btn-default')); ?>
                            <?php echo $this->Html->link('ویرایش', array('action' => 'edit', $event['Event']['id']), array('class' => 'btn btn-xs btn-primary')); ?>
                            <?php echo $this->Form->postLink('حذف', array('action' => 'delete', $event['Event']['id']), array('class' => 'btn btn-xs btn-danger', 'confirm' => 'آیا از حذف #%s مطمئن هستید؟', $event['Event']['id'])); ?>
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
