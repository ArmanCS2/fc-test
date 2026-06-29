<div class="row">
    <div class="col-md-12 box-title">
        <p class="label-title label-success">بازیکنان</p>

        <div class="clearfix" style="margin-bottom: 16px;">
            <?php echo $this->Html->link('بازیکن جدید', array('action' => 'add'), array('class' => 'btn btn-primary')); ?>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th><?php echo $this->Paginator->sort('id', 'شناسه'); ?></th>
                        <th><?php echo $this->Paginator->sort('name', 'نام'); ?></th>
                        <th><?php echo $this->Paginator->sort('position', 'پست'); ?></th>
                        <th class="actions"><?php echo 'عملیات'; ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($players as $player): ?>
                    <tr>
                        <td><?php echo h($player['Player']['id']); ?></td>
                        <td><?php echo h($player['Player']['name']); ?></td>
                        <td><?php echo h($player['Player']['position']); ?></td>
                        <td class="actions">
                            <?php echo $this->Html->link('مشاهده', array('action' => 'view', $player['Player']['id']), array('class' => 'btn btn-xs btn-default')); ?>
                            <?php echo $this->Html->link('ویرایش', array('action' => 'edit', $player['Player']['id']), array('class' => 'btn btn-xs btn-primary')); ?>
                            <?php echo $this->Form->postLink('حذف', array('action' => 'delete', $player['Player']['id']), array('class' => 'btn btn-xs btn-danger', 'confirm' => 'آیا از حذف بازیکن #%s مطمئن هستید؟', $player['Player']['id'])); ?>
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
