<div class="eventplayers index table-responsive">
	<h2>Eventplayers</h2>
	<table cellpadding="0" cellspacing="0" class="table table-striped">
	<thead>
	<tr>
			<th><?php echo $this->Paginator->sort('id'); ?></th>
			<th><?php echo $this->Paginator->sort('event_id'); ?></th>
			<th><?php echo $this->Paginator->sort('eventanimplayer_id'); ?></th>
			<th><?php echo $this->Paginator->sort('importance'); ?></th>
			<th><?php echo $this->Paginator->sort('verticalpos'); ?></th>
			<th><?php echo $this->Paginator->sort('horizontalpos'); ?></th>
			<th class="actions">Actions</th>
	</tr>
	</thead>
	<tbody>
	<?php foreach ($eventplayers as $eventplayer): ?>
	<tr>
		<td><?php echo h($eventplayer['Eventplayer']['id']); ?>&nbsp;</td>
		<td>
			<?php echo $this->Html->link($eventplayer['Event']['name'], array('controller' => 'events', 'action' => 'view', $eventplayer['Event']['id'])); ?>
		</td>
		<td>
			<?php echo $this->Html->link($eventplayer['Eventanimplayer']['id'], array('controller' => 'eventanimplayers', 'action' => 'view', $eventplayer['Eventanimplayer']['id'])); ?>
		</td>
		<td><?php echo h($eventplayer['Eventplayer']['importance']); ?>&nbsp;</td>
		<td><?php echo h($eventplayer['Eventplayer']['verticalpos']); ?>&nbsp;</td>
		<td><?php echo h($eventplayer['Eventplayer']['horizontalpos']); ?>&nbsp;</td>
		<td class="actions">
			<?php echo $this->Html->link('View', array('action' => 'view', $eventplayer['Eventplayer']['id'])); ?>
			<?php echo $this->Html->link('Edit', array('action' => 'edit', $eventplayer['Eventplayer']['id'])); ?>
			<?php echo $this->Form->postLink('Delete', array('action' => 'delete', $eventplayer['Eventplayer']['id']), array('confirm' => 'Are you sure you want to delete # %s?', $eventplayer['Eventplayer']['id'])); ?>
		</td>
	</tr>
<?php endforeach; ?>
	</tbody>
	</table>
	<p>
	<?php
	echo $this->Paginator->counter(array(
		'format' =>'Page {:page} of {:pages}, showing {:current} records out of {:count} total, starting on record {:start}, ending on {:end}')
	);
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
	<h3><?php echo'Actions'; ?></h3>
	<ul>
		<li><?php echo $this->Html->link('New Eventplayer', array('action' => 'add')); ?></li>
		<li><?php echo $this->Html->link('List Events', array('controller' => 'events', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Event', array('controller' => 'events', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link('List Eventanimplayers', array('controller' => 'eventanimplayers', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Eventanimplayer', array('controller' => 'eventanimplayers', 'action' => 'add')); ?> </li>
	</ul>
</div>
