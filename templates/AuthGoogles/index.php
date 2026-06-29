<?php
echo $this->FCTranslate->layoutTranslate();

$this->assign('title', __('Login'));
//START_MINI
$this->Html->script("/libs/slider/java/FWDRoyal3DCarousel.js", array('block' => 'script'));
$this->Html->script("/libs/slider/FWDPage", array('block' => 'script'));
$this->Html->script("/libs/slider/java/FWDPageMenu", array('block' => 'script'));
$this->Html->script("/libs/slider/java/FWDPageMenuButton", array('block' => 'script'));
$this->Html->script("/libs/slider/java/FWDPageThumbs", array('block' => 'script'));
$this->Html->script("/libs/slider/java/FWDPageThumb", array('block' => 'script'));
$this->Html->script("/libs/slider/java/FWDPageSimpleButton", array('block' => 'script'));
$this->Html->script("/libs/slider/java/FWDSlidersMenu", array('block' => 'script'));
$this->Html->script("/libs/slider/java/FWDSlidersMenuButton", array('block' => 'script'));
$this->Html->script("/libs/slider/java/FWDSlider", array('block' => 'script'));
$this->Html->script("home", array('block' => 'script'));
//END_MINI

?>
<div class="main-content text-center" style="margin-top:30px;">
	<div class="fc-logo col-xs-12 col-sm-8 col-md-6 col-lg-4 col-lg-offset-4 col-md-offset-3 col-sm-offset-2">
		<div class="left-animation-container hidden-sm hidden-xs">
			<div class="circle rotating-slow"></div>
			<div class="big-circle rotating-slow rotating-reverse"></div>
			<div class="over"></div>
			<div class="player"></div>
		</div>
		<div class="right-animation-container hidden-sm hidden-xs">
			<div class="circle rotating-slow"></div>
			<div class="flare-container star-animation"></div>
			<div class="over"></div>
			<div class="player"></div>
		</div>
	</div>
	<div class="row">
		<div class="col-xs-12 col-sm-8 col-md-6 col-lg-4 col-lg-offset-4 col-md-offset-3 col-sm-offset-2">
			<div class="register-form drop-light-shadow">
		<div class="register-header">
			<?php echo __("sign up"); //عضویت ?>
		</div>
		<div class="register-body">
			<form id="registerForm" class="form-horizontal clearfix" action="<?php echo $this->Url->build('/'); ?>users/register" method="post" style="margin-bottom: 12px" autocomplete="false">
				<div class="row"><div class="col-xs-11 col-xs-offset-1">
					<div class="form-group">
						<div class="col-xs-8 form-validation">
							<input tabindex="1" type="text" class="form-control input-lg" id="registerName" style="direction: rtl" name="data[User][teamname]" value="" autocomplete="new-password"
										 data-parsley-required data-parsley-required-message="<?php echo __('enter team name'); ?>"
										 data-parsley-pattern ="^.{3,25}$" data-parsley-pattern-message="<?php echo __('team name should be between 3 to 25'); //بتعداد حروف باید بین 3 تا 25 باشد. ?>">
							<div class="error-sign" title="">!
								<div class="validation-mes"></div>
							</div>
						</div>
						<label for="registerName" class="col-xs-4 control-label input-lg "><?php echo __("team name"); //اسم تیم ?>:</label>
					</div>
					<div class="form-group">
						<div class="col-xs-8 form-validation">
							<input tabindex="2" type="text" class="form-control input-lg" id="email" name="data[User][username]" value="" autocomplete="new-password"
										 data-parsley-trigger="focusout"
										 data-parsley-required data-parsley-required-message="<?php echo __('enter team name'); ?>"
										 data-parsley-type="email" data-parsley-type-message="<?php echo __("incorrect email format"); //باید حتما نام تیم را بزنید. ?>"
										 data-parsley-remote="<?php echo $this->Url->build('/'); ?>users/isavailable" data-parsley-remote-message="<?php echo __('this email used before'); //این ایمیل قبلا استفاده شده است. ?>">
							<div class="error-sign" title="">!
								<div class="validation-mes"></div>
							</div>
						</div>
						<label for="email" class="col-xs-4 control-label necessary input-lg"><?php echo __("email");?>:</label>
					</div>
					<div class="form-group">
						<div class="col-xs-8 form-validation">
							<input tabindex="3" type="password" class="form-control input-lg" id="passNew" name="data[User][password]" value="" autocomplete="new-password"
										 data-parsley-required data-parsley-minlength="4" data-parsley-minlength-message="<?php echo __('password length is short');?>" data-parsley-required-message="<?php echo __('please enter team name');//باید حتما نام تیم را بزنید. ?>">
							<div class="error-sign"  title="">!
								<div class="validation-mes"></div>
							</div>
						</div>
						<label for="passNew" class="col-xs-4 control-label necessary input-lg"><?php echo __("password");?>:</label>
					</div>
				</div></div>
				<div class="checkbox clearfix" style="width: 284px; margin: 0 auto;">
					<label class="input-lg form-validation" style="font-size: 16px; float: right;">
						<input type="checkbox" value="" id="laws"
									 data-parsley-required data-parsley-required-message="<?php echo __('you have to accept rules'); //باید حتما قوانین بازی را بپذیرید ?>" >
						<div class="error-sign" title="">!
							<div class="validation-mes"></div>
						</div>
						<div class="my-checkbox" tabindex="4"></div>
						<?php echo sprintf(__('i accept the %s and %s'),
							'<a href="'.$this->Url->build('/').'pages/rules" tabindex="-1">'.__('rules').'</a>',
							'<a href="'.$this->Url->build('/').'pages/policy" tabindex="-1">'.__('policies').'</a>');
						?>
					</label>
				</div>
				<div id="googleRecaptcha" class="g-recaptcha" style='height: 78px; margin:0 auto 8px; width: 304px;line-height: 78px;background: url("<?php echo $this->Url->build('/'); ?>img/template/fcicons/loading/loadinfo.gif") center no-repeat;'>
				</div>
				<button tabindex="5" id="user-register" class="btn btn-vlg btn-ok ladda-button" style="width: 254px;" data-style="zoom-in"><span class="ladda-label"><?php echo __("start"); //شروغ?></span></button>
			</form>

			<div class="section" id="google-login">
				<?php echo __("sign up with google"); //یا از طریق اکانت گوگل عضو شوید.?>
				<div class="google-register google-login-btn" >
					<?php echo __("login with google"); //با گوگل وارد شوید?>
				</div>
			</div>
		</div>
	</div>
		</div>
	</div>

	<div id="myDiv" style="width: 90%; margin: 10px auto;"></div>

	<section class="game-intro">
		<h3 class="text-center"><?php echo __("welcome to profc"); //به profc خوش آمدید?></h3>
		<article>
			<p class="text-justify">
				<?php echo __("welcome to profc describe 1"); //تا حالا به این فکر کردی که مدیریت یه تیم فوتبال می تونه چقدر هیجان انگیز باشه؟ تا حالا دلت خواسته نتیجه بازی سرنوشت ساز تیم محبوبت دست تو باشه تا به همه نشون بدی فوتبال یعنی چی؟ اگه اینطورٍ پس تا حالا کجا بودی؟! مسابقه های هیجان انگیز، قرارداد بستن با ستاره های زمین بازی، شرکت کردن در مهمترین لیگ های تاریخ و... همه و همه در بازی آنلاین Pro FC انتظارت رو می کشن!?>
			</p>
			<p class="text-justify">
				<?php echo __("welcome to profc describe 2"); //در Pro FC مدیریت تمامی بخش های مختلف مربوط به یه تیم فوتبال، در اختیارت قرار گرفته تا مهمترین تصمیمات رو برای تیمت بگیری. ترکیب تیمت رو در Pro FC انتخاب کن، تاکتیک مناسب رو با بهترین بازیکنات بساز و اون ها رو برای شرکت کردن تو بازی های مختلف در مقابل تیم های واقعی Pro FC آماده کن. قرار یه تیم فوتبال رو از فرش به عرش برسونی! فکر می کنی آماده باشی؟?>
			</p>
		</article>
		<!--<div class="text-center">-->
			<!--<button class="btn btn-lg btn-ok">اطلاعات بیشتر</button>-->
		<!--</div>-->
	</section>
</div>



<ul id="playList1" style="display: none;">

	<!-- category  -->
	<ul data-cat="Category one">
		<ul>
			<li data-type="media" data-url="<?php echo $this->Url->build('/'); ?>img/template/slider/1.jpg"></li>
			<li data-thumbnail-path="<?php echo $this->Url->build('/'); ?>img/template/slider/1_thumb.jpg"></li>
			<li data-thumbnail-text="" data-thumbnail-text-title-offset="35" data-thumbnail-text-offset-top="10" data-thumbnail-text-offset-bottom="7">
				<p class="largeLabel"><?php echo __("live report"); //گزارش زنده  ?></p>
				<p class="smallLabel"><?php echo __("live report describe"); //به صورت زنده عملکرد بازیکنانتان را مشاهده کنید  ?></p>
			</li>
			<li data-info="">
				<p class="mediaDescriptionHeader"><?php echo __("live report"); //گزارش زنده  ?><</p>
				<p class="mediaDescriptionText"><?php echo __("live report describe"); //به صورت زنده عملکرد بازیکنانتان را مشاهده کنید  ?></p>
			</li>
		</ul>

		<ul>
			<li data-type="media" data-url="<?php echo $this->Url->build('/'); ?>img/template/slider/2.jpg"></li>
			<li data-thumbnail-path="<?php echo $this->Url->build('/'); ?>img/template/slider/2_thumb.jpg"></li>
			<li data-thumbnail-text="" data-thumbnail-text-title-offset="35" data-thumbnail-text-offset-top="10" data-thumbnail-text-offset-bottom="7">
				<p class="largeLabel"><?php echo __("match"); //مسابقه ?></p>
				<p class="smallLabel"><?php echo __("match describe"); //با شرکت در مسابقات لیگ، حذفی و دوستانه تیم خود را قوی کنید. ?></p>
			</li>
			<li data-info="">
				<p class="mediaDescriptionHeader"><?php echo __("match"); //مسابقه ?></p>
				<p class="mediaDescriptionText"><?php echo __("match describe"); //با شرکت در مسابقات لیگ، حذفی و دوستانه تیم خود را قوی کنید. ?></p>
			</li>
		</ul>

		<ul>
			<li data-type="media" data-url="<?php echo $this->Url->build('/'); ?>img/template/slider/4.jpg"></li>
			<li data-thumbnail-path="<?php echo $this->Url->build('/'); ?>img/template/slider/4_thumb.jpg"></li>
			<li data-thumbnail-text="" data-thumbnail-text-title-offset="35" data-thumbnail-text-offset-top="10" data-thumbnail-text-offset-bottom="7">
				<p class="largeLabel"><?php echo __("buildings"); //ساختمان ها ?></p>
				<p class="smallLabel"><?php echo __("buildings describe"); //با خرید بهترین ساختمان ها تیم خود را برای رسیدن به قهرمانی آماده کنید.?></p>
			</li>
			<li data-info="">
				<p class="mediaDescriptionHeader"><?php echo __("buildings"); //ساختمان ها ?></p>
				<p class="mediaDescriptionText"><?php echo __("buildings describe"); //با خرید بهترین ساختمان ها تیم خود را برای رسیدن به قهرمانی آماده کنید.?></p>
			</li>
		</ul>

		<ul>
			<li data-type="media" data-url="<?php echo $this->Url->build('/'); ?>img/template/slider/3.jpg"></li>
			<li data-thumbnail-path="<?php echo $this->Url->build('/'); ?>img/template/slider/3_thumb.jpg"></li>
			<li data-thumbnail-text="" data-thumbnail-text-title-offset="35" data-thumbnail-text-offset-top="10" data-thumbnail-text-offset-bottom="7">
				<p class="largeLabel"><?php echo __("player face maker"); //طراحی بازیکنان ?></p>
				<p class="smallLabel"><?php echo __("player face maker describe"); //با استفاده از ابزارهایی که برای شما آماده شده است چهره بازیکنان خود را تغییر دهید. ?></p>
			</li>
			<li data-info="">
				<p class="mediaDescriptionHeader"><?php echo __("player face maker"); //طراحی بازیکنان ?></p>
				<p class="mediaDescriptionText"><?php echo __("player face maker describe"); //با استفاده از ابزارهایی که برای شما آماده شده است چهره بازیکنان خود را تغییر دهید. ?></p>
			</li>
		</ul>

		<ul>
			<li data-type="media" data-url="<?php echo $this->Url->build('/'); ?>img/template/slider/5.jpg"></li>
			<li data-thumbnail-path="<?php echo $this->Url->build('/'); ?>img/template/slider/5_thumb.jpg"></li>
			<li data-thumbnail-text="" data-thumbnail-text-title-offset="35" data-thumbnail-text-offset-top="10" data-thumbnail-text-offset-bottom="7">
				<p class="largeLabel"><?php echo __("tactic"); //تاکتیک ?></p>
				<p class="smallLabel"><?php echo __("tactic describe"); //با کمک مربی مناسب بهترین تاکتیک را برای هر مسابقه انتخاب کنید.?></p>
			</li>
			<li data-info="">
				<p class="mediaDescriptionHeader"><?php echo __("tactic"); //تاکتیک ?></p>
				<p class="mediaDescriptionText"><?php echo __("tactic describe"); //با کمک مربی مناسب بهترین تاکتیک را برای هر مسابقه انتخاب کنید.?></p>
			</li>
		</ul>

		<ul>
			<li data-type="media" data-url="<?php echo $this->Url->build('/'); ?>img/template/slider/6.jpg"></li>
			<li data-thumbnail-path="<?php echo $this->Url->build('/'); ?>img/template/slider/6_thumb.jpg"></li>
			<li data-thumbnail-text="" data-thumbnail-text-title-offset="35" data-thumbnail-text-offset-top="10" data-thumbnail-text-offset-bottom="7">
				<p class="largeLabel"><?php echo __("staffs"); //کارمندان ?></p>
				<p class="smallLabel"><?php echo __("staffs describe"); //بهترین کارکنان را برای تیم خود بخرید تا با کمک آنها بهترین نتایج را کسب کنید. ?></p>
			</li>
			<li data-info="">
				<p class="mediaDescriptionHeader"><?php echo __("staffs"); //کارمندان ?></p>
				<p class="mediaDescriptionText"><?php echo __("staffs describe"); //بهترین کارکنان را برای تیم خود بخرید تا با کمک آنها بهترین نتایج را کسب کنید. ?></p>
			</li>
		</ul>

		<ul>
			<li data-type="media" data-url="<?php echo $this->Url->build('/'); ?>img/template/slider/7.jpg"></li>
			<li data-thumbnail-path="<?php echo $this->Url->build('/'); ?>img/template/slider/7_thumb.jpg"></li>
			<li data-thumbnail-text="" data-thumbnail-text-title-offset="35" data-thumbnail-text-offset-top="10" data-thumbnail-text-offset-bottom="7">
				<p class="largeLabel"><?php echo __("management"); //مدیریت تیم ?></p>
				<p class="smallLabel"><?php echo __("management describe"); //جوایز زیادی کسب کنید و دوستان جدید پیدا کنید. ?></p>
			</li>
			<li data-info="">
				<p class="mediaDescriptionHeader"><?php echo __("management"); //مدیریت تیم ?></p>
				<p class="mediaDescriptionText"><?php echo __("management describe"); //جوایز زیادی کسب کنید و دوستان جدید پیدا کنید. ?></p>
			</li>
		</ul>

	</ul>
	<!-- end  -->

</ul>
<script type="text/javascript">

	var onloadCallback = function() {
		grecaptcha.render('googleRecaptcha', {
			'sitekey' : '6Le7ohQTAAAAAIdX2T1m28cWIW5SMKsxi0G8okdy',
			'callback': successFullCaptcha
		});

	};
</script>
<script src='https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit&hl=fa' async defer>
</script>
<script>
	$('.google-login-btn').click(function(event) {
		event.preventDefault();
		var php_tocken = "<?php echo $tocken; ?>";
		var php_url = "<?php echo $url; ?>";
		var php_redirect = "<?php echo $redirect; ?>";
		var link = php_url+'?'+
				'client_id=962458765025-hh5589obah5jnqlnd09d2ul71jgj4h7a.apps.googleusercontent.com&'+
				'response_type=code&'+
				'scope=openid%20email%20profile&'+
				'redirect_uri='+php_redirect+'&'+
				'state='+php_tocken+'&';
//		'login_hint=jsmith@example.com&'+
//		'openid.realm=example.com&'+
//		'hd=example.com';
		window.location=link;
	});
</script>
