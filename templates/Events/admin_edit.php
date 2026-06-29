<div class="events form cake-form">
<?php echo $this->Form->create('Event'); ?>
	<fieldset>
		<legend>Admin Edit Event</legend>
	<?php
		echo $this->Form->input('id');
		echo $this->Form->input('name');
		echo $this->Form->input('duration');
		echo $this->Form->input('avgstat');
		echo $this->Form->input('verticalpos');
		echo $this->Form->input('horizontalpos');
		echo $this->Form->input('startevent');
		echo $this->Form->input('endevent');
	?>
	</fieldset>
<?php echo $this->Form->end('Submit'); ?>
</div>
<div class="actions">
	<h3><?php echo 'Actions'; ?></h3>
	<ul>

		<li><?php echo $this->Form->postLink('Delete', array('action' => 'delete', $this->Form->value('Event.id')), array('confirm' => 'Are you sure you want to delete # %s?', $this->Form->value('Event.id'))); ?></li>
		<li><?php echo $this->Html->link('List Events', array('action' => 'index')); ?></li>
		<li><?php echo $this->Html->link('List Eventplayers', array('controller' => 'eventplayers', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Eventplayer', array('controller' => 'eventplayers', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link('List Eventreports', array('controller' => 'eventreports', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Eventreport', array('controller' => 'eventreports', 'action' => 'add')); ?> </li>
	</ul>
</div>
