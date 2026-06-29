<div class="eventplayers view">
<h2>Eventplayer</h2>
	<dl>
		<dt>Id</dt>
		<dd>
			<?php echo h($eventplayer['Eventplayer']['id']); ?>
			&nbsp;
		</dd>
		<dt>Event</dt>
		<dd>
			<?php echo $this->Html->link($eventplayer['Event']['name'], array('controller' => 'events', 'action' => 'view', $eventplayer['Event']['id'])); ?>
			&nbsp;
		</dd>
		<dt>Eventanimplayer</dt>
		<dd>
			<?php echo $this->Html->link($eventplayer['Eventanimplayer']['id'], array('controller' => 'eventanimplayers', 'action' => 'view', $eventplayer['Eventanimplayer']['id'])); ?>
			&nbsp;
		</dd>
		<dt>Importance</dt>
		<dd>
			<?php echo h($eventplayer['Eventplayer']['importance']); ?>
			&nbsp;
		</dd>
		<dt>Verticalpos</dt>
		<dd>
			<?php echo h($eventplayer['Eventplayer']['verticalpos']); ?>
			&nbsp;
		</dd>
		<dt>Horizontalpos</dt>
		<dd>
			<?php echo h($eventplayer['Eventplayer']['horizontalpos']); ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3>Actions</h3>
	<ul>
		<li><?php echo $this->Html->link('Edit Eventplayer', array('action' => 'edit', $eventplayer['Eventplayer']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink('Delete Eventplayer', array('action' => 'delete', $eventplayer['Eventplayer']['id']), array('confirm' => 'Are you sure you want to delete # %s?', $eventplayer['Eventplayer']['id'])); ?> </li>
		<li><?php echo $this->Html->link('List Eventplayers', array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Eventplayer', array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link('List Events', array('controller' => 'events', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Event', array('controller' => 'events', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link('List Eventanimplayers', array('controller' => 'eventanimplayers', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Eventanimplayer', array('controller' => 'eventanimplayers', 'action' => 'add')); ?> </li>
	</ul>
</div>
