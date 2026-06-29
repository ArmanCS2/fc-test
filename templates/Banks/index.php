<?php
echo $this->FCTranslate->bank();

$this->set('title_for_layout', __('Bank'));

//START_CSS_MINI
$this->Html->css("game/bank", array("inline"=>false));
$this->Html->css("/libs/jalalijscalendar/skins/calendar-green", array("inline"=>false));
//END_CSS_MINI


//START_MINI
$this->Html->script("jalali", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/jalalijscalendar/calendar", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/jalalijscalendar/calendar-setup", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("/libs/jalalijscalendar/lang/calendar-fa", array('block' => 'scriptBottom'));//will load the script bottom of the page
$this->Html->script("game/bank", array('block' => 'scriptBottom')); //will load the script bottom of the page
//END_MINI
?>
<script>
    var fc=fc||{};
    fc.response  = <?php echo(json_encode($response)); ?>;
    console.log(fc.response);
</script>
<div class="title small-title">
  <!--<img src="<?php echo $this->Url->build('/'); ?>img/template/fcicons/menubar/menubar-bank.png">-->
  <!--<span>بانک</span>-->
</div>
<div class="staff-row">
  <div class="staff-type-card selected" id="online-payment">
    <div class="staff-name">
      پرداخت آنلاین
    </div>
    <div class="staff-image">
      <div class="avatar-icon online-payment-icon"></div>
    </div>
    <div class="staff-info">
      پرداخت از طریق کارتهای عضو شبکه شتاب
    </div>
  </div>
  <div class="staff-type-card" id="card2card">
    <div class="staff-name">
کارت به کارت
    </div>
    <div class="staff-image">
      <div class="avatar-icon card2card-icon"></div>
    </div>
    <div class="staff-info">
      پرداخت از طریق موبایل بانک و غیره
    </div>
  </div>
  <div class="staff-type-card" id="fishebanki">
    <div class="staff-name">
      فیش بانکی
    </div>
    <div class="staff-image">
      <div class="avatar-icon fishebanki-icon"></div>
    </div>
    <div class="staff-info">
      پرداخت از طریق حضور در شعب بانکی
    </div>
  </div>
  <div class="staff-type-card" id="phone">
    <div class="staff-name">
      شارژ با تلفن
    </div>
    <div class="staff-image">
      <div class="avatar-icon phone-icon"></div>
    </div>
    <div class="staff-info">
      9099070370
    </div>
  </div>
  <div class="staff-type-card" id="paymentList">
    <div class="staff-name">
      لیست پرداخت ها
    </div>
    <div class="staff-image">
      <div class="avatar-icon payment-list-icon"></div>
    </div>
    <div class="staff-info">
      مشاهده صورت حساب خریدها تاکنون
    </div>
  </div>
</div>
<div class="staff-body">
  <div class="message-card drop-light-shadow" style="width: 960px; margin:24px 16px 16px;">
    <div class="message-header">
      تبدیل الماس به سکه
    </div>
    <div class="message-body clearfix">
      <form class="form-inline" autocomplete="off" method="post" id="gem-convert-form">
        <div class="form-group form-validation-relative">
          <label for="gem-converter">تبدیل</label>
          <input id="gem-converter" type="text" class="form-control" style="margin:0 4px;direction: ltr;" data-price-beauty="true"
                 data-parsley-required data-parsley-required-message="باید حتما مشخص شود.">
          <div class="error-sign" title="">!
            <div class="validation-mes"></div>
          </div>
        </div>
        <span> الماس به </span>
        <div class="form-control highlight" style="width: 100px">
          <div class="gem-converter-result no-overflow text-right" style="width: 70px;direction: ltr"></div>
          <div class="icon-20 coin-icon" style="float: left"></div>
        </div>
        <button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in"><span class="ladda-label">انجام شود</span></button>
      </form>
    </div>
  </div>
  <div class="change-wrapper animation-height" style="height: 648px">
  <div class="change clearfix card2card">
    <div class="message-card drop-light-shadow" style="margin-right: 16px;">
      <div class="message-header">
        کارت به کارت
      </div>
      <div class="message-body">
        برای دریافت الماس بیشتر، شما میتوانید مبلغ نقدی خودتان را به شماره کارت زیر واریز کنید و سپس این فرم را تکمیل نمایید. 24 ساعت پس از تایید، الماس به حساب شما در بازی  اضافه خواهد شد:
        <form class="content-down clearfix form-horizontal" style="margin: 10px auto 30px" id="card-gem-form">
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation">
              <div class="form-control" style="border: none;direction: ltr;">
              6219 8610 0698 7266
              </div>
            </div>
            <label class="col-sm-4 control-label text-left">
              شماره کارت:
            </label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation">
              <div class="form-control" style="border: none">
              آقای حمید نعیمی
                </div>
            </div>
            <label class="col-sm-4 control-label text-left">
              به نام:
            </label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation">
              <input type="text" class="form-control" id="card-gem-price"
                     data-parsley-required data-parsley-required-message="باید رقم پرداخت شده وارد شود."
                     data-parsley-type="integer" data-parsley-type-message="باید به عدد وارد شود.">
              <div class="error-sign" title="">!
                <div class="validation-mes"></div>
              </div>
            </div>
            <label class="col-sm-4 control-label text-left" for="card-gem-price">
              رقم پرداخت شده:
            </label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation" id="card-gem-number">
              <div class="form-control highlight">
                <div class="gem-number"></div>
                <div class="icon-20 coin-icon" style="float: left"></div>
              </div>
            </div>
            <label class="col-sm-4 control-label text-left">
              معادل تعداد الماس:
            </label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation">
              <input type="text" class="form-control" id="card-number"
                     data-parsley-required data-parsley-required-message="شماره کارت باید وارد شود."
                     data-parsley-type="integer" data-parsley-type-message="باید فقط عدد وارد شود.">
              <div class="error-sign" title="">!
                <div class="validation-mes"></div>
              </div>
            </div>
            <label class="col-sm-4 control-label text-left" for="card-number">
              شماره کارت:
            </label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation">
              <input type="text" class="form-control" id="payment-date"
                     data-parsley-required data-parsley-required-message="باید رمز قبلی را وارد کنید.">
              <div class="error-sign" title="">!
                <div class="validation-mes"></div>
              </div>
            </div>
            <label class="col-sm-4 control-label text-left" for="payment-date">
              تاریخ پرداخت:
            </label>
          </div>

          <div class="card-narrow-footer">
            <button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in"><span class="ladda-label">پرداخت</span></button>
          </div>
        </form>
      </div>
    </div>
    <div class="message-card drop-light-shadow" style="margin-left: 16px;">
      <div class="message-header">
        راهنما
      </div>
      <div class="message-body" style="padding-right: 32px;">
        <ul>
          <li>از طریق دستگاه های خودپرداز بانک و یا از طریق اینترنت یا موبایل بانک خود می توانید به کارت مربوط به بازی، وجه پرداخت کنید.</li>
          <li>پس از پرداخت، شماره کارت خودتان را در این پنل وارد کنید.</li>
          <li>پس از تکمیل اطلاعات، دکمه ثبت را بزنید تا پرداخت شما برای تایید شدن در صف قرار بگیرد.</li>
          <li>به ازای هر 10 الماس، 1 امتیاز و نیز امتیاز دوره جایزه به شما واریز می شود.</li>
          <li>در صورتی که هر گونه سوال و یا مشکلی دارید، بخش پشتیبانی در قسمت امور مرتبط با بانک، همواره اماده پاسخگویی به شماست.</li>
        </ul>
      </div>
    </div>
  </div>

  <div class="change clearfix fishebanki">
    <div class="message-card drop-light-shadow" style="margin-right: 16px;">
      <div class="message-header">
        فیش بانکی
      </div>
      <div class="message-body">
        برای دریافت الماس بیشتر، شما میتوانید مبلغ نقدی خودتان را به شماره حساب زیر واریز کنید و سپس این فرم را تکمیل نمایید. 24 ساعت پس از تایید، الماس به حساب شما در بازی  اضافه خواهد شد:

        <form class="content-down clearfix form-horizontal" style="margin: 10px auto 30px" id="fish-gem-form">
          <div class="large-font">بانک سامان</div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation">
              <div class="form-control" style="border: none">
                807-800-1093163-1
                IR940560080780001093163001
              </div>
            </div>
            <label class="col-sm-4 control-label text-left">
              شماره حساب:
            </label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation">
              <div class="form-control" style="border: none">
                آقای حمید نعیمی
              </div>
            </div>
            <label class="col-sm-4 control-label text-left">
              به نام:
            </label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation">
              <input type="text" class="form-control" id="fish-gem-price"
                     data-parsley-required data-parsley-required-message="باید رمز قبلی را وارد کنید.">
              <div class="error-sign" title="">!
                <div class="validation-mes"></div>
              </div>
            </div>
            <label class="col-sm-4 control-label text-left" for="fish-gem-price">
              رقم پرداخت شده:
            </label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation" id="fish-gem-number">
              <div class="form-control highlight">
                <div class="gem-number"></div>
                <div class="icon-20 coin-icon" style="float: left"></div>
              </div>
            </div>
            <label class="col-sm-4 control-label text-left">
              معادل تعداد الماس:
            </label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation">
              <input type="text" class="form-control" id="fish-hesab"
                     data-parsley-required data-parsley-required-message="شماره حساب باید وارد شود."
                     data-parsley-type="integer" data-parsley-type-message="باید به عدد وارد شود.">
              <div class="error-sign" title="">!
                <div class="validation-mes"></div>
              </div>
            </div>
            <label class="col-sm-4 control-label text-left" for="fish-hesab">
شماره حساب:
            </label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation">
              <input type="text" class="form-control" id="payment-date2"
                     data-parsley-required data-parsley-required-message="تاریخ پرداخت باید وارد شود.">
              <div class="error-sign" title="">!
                <div class="validation-mes"></div>
              </div>
            </div>
            <label class="col-sm-4 control-label text-left" for="payment-date2">
              تاریخ پرداخت:
            </label>
          </div>

          <div class="card-narrow-footer">
            <button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in"><span class="ladda-label">ثبت</span></button>
          </div>
        </form>
      </div>
    </div>
    <div class="message-card drop-light-shadow" style="margin-left: 16px;">
      <div class="message-header">
        راهنما
      </div>
      <div class="message-body" style="padding-right: 32px;">
        <ul>
          <li>از طریق حضور در شعب بانکی یا از طریق اینترنت بانک می توانید به حساب بازی خود را شارژ نمایید.</li>
          <li>پس از پرداخت اطلاعت فیش بانکی خود را از طریق پنل وارد نمایید.</li>
          <li>پس از تکمیل اطلاعات، دکمه ثبت را بزنید تا پرداخت شما برای تایید شدن در صف قرار بگیرد.</li>
        </ul>
      </div>
    </div>
  </div>

  <div class="change clearfix online-payment jsselected">
    <div class="message-card drop-light-shadow" style="margin-right: 16px;">
      <div class="message-header">
        پرداخت آنلاین
      </div>
      <div class="message-body">
        برای دریافت الماس بیشتر، شما میتوانید با استفاده از کارتهای عضو شتاب هر بانکی مبلغ مورد نظرتان را از حساب بانکیتان پرداخت نمایید و اعتبار هدیه بگیرید.
        <form class="content-down clearfix form-horizontal" style="margin: 10px auto 30px" id="online-gem-form">
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation">
              <input type="text" class="form-control" id="online-gem"
                     data-parsley-required data-parsley-required-message="تعداد الماس مورد نظر باید مشخص شود."
                     data-parsley-type="integer" data-parsley-type-message="باید به عدد وارد شود."
                     data-parsley-min="5" data-parsley-min-message="باید حداقل 5 الماس بخرید">
              <div class="error-sign" title="">!
                <div class="validation-mes"></div>
              </div>
            </div>
            <label for="online-gem" class="col-sm-4 control-label text-left">
              تعداد الماس:
            </label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation">
              <div class="form-control online-gem-gift" style="border: none"></div>
            </div>
            <label class="col-sm-4 control-label text-left">
              هدیه:
            </label>
          </div>
          <div class="form-group">
            <div class="col-sm-6 col-sm-offset-2 form-validation">
              <div class="highlight form-control">
                <div class="online-gem-price"></div>
                <div style="float: left">تومان</div>
              </div>
            </div>
            <label class="col-sm-4 control-label text-left">
              قابل پرداخت:
            </label>
          </div>
          <div class="card-narrow-footer">
            <button class="btn btn-ok btn-inline ladda-button" data-style="zoom-in"><span class="ladda-label">پرداخت</span></button>
          </div>
        </form>
      </div>
    </div>
    <div class="message-card drop-light-shadow" style="margin-left: 16px;">
      <div class="message-header">
        راهنما
      </div>
      <div class="message-body" style="padding-right: 32px;">
        <ul>
          <li>با استفاده از کارت های عضو شتاب هر بانکی مبلغ مورد نظرتان را از حساب بانکیتان پرداخت کنید.</li>
          <li>الماس ها بلافاصله به حساب شما واریز خواهد شد.</li>
          <li>حتما قبل از واریز از صاحب کارت اجازه بگیرید وجه واریزی پس داده نمیشود.</li>
          <li>برای خرید به رمز دوم کارت بانکی نیاز دارید. در صورتی که تا به حال این رمز را دریافت نکرده اید، به یکی از دستگاههای خودپرداز بانک مرتبط به کارتتان مراجعه کرده و این رمز را انتخاب کنید.</li>
          <li>در صورتی که هر گونه سوال یا مشکلی دارید، بخش پشتیبانی در امور مرتبط با بانک، همواره آماده پاسخگویی به شما است.</li>
        </ul>
      </div>
    </div>
  </div>

  <div class="change clearfix phone">
    <div class="message-card drop-light-shadow" style="margin-right: 16px;">
      <div class="message-header">
        شارژ با تلفن
      </div>
      <div class="message-body">
        شما میتوانید با شماره ی 9099070370 تماس گرفته و با وارد کردن کد کاربری خود علاوه بر گرفتن راهنمایی های مفید ، الماس هم کسب بکنید.
        <div class="content-down clearfix">
          <div class="content-item-row">
            <div class="dialog-item">
              کد کاربری شما:
            </div>
            <div class="dialog-item ">
              <div class="highlight user-id"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="message-card drop-light-shadow" style="margin-left: 16px;">
      <div class="message-header">
        راهنما
      </div>
      <div class="message-body" style="padding-right: 32px;">
        <ul>
          <li>این روش خرید اعتبار بسیار ساده میباشد و بهترین روش برای افرادیست که دسترسی به کارت بانک ندارند.</li>
          <li>دقت داشته باشید که این شماره در سراسر ایران به پیش شماره نیازی ندارد و فقط با تلفن ثابت قابل استفاده است.</li>
          <li>هزینه ی تماس دقیقه ای 5.000 ريال و الماس پرداختی به شما در هر دقیقه معادل 5.000 ريال میباشد.</li>
          <li>کاربران گرامی دقت داشته باشن که خرید اعتبار از پرداخت آنلاین ، کارت به کارت و فیش بانکی دارای حداقل 40% اعتبار رایگان میباشد در حالی که شارژ با تلفن دارای هیچ اعتبار رایگانی نمیباشد. پس دقت داشته باشید که استفاده از روشهای دیگه به نفع شما خواهد بود.</li>
        </ul>
      </div>
    </div>
  </div>

  <div class="change clearfix paymentList">
    <div class="message-card drop-light-shadow" style="width: 960px; margin:0 16px 16px;">
      <div class="message-body" style="padding-bottom: 40px;">
        <form class="form-inline" autocomplete="off" style="width: 500px;">
          <div class="form-group">
            <label for="inbox_date_input1" class="">از</label>
            <input id="inbox_date_input1" type="text" class="form-control input-date" readonly>
          </div>
          <div class="form-group">
            <label for="inbox_date_input2" class="">تا</label>
            <input id="inbox_date_input2" type="text" class="form-control input-date" readonly>
          </div>
          <button class="btn btn-ok btn-inline ladda-button jsShow" data-style="zoom-in"><span class="ladda-label">نمایش</span></button>
        </form>
        <div class="message-box-container nano">
          <div class="nano-content" style="direction: ltr">

          </div>
        </div>
        <div class="card-narrow-footer">
          <button class="btn btn-ok btn-inline ladda-button jsRemove" data-style="zoom-in"><span class="ladda-label">حذف</span></button>
        </div>
      </div>
    </div>
  </div>
  </div>

</div>
