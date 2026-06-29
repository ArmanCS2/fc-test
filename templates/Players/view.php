<div class="row">
    <div class="col-md-12 box-title">
        <p class="label-title label-success">مشاهده بازیکن</p>

        <div class="players view">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr><th>شناسه</th><td><?php echo h($player['Player']['id']); ?></td></tr>
                    <tr><th>نوع</th><td><?php echo h($player['Player']['type']); ?></td></tr>
                    <tr><th>نام</th><td><?php echo h($player['Player']['name']); ?></td></tr>
                    <tr><th>سن</th><td><?php echo h($player['Player']['age']); ?></td></tr>
                    <tr><th>پست</th><td><?php echo h($player['Player']['position']); ?></td></tr>
                    <tr><th>پا</th><td><?php echo h($player['Player']['foot']); ?></td></tr>
                    <tr><th>Coin</th><td><?php echo h($player['Player']['coin']); ?></td></tr>
                    <tr><th>Credit</th><td><?php echo h($player['Player']['credit']); ?></td></tr>
                    <tr><th>Pspeed</th><td><?php echo h($player['Player']['pspeed']); ?></td></tr>
                    <tr><th>Pacc</th><td><?php echo h($player['Player']['pacc']); ?></td></tr>
                    <tr><th>Speed</th><td><?php echo h($player['Player']['speed']); ?></td></tr>
                    <tr><th>Power</th><td><?php echo h($player['Player']['power']); ?></td></tr>
                    <tr><th>Accuracy</th><td><?php echo h($player['Player']['accuracy']); ?></td></tr>
                    <tr><th>Dexterity</th><td><?php echo h($player['Player']['dexterity']); ?></td></tr>
                    <tr><th>Placekick</th><td><?php echo h($player['Player']['placekick']); ?></td></tr>
                    <tr><th>Tackling</th><td><?php echo h($player['Player']['tackling']); ?></td></tr>
                    <tr><th>Curve</th><td><?php echo h($player['Player']['curve']); ?></td></tr>
                    <tr><th>Balance</th><td><?php echo h($player['Player']['balance']); ?></td></tr>
                    <tr><th>Amenity</th><td><?php echo h($player['Player']['amenity']); ?></td></tr>
                    <tr><th>Control</th><td><?php echo h($player['Player']['control']); ?></td></tr>
                    <tr><th>Marking</th><td><?php echo h($player['Player']['marking']); ?></td></tr>
                    <tr><th>Playmaking</th><td><?php echo h($player['Player']['playmaking']); ?></td></tr>
                    <tr><th>Gktake</th><td><?php echo h($player['Player']['gktake']); ?></td></tr>
                    <tr><th>Gkreflex</th><td><?php echo h($player['Player']['gkreflex']); ?></td></tr>
                    <tr><th>Gkhandle</th><td><?php echo h($player['Player']['gkhandle']); ?></td></tr>
                    <tr><th>Gkthrow</th><td><?php echo h($player['Player']['gkthrow']); ?></td></tr>
                    <tr><th>Teamwork</th><td><?php echo h($player['Player']['teamwork']); ?></td></tr>
                    <tr><th>Confidence</th><td><?php echo h($player['Player']['confidence']); ?></td></tr>
                    <tr><th>Wfaccuracy</th><td><?php echo h($player['Player']['wfaccuracy']); ?></td></tr>
                    <tr><th>Wfusage</th><td><?php echo h($player['Player']['wfusage']); ?></td></tr>
                    <tr><th>Stamina</th><td><?php echo h($player['Player']['stamina']); ?></td></tr>
                    <tr><th>Potential</th><td><?php echo h($player['Player']['potential']); ?></td></tr>
                    <tr><th>Salary</th><td><?php echo h($player['Player']['salary']); ?></td></tr>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            <?php echo $this->Html->link('ویرایش', array('action' => 'edit', $player['Player']['id']), array('class' => 'btn btn-primary')); ?>
            <?php echo $this->Form->postLink('حذف', array('action' => 'delete', $player['Player']['id']), array('class' => 'btn btn-danger', 'confirm' => 'آیا از حذف بازیکن #%s مطمئن هستید؟', $player['Player']['id'])); ?>
            <?php echo $this->Html->link('بازگشت به لیست', array('action' => 'index'), array('class' => 'btn btn-default')); ?>
            <?php echo $this->Html->link('بازیکن جدید', array('action' => 'add'), array('class' => 'btn btn-default')); ?>
        </div>
    </div>
</div>
