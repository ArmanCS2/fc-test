<script>
fc = fc || {};
  $(function(){
    $('#submit-code').on('click', function (e) {
        var code = $('#code').val();
       $.ajax({
           type: "POST",
           url: fc.address + "users/emailActivator/" + code,
           dataType: "json",
           success: function (response) {
               $('#activator').hide();
               if(response.status === 'success')
                    $('#activated').show();
               else
                   $('#expired').show();
           }
       })
    });
  });
</script>
<div class="main-content text-center" style="min-height: 800px">
  <div class="col-xs-12 col-sm-8 col-md-6 col-lg-5 col-lg-offset-4 col-md-offset-3 col-sm-offset-2">
  <div class="register-form drop-light-shadow box-margin">
    <div class="register-header">
      <?php echo __('Verify email');?>
    </div>
    <div class="register-body">
      <form id="activator" >
        <div class="form-group">
          <div class="col-xs-8 form-validation">
            <input class="form-control input-lg" id="code" value="">
          </div>
          <label for="code" class="col-xs-4 control-label necessary input-lg"><?php echo __('code');?>:</label>
        </div>
        <button id="submit-code" type="button" class="btn btn-ok btn-inline ladda-button btn-lg" data-style="zoom-in" style="width: auto">
          <span class="ladda-label"><?php echo __('Verify');?></span>
        </button>
      </form>
      <div id="activated" style="display: none">
          <?php echo __('Email Verified'); ?>
      </div>
      <div id="expired" style="display: none">
          <?php echo __('This code is expired'); ?>
      </div>
    </div>
  </div>
    </div>
</div>