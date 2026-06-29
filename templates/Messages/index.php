<?php
echo $this->FCTranslate->message();

$this->set('title_for_layout', __('Messages'));
//START_CSS_MINI
$this->Html->css("../libs/jalalijscalendar/skins/calendar-green", array("inline"=>false));
$this->Html->css("component/tabContentBuilder", array("inline"=>false));
$this->Html->css("game/message", array("inline"=>false));
//END_CSS_MINI

//START_MINI
$this->Html->script("jalali", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("../libs/jalalijscalendar/calendar", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("../libs/jalalijscalendar/calendar-setup", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("../libs/jalalijscalendar/lang/calendar-fa", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("component/tabContentBuilder", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("../libs/tinymce/tinymce.jquery.min", array('block' => 'scriptBottom')); //will load the script bottom of the page
$this->Html->script("game/messageComponent", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("game/message", array('block' => 'scriptBottom'));//will load the script bottom of the page
//END_MINI

?>
<script>
  var fc = fc || {};
  fc.response  = <?php echo(json_encode($response)); ?>;
  console.log(fc.response);
</script>

<div class="title small-title">
</div>
<div class="section-tabs">
</div>
<div class="message-card compose drop-light-shadow">
  <div class="message-header">
     <?php echo __("new message"); ?>
  </div>
  <div class="message-body">
    <div class="form-group row">
      <input type="text" id="reciever" class="col-xs-5 col-xs-offset-6">
      <label for="reciever" class="col-xs-1"><?php echo __("receiver"); ?>:</label>
    </div>
    <div class="form-group row">
      <input type="text" id="subject" class="col-xs-5 col-xs-offset-6">
      <label for="subject" class="col-xs-1"><?php echo __("subject"); ?>:</label>
    </div>
    <textarea class="message-content" id="mesContent">

    </textarea>
    <div class="card-narrow-footer">
      <button class="btn btn-ok btn-inline ladda-button jsSend" data-style="zoom-in"><span class="ladda-label"><?php echo __("send"); ?></span></button>
      <!--<div class="regular-btn jsDraft">ذخیره موقت</div>-->
    </div>
  </div>
</div>


<div class="message-card inbox drop-light-shadow">
  <div class="message-header">
    <?php echo __("messages received"); ?>
  </div>
  <div class="message-body">
    <form class="form-inline" autocomplete="off" style="width: 500px;">
      <div class="form-group custom-select-wrapper">
        <select id="inbox_type">
          <option value="-1"><?php echo __("all"); ?></option>
          <option value="0"><?php echo __("teams"); ?> </option>
          <option value="1"><?php echo __("management"); ?></option>
        </select>
      </div>
      <div class="form-group">
        <label for="inbox_date_input1"><?php echo __("from"); ?></label>
        <input id="inbox_date_input1" type="text" class="form-control input-date" readonly>
      </div>
      <div class="form-group">
        <label for="inbox_date_input2"><?php echo __("till"); ?></label>
        <input id="inbox_date_input2" type="text" class="form-control input-date" readonly>
      </div>
      <button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in"><span class="ladda-label"><?php echo __("show"); ?></span></button>
    </form>
    <div class="message-box-container nano">
      <div class="nano-content" style="direction: ltr">

      </div>
    </div>
    <div class="card-narrow-footer">
      <div class="footer-help help-read"><?php echo __("read"); ?></div>
      <div class="footer-help help-unread"><?php echo __("unread"); ?></div>
      <button class="btn btn-error btn-inline ladda-button remove" data-style="zoom-in"><span class="ladda-label">حذف</span></button>
    </div>
  </div>
</div>


<div class="message-card outbox drop-light-shadow">
  <div class="message-header">
    <?php echo __("sent"); ?>
  </div>
  <div class="message-body">
    <form class="form-inline" style="width: 510px;" autocomplete="off">
      <div class="form-group custom-select-wrapper">
        <select id="outbox_type">
          <option value="-1"><?php echo __("all"); ?></option>
          <option value="0"><?php echo __("teams"); ?></option>
          <option value="1"><?php echo __("management"); ?></option>
        </select>
      </div>
      <div class="form-group">
        <label for="outbox_date_input1"><?php echo __("from"); ?></label>
        <input id="outbox_date_input1" type="text" class="form-control input-date" readonly>
      </div>
      <div class="form-group">
        <label for="outbox_date_input2"><?php echo __("till"); ?></label>
        <input id="outbox_date_input2" type="text" class="form-control input-date" readonly>
      </div>
      <button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in"><span class="ladda-label">نمایش</span></button>
    </form>
    <div class="message-box-container nano">
      <div class="nano-content" style="direction: ltr">

      </div>
    </div>
    <div class="card-narrow-footer">
      <div class="footer-help help-read"><?php echo __("read"); ?></div>
      <div class="footer-help help-unread"><?php echo __("unread"); ?></div>
      <button class="btn btn-error btn-inline ladda-button remove" data-style="zoom-in"><span class="ladda-label">حذف</span></button>
    </div>
  </div>
</div>


<div class="message-card support drop-light-shadow">
  <div class="message-header">
    <?php echo __("support tickets"); ?>
  </div>
  <div class="message-body">
    <div class="message-box-container nano">
      <div class="nano-content" style="direction: ltr">

      </div>
    </div>
    <div class="card-narrow-footer">
      <div class="footer-help help-read"><?php echo __("read"); ?></div>
      <div class="footer-help help-unread"><?php echo __("unread"); ?></div>

      <button class="btn btn-error btn-inline ladda-button remove" data-style="zoom-in"><span class="ladda-label"><?php echo __("remove"); ?></span></button>
      <button class="btn btn-ok btn-inline ladda-button js-save-ticket" data-style="zoom-in"><span class="ladda-label"><?php echo __("submit ticket"); ?></span></button>
    </div>
  </div>
</div>

<div class="message-card mesdetail drop-light-shadow"  style="display: block">
  <div class="message-header">

  </div>
  <div class="message-body">
    <div class="conv-message-box-container nano">
      <div class="nano-content" id="conversation-list" style="direction: ltr">

      </div>
    </div>
    <textarea class="message-content" id="mesConversation">
    </textarea>
    <div class="card-narrow-footer">
      <div class="footer-help help-read"><?php echo __("read"); ?></div>
      <div class="footer-help help-unread"><?php echo __("unread"); ?></div>

      <button class="btn btn-ok btn-inline ladda-button conversation jsSend" data-style="zoom-in"><span class="ladda-label"><?php echo __("send"); ?></span></button>
    </div>
  </div>
</div>