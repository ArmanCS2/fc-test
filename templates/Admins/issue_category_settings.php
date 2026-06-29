<?php
$this->Html->script('admin/issue-category-settings', array('inline' => false));
?>

<div class="row">
    <div class="col-md-12">
        <p class="label-title label-success"><?php echo __('Support category roles'); ?></p>
        <p class="text-muted">
            <?php echo __('Each admin role only sees tickets in categories checked for that role (getAllIssues).'); ?>
        </p>
        <div id="category-roles-msg"></div>
        <div id="category-roles-table" class="table-responsive"></div>
        <button id="save-category-roles" type="button" class="btn btn-primary btn-lg ladda-button" data-style="expand-left">
            <span class="ladda-label"><?php echo __('Save'); ?></span>
        </button>
    </div>
</div>
