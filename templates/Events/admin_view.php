<div class="events view">
<h2>Event</h2>
	<dl>
		<dt>Id</dt>
		<dd>
			<?php echo h($event['Event']['id']); ?>
			&nbsp;
		</dd>
		<dt>Name</dt>
		<dd>
			<?php echo h($event['Event']['name']); ?>
			&nbsp;
		</dd>
		<dt>Duration</dt>
		<dd>
			<?php echo h($event['Event']['duration']); ?>
			&nbsp;
		</dd>
		<dt>Avgstat</dt>
		<dd>
			<?php echo h($event['Event']['avgstat']); ?>
			&nbsp;
		</dd>
		<dt>Verticalpos</dt>
		<dd>
			<?php echo h($event['Event']['verticalpos']); ?>
			&nbsp;
		</dd>
		<dt>Horizontalpos</dt>
		<dd>
			<?php echo h($event['Event']['horizontalpos']); ?>
			&nbsp;
		</dd>
		<dt>Startevent</dt>
		<dd>
			<?php echo h($event['Event']['startevent']); ?>
			&nbsp;
		</dd>
		<dt>Endevent</dt>
		<dd>
			<?php echo h($event['Event']['endevent']); ?>
			&nbsp;
		</dd>
        <dt>Strategy</dt>
        <dd>
            <?php echo h($event['Event']['strategy']); ?>
        </dd>
	</dl>
</div>
<div class="actions">
	<h3>Actions</h3>
	<ul>
		<li><?php echo $this->Html->link('Edit Event', array('action' => 'edit', $event['Event']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink('Delete Event', array('action' => 'delete', $event['Event']['id']), array('confirm' => 'Are you sure you want to delete # %s?', $event['Event']['id'])); ?> </li>
		<li><?php echo $this->Html->link('List Events', array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Event', array('action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link('List Eventplayers', array('controller' => 'eventplayers', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Eventplayer', array('controller' => 'eventplayers', 'action' => 'add')); ?> </li>
		<li><?php echo $this->Html->link('List Eventreports', array('controller' => 'eventreports', 'action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link('New Eventreport', array('controller' => 'eventreports', 'action' => 'add')); ?> </li>
	</ul>
</div>
<div class="related">
	<h3>Related Eventplayers</h3>
	<?php if (!empty($event['Eventplayer'])): ?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th>Id</th>
		<th>Event Id</th>
		<th>Eventanimplayer Id</th>
		<th>Importance</th>
		<th>Verticalpos</th>
		<th>Horizontalpos</th>
		<th>N</th>
		<th class="actions">Actions</th>
	</tr>
	<?php foreach ($event['Eventplayer'] as $eventplayer): ?>
		<tr>
			<td><?php echo $eventplayer['id']; ?></td>
			<td><?php echo $eventplayer['event_id']; ?></td>
			<td><?php echo $eventplayer['eventanimplayer_id']; ?></td>
			<td><?php echo $eventplayer['importance']; ?></td>
			<td><?php echo $eventplayer['verticalpos']; ?></td>
			<td><?php echo $eventplayer['horizontalpos']; ?></td>
			<td><?php echo $eventplayer['n']; ?></td>
			<td class="actions">
				<?php echo $this->Html->link('View', array('controller' => 'eventplayers', 'action' => 'view', $eventplayer['id'])); ?>
				<?php echo $this->Html->link('Edit', array('controller' => 'eventplayers', 'action' => 'edit', $eventplayer['id'])); ?>
				<?php echo $this->Form->postLink('Delete', array('controller' => 'eventplayers', 'action' => 'delete', $eventplayer['id']), array('confirm' => 'Are you sure you want to delete # %s?', $eventplayer['id'])); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link('New Eventplayer', array('controller' => 'eventplayers', 'action' => 'add')); ?> </li>
		</ul>
	</div>
</div>
<div class="related">
	<h3>Related Eventreports</h3>
	<?php if (!empty($event['Eventreport'])): ?>
	<table cellpadding = "0" cellspacing = "0">
	<tr>
		<th>Id</th>
		<th>Event Id</th>
		<th>Eventplayer 1</th>
		<th>Eventplayer 2</th>
		<th>Keyframe</th>
		<th>Reporttype</th>
		<th class="actions">Actions</th>
	</tr>
	<?php foreach ($event['Eventreport'] as $eventreport): ?>
		<tr>
			<td><?php echo $eventreport['id']; ?></td>
			<td><?php echo $eventreport['event_id']; ?></td>
			<td><?php echo $eventreport['eventplayer_1']; ?></td>
			<td><?php echo $eventreport['eventplayer_2']; ?></td>
			<td><?php echo $eventreport['keyframe']; ?></td>
			<td><?php echo $eventreport['reporttype']; ?></td>
			<td class="actions">
				<?php echo $this->Html->link('View', array('controller' => 'eventreports', 'action' => 'view', $eventreport['id'])); ?>
				<?php echo $this->Html->link('Edit', array('controller' => 'eventreports', 'action' => 'edit', $eventreport['id'])); ?>
				<?php echo $this->Form->postLink('Delete', array('controller' => 'eventreports', 'action' => 'delete', $eventreport['id']), array('confirm' => 'Are you sure you want to delete # %s?', $eventreport['id'])); ?>
			</td>
		</tr>
	<?php endforeach; ?>
	</table>
<?php endif; ?>

	<div class="actions">
		<ul>
			<li><?php echo $this->Html->link('New Eventreport'), array('controller' => 'eventreports', 'action' => 'add'); ?> </li>
		</ul>
	</div>
</div>
