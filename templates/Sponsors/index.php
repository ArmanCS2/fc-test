<?php
echo $this->FCTranslate->sponsor();

$this->set('title_for_layout', __('Sponsors'));
	//START_CSS_MINI
$this->Html->css("game/sponsor", array("inline"=>false));
//END_CSS_MINI


//START_MINI
$this->Html->script("game/sponsor", array('block' => 'scriptBottom')); //will load the script bottom of the page
//END_MINI
?>
<script>
  var fc=fc||{};
  fc.response  = <?php echo(json_encode($response)); ?>;
  console.log(fc.response);
</script>
<div class="sponsor-list">
</div>