<div class="events index">
	<h2>Events</h2>
	<table cellpadding="0" cellspacing="0">
	<thead>
	<tr>
			<th><?php echo $this->Paginator->sort('id'); ?></th>
			<th><?php echo $this->Paginator->sort('name'); ?></th>
			<th><?php echo $this->Paginator->sort('duration'); ?></th>
			<th><?php echo $this->Paginator->sort('avgstat'); ?></th>
			<th><?php echo $this->Paginator->sort('verticalpos'); ?></th>
			<th><?php echo $this->Paginator->sort('horizontalpos'); ?></th>
			<th><?php echo $this->Paginator->sort('startevent'); ?></th>
			<th><?php echo $this->Paginator->sort('endevent'); ?></th>
			<th class="actions">Actions</th>
	</tr>
	</thead>
	<tbody>
	<?php foreach ($events as $event): ?>
	<tr>
		<td><?php echo h($event['Event']['id']); ?>&nbsp;</td>
		<td><?php echo h($event['Event']['name']); ?>&nbsp;</td>
		<td><?php echo h($event['Event']['duration']); ?>&nbsp;</td>
		<td><?php echo h($event['Event']['avgstat']); ?>&nbsp;</td>
		<td><?php echo h($event['Event']['verticalpos']); ?>&nbsp;</td>
		<td><?php echo h($event['Event']['horizontalpos']); ?>&nbsp;</td>
		<td><?php echo h($event['Event']['startevent']); ?>&nbsp;</td>
		<td><?php echo h($event['Event']['endevent']); ?>&nbsp;</td>
		<td class="actions">
			<?php echo $this->Html->link('View', array('action' => 'view', $event['Event']['id'])); ?>
			<?php echo $this->Html->link('Edit', array('action' => 'edit', $event['Event']['id'])); ?>
			<?php echo $this->Form->postLink('Delete', array('action' => 'delete', $event['Event']['id']), array('confirm' => 'Are you sure you want to delete # %s?', $event['Event']['id'])); ?>
		</td>
	</tr>
<?php endforeach; ?>
	</tbody>
	</table>
	<p>
	<?php
	echo $this->Paginator->counter(array(
		'format' => 'Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}'
	));
	?>	</p>
	<div class="paging">
	<?php
		echo $this->Paginator->prev('< ' . 'previous', array(), null, array('class' => 'prev disabled'));
		echo $this->Paginator->numbers(array('separator' => ''));
		echo $this->Paginator->next('next' . ' >', array(), null, array('class' => 'next disabled'));
	?>
	</div>
</div>
<div class="actions">
	<h3>Actions</h3>
	<ul>
		<li><?php echo $this->Html->link('New Event', array('action' => 'add')); ?></li>
		<li><?php echo $this->Html->link('List Eventplayers', array('controller' => 'eventplayers', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Eventplayer', array('controller' => 'eventplayers', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link('List Eventreports', array('controller' => 'eventreports', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Eventreport', array('controller' => 'eventreports', 'action' => 'add')); ?> </li>
	</ul>
</div>
