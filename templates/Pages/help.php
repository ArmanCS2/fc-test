<?php
use App\Service\HelpService;

echo $this->FCTranslate->layoutTranslate();
$this->set('title_for_layout', __('Help'));
//START_CSS_MINI
$this->Html->css("/libs/nanoscroller/bin/css/nanoscroller", array("inline"=>false));
$this->Html->css("icons", array("inline"=>false));
$this->Html->css("game/static/help", array("inline"=>false));
//END_CSS_MINI

//START_MINI
$this->Html->script("/libs/nanoscroller/bin/javascripts/jquery.nanoscroller.min", array('block' => 'script')); //will load the script bottom of the page
$this->Html->script("../libs/tinymce/tinymce.jquery.min", array('block' => 'script')); //will load the script bottom of the page
$this->Html->script("game/static/help", array('block' => 'script')); //will load the script bottom of the page
//END_MINI
$topics = (new HelpService())->getHelp();

?>
<div class="main-content" style="min-height: 500px;">
  <div class="clearfix top-section">
    <div class="topic-header text-center" style="margin-bottom: 15px;"><?php echo __("Which section do you have question ?"); ?></div>
    <?php foreach($topics as $key=>$topic){ ?>
      <div class="topic <?php echo $key; ?>" onclick="showHelpTopic('<?php echo $key; ?>')">
        <div class="topic-logo <?php echo $topic['logo']; ?>"></div>
        <div class="topic-title">
          <?php echo $topic['title']; ?>
        </div>
      </div>
    <?php } ?>
  </div>
  <div class="topic-desc">
    <div class="topic-desc-inner">
      <div class="topic-header text-center" id="topicHeader">
      </div>
      <div class="topic-body nano" style="direction: ltr">
        <div class="nano-content">
          <div style="direction: rtl;padding-right: 17px; padding-top: 10px;" id="help-desc">
          </div>
          <div class="support-item text-center" style="direction: rtl">
            <?php if ($this->request->getAttribute('identity')) { ?>
                <?php echo sprintf(__('Do you have question click on this %s to connect to support'),
                    '<a onclick="showSupportPage(event)" href="'.$this->Url->build('/').'pages/rules" tabindex="-1">'.__('link').'</a>' );
                ?>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
<script>
  var fc=fc||{};
  fc.response  = <?php echo(json_encode($response)); ?>;
  fc.topics  =<?php echo(json_encode($topics)); ?>;
</script>
