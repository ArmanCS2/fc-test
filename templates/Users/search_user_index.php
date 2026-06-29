<?php
echo $this->FCTranslate->ranking();
$this->set('title_for_layout', __('Search Results'));
//START_CSS_MINI
    $this->Html->css("component/tabContentBuilder", array("inline"=>false));
$this->Html->css("game/search", array("inline"=>false));
//END_CSS_MINI

//START_MINI
$this->Html->script("component/tabContentBuilder", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("game/search", array('block' => 'scriptBottom')); //will load the script bottom of the page
//END_MINI
?>
<script>
  var fc = fc || {};
  fc.response  = <?php echo(json_encode($response)); ?>;
  console.log(fc.response);
</script>

<div class="title">
  <span>جستجو</span>
</div>
<div class="section-tabs">
</div>
<div class="sub-nav clearfix" >
  <form class="form-inline" autocomplete="off" method="post" id="gem-convert-form" style="margin: 0 16px 10px;">
    <div class="form-group form-validation-relative">
      <label for="teamname">جستجو</label>
      <input id="teamname" type="text" class="form-control" style="margin:0 4px"
             data-parsley-required data-parsley-required-message="باید حتما مشخص شود.">
      <div class="error-sign" title="">!
        <div class="validation-mes"></div>
      </div>
    </div>
    <button id="searchteam" class="btn btn-ok btn-inline ladda-button" data-style="zoom-in"><span class="ladda-label">انجام شود</span></button>
  </form>
  <div class="main-ranking search-result clearfix"></div>
  <form class="paginator form-inline clearfix" id="paginator">
    <div class="first-page"></div>
    <div class="pre-page"></div>
    <div class="page-viewer form-group " style="direction: ltr;margin: 0 35px;">
      <label for="pageNumber" class="sr-only"></label>
      <input type="text" class="form-control" id="pageNumber" style="width: 50px">
      <span>/</span><span id="total-pages">-</span>
    </div>
    <div class="next-page"></div>
    <div class="last-page"></div>
  </form>
</div>