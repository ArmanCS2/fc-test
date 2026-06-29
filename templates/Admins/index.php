<?php
$role = $adminRole ?? null;
$root = $this->Url->build('/');
?>

<div class="admin-dashboard">
    <div class="admin-dashboard-header">
        <h1>پنل مدیریت PRO FC</h1>
        <p>به پنل ادمین خوش آمدید. بخش مورد نظر را از منوی بالا یا کارت‌های زیر انتخاب کنید.</p>
    </div>

    <div class="admin-dash-section">
        <div class="admin-dash-section-title">کاربران و بازی</div>
        <div class="row admin-dash-grid">
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>admins/getuserinfo">
                    <div class="admin-dash-card-icon blue">&#128100;</div>
                    <div class="admin-dash-card-title"><?php echo __('User Information'); ?></div>
                    <div class="admin-dash-card-desc">جستجو و ویرایش اطلاعات کاربر</div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>admins/getmatchinfo">
                    <div class="admin-dash-card-icon green">&#9917;</div>
                    <div class="admin-dash-card-title">مشخصات بازی</div>
                    <div class="admin-dash-card-desc">مشاهده و مدیریت اطلاعات مسابقات</div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>players/index">
                    <div class="admin-dash-card-icon amber">&#127939;</div>
                    <div class="admin-dash-card-title">بازیکن</div>
                    <div class="admin-dash-card-desc">مدیریت بازیکنان</div>
                </a>
            </div>
        </div>
    </div>

    <div class="admin-dash-section">
        <div class="admin-dash-section-title">انیمیشن</div>
        <div class="row admin-dash-grid">
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>events/add">
                    <div class="admin-dash-card-icon purple">&#10133;</div>
                    <div class="admin-dash-card-title">افزودن ایونت</div>
                    <div class="admin-dash-card-desc">ایجاد ایونت انیمیشن جدید</div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>events">
                    <div class="admin-dash-card-icon purple">&#128196;</div>
                    <div class="admin-dash-card-title">لیست ایونت</div>
                    <div class="admin-dash-card-desc">مشاهده همه ایونت‌ها</div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>admins/search">
                    <div class="admin-dash-card-icon purple">&#128269;</div>
                    <div class="admin-dash-card-title">جستجو ایونت</div>
                    <div class="admin-dash-card-desc">جستجو در ایونت‌ها</div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>eventanimplayers/add">
                    <div class="admin-dash-card-icon purple">&#128101;</div>
                    <div class="admin-dash-card-title">افزودن بازیکن</div>
                    <div class="admin-dash-card-desc">افزودن بازیکن انیمیشن</div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>eventanimplayers">
                    <div class="admin-dash-card-icon purple">&#128203;</div>
                    <div class="admin-dash-card-title">لیست بازیکن</div>
                    <div class="admin-dash-card-desc">لیست بازیکنان انیمیشن</div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>eventplayers/index">
                    <div class="admin-dash-card-icon purple">&#128101;</div>
                    <div class="admin-dash-card-title">لیست Eventplayers</div>
                    <div class="admin-dash-card-desc">بازیکنان مرتبط با ایونت</div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>eventplayers/add">
                    <div class="admin-dash-card-icon purple">&#10133;</div>
                    <div class="admin-dash-card-title">افزودن Eventplayer</div>
                    <div class="admin-dash-card-desc">ایجاد Eventplayer جدید</div>
                </a>
            </div>
        </div>
    </div>

    <div class="admin-dash-section">
        <div class="admin-dash-section-title">تنظیمات و پشتیبانی</div>
        <div class="row admin-dash-grid">
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>admins/matchsetting">
                    <div class="admin-dash-card-icon green">&#9201;</div>
                    <div class="admin-dash-card-title">تنظیم بازی</div>
                    <div class="admin-dash-card-desc">زمان‌بندی و تنظیمات مسابقه</div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>admins/leaguesetting">
                    <div class="admin-dash-card-icon green">&#127942;</div>
                    <div class="admin-dash-card-title">تنظیم لیگ</div>
                    <div class="admin-dash-card-desc">مدیریت تنظیمات لیگ</div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>admins/balance">
                    <div class="admin-dash-card-icon green">&#9878;</div>
                    <div class="admin-dash-card-title">تعادل باشگاه</div>
                    <div class="admin-dash-card-desc">شبیه‌ساز تعادل و ساختمان</div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>admins/paymentlist">
                    <div class="admin-dash-card-icon blue">&#128179;</div>
                    <div class="admin-dash-card-title"><?php echo __('Payment List'); ?></div>
                    <div class="admin-dash-card-desc">گزارش پرداخت‌ها</div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>admins/paymentstatus">
                    <div class="admin-dash-card-icon blue">&#128200;</div>
                    <div class="admin-dash-card-title">وضعیت پرداخت</div>
                    <div class="admin-dash-card-desc">بررسی وضعیت پرداخت‌ها</div>
                </a>
            </div>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>admins/support">
                    <div class="admin-dash-card-icon red">&#128172;</div>
                    <div class="admin-dash-card-title"><?php echo __('Support'); ?></div>
                    <div class="admin-dash-card-desc">مدیریت تیکت‌های پشتیبانی</div>
                </a>
            </div>
            <?php if ($role === 'superadmin'): ?>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>admins/issueCategorySettings">
                    <div class="admin-dash-card-icon amber">&#128274;</div>
                    <div class="admin-dash-card-title">دسترسی موضوعات پشتیبانی</div>
                    <div class="admin-dash-card-desc">تعیین نقش‌های مجاز برای هر دسته تیکت</div>
                </a>
            </div>
            <?php endif; ?>
            <div class="col-md-3 col-sm-6 admin-dash-card-wrap">
                <a class="admin-dash-card" href="<?php echo $root; ?>admins/test">
                    <div class="admin-dash-card-icon amber">&#128295;</div>
                    <div class="admin-dash-card-title">تست</div>
                    <div class="admin-dash-card-desc">صفحه تست ادمین</div>
                </a>
            </div>
        </div>
    </div>
</div>

<?php
/*
    $this->Html->css("/libs/Metro-UI-CSS-master/css/metro-bootstrap.css", array("inline"=>false));
    $this->Html->css("/libs/Metro-UI-CSS-master/min/iconFont.min", array("inline"=>false));
    $this->Html->script("/libs/Metro-UI-CSS-master/docs/js/jquery/jquery.widget.min", array("inline"=>false));
    $this->Html->script("/libs/Metro-UI-CSS-master/min/metro.min.js", array("inline"=>false));


*/?><!--

<div class="metro">


    <div class="tile bg-darkPink">
        <div class="tile-content icon">
            <i class="icon-cart-2"></i>
        </div>
        <div class="tile-status">
            <span class="name">Store</span>
        </div>
    </div>

    <div class="tile double bg-amber">
        <div class="tile-content icon">
            <i class="icon-play-alt"></i>
        </div>
        <div class="brand bg-black">
            <span class="label fg-white">Player</span>
            <div class="badge bg-darkRed paused"></div>
        </div>
    </div>

    <div class="tile">
        <div class="tile-content image">
            <img src="images/author.jpg">
        </div>
        <div class="brand">
            <span class="label fg-white">Images</span>
            <span class="badge bg-orange">12</span>
        </div>
    </div>

    <div class="tile double">
        <div class="tile-content image">
            <img src="images/4.jpg">
        </div>
        <div class="brand bg-dark opacity">
        <span class="text">
            This is a desert eagle. He is very hungry and angry bird.
        </span>
        </div>
    </div>

    <a class="tile double bg-darkGreen" data-click="transform">
        <div class="tile-content icon">
            <span class="icon-cart-2"></span>
        </div>
        <div class="brand">
            <div class="label">Store</div>
        </div>
    </a>


</div>-->
