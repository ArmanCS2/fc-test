<?php
echo $this->FCTranslate->layoutTranslate();
$this->set('title_for_layout', __('Rules'));
//START_CSS_MINI
$this->Html->css("game/static/policy", array("inline"=>false));
//END_CSS_MINI

include __DIR__.'/rulesData.php';
?>
<style>
  .content{
    height: 1900px;
  }
</style>
<div class="main-content" style="min-height: 500px;">
  <div class="header">
    قوانین
  </div>
  <article class="body">
    <?php foreach($topics as $key=>$topic){ ?>
    <h3 class="topic-title"><?php echo $topic['header']; ?></h3>
    <div class="topic-desc">
      <?php
      $d = $topic['body'];
      $re = "/\\n/";
      $str = "";

      $str = preg_replace($re, '<br>',$d);
      echo $str;
      ?>
    </div>
    <?php } ?>
  </article>
</div>
<script>
  var fc=fc||{};
  fc.response  = <?php echo(json_encode($response)); ?>;
  fc.topics  =<?php echo(json_encode($topics)); ?>;
</script>