<div class="eventplayers form cake-form">
<?php echo $this->Form->create('Eventplayer'); ?>
	<fieldset>
		<legend>Edit Eventplayer</legend>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('event_id');
		echo $this->Form->input('eventanimplayer_id');
		echo $this->Form->input('importance');
		echo $this->Form->input('verticalpos');
		echo $this->Form->input('horizontalpos');
		echo $this->Form->input('n');
	?>
	</fieldset>
<?php echo $this->Form->end('Submit'); ?>
</div>
<div class="actions">
	<h3>Actions</h3>
	<ul>

		<li><?php echo $this->Form->postLink('Delete', array('action' => 'delete', $this->Form->value('Eventplayer.id')), array('confirm' => 'Are you sure you want to delete # %s?', $this->Form->value('Eventplayer.id'))); ?></li>
		<li><?php echo $this->Html->link('List Eventplayers', array('action' => 'index')); ?></li>
		<li><?php echo $this->Html->link('List Events', array('controller' => 'events', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Event', array('controller' => 'events', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link('List Eventanimplayers', array('controller' => 'eventanimplayers', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Eventanimplayer', array('controller' => 'eventanimplayers', 'action' => 'add')); ?> </li>
	</ul>
</div>
