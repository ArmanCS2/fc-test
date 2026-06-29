<?php
/**
 * @var \App\View\AppView $this
 * @var string|null $adminRole
 */
$role = $adminRole ?? null;
$adminCssFile = WWW_ROOT . 'css' . DS . 'admin.css';
$adminCssVer = file_exists($adminCssFile) ? filemtime($adminCssFile) : time();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <?= $this->Html->charset() ?>
    <title>PRO FC — پنل مدیریت</title>
    <?= $this->Html->meta('icon') ?>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <script>
        BASE_URL = "<?= $this->Url->build('/') ?>";
        USER_ROLE = "<?= h((string)$role) ?>";
    </script>
    <?php
    echo $this->Html->css([
        '/libs/bootstrap/bootstrap/css/bootstrap.min',
        '/libs/cosmo/bootstrap.min',
        '/libs/bootstrap/rtl/css/bootstrap-rtl',
        '/libs/ladda-bootstrap-master/dist/ladda-themeless.min',
        'ladda-themeless.rtl',
        '/libs/DataTables-1.10.4/media/css/jquery.dataTables.min',
        '/libs/DataTables-1.10.4/extensions/Responsive/css/dataTables.responsive',
        'cake-forms',
    ]);
    echo $this->fetch('meta');
    echo $this->fetch('css');
    ?>
    <link rel="stylesheet" type="text/css" href="<?= $this->Url->build('/css/admin.css') ?>?v=<?= (int)$adminCssVer ?>" />
    <?php
    echo $this->Html->script([
        '/libs/jquery/dist/jquery.min',
        '/libs/ladda-bootstrap-master/dist/spin.min',
        '/libs/ladda-bootstrap-master/dist/ladda.min',
        '/libs/bootstrap/bootstrap/js/bootstrap',
        '/libs/DataTables-1.10.4/media/js/jquery.dataTables',
        '/libs/DataTables-1.10.4/extensions/Responsive/js/dataTables.responsive',
        '/libs/bootbox-4.3.0/bootbox',
        'jalali',
    ]);
    echo $this->fetch('script');
    ?>
    <script>
        function loadingOverlay(status){
            if(status == 'start'){
                $('#overlay-loading').show();
            } else {
                $('#overlay-loading').hide();
            }
        }
        $(function () {
            var loc = window.location.pathname;
            var path = loc.split('/').pop();
            if (path) {
                $('.admin-navbar a[href$="' + path + '"]').each(function () {
                    $(this).parent('li').addClass('active');
                    $(this).parents('li.dropdown').addClass('active');
                });
            }
        });
    </script>
</head>
<body class="admin-body">

<div id="overlay-loading" style="display: none;">
    <img src="<?= $this->Url->build('/img/loading.gif') ?>" alt=""/>
</div>

<div class="container admin-wrap">
    <div class="row">
        <div class="col-md-12">
            <nav class="navbar navbar-default admin-navbar" role="navigation">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#admin-nav-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand admin-brand" href="<?= $this->Url->build('/admins/index') ?>">
                        <span class="admin-brand-logo-wrap">
                            <img class="admin-header-logo" src="<?= $this->Url->build('/img/profc-icon.png') ?>" alt="PRO FC">
                        </span>
                        <span class="admin-brand-text">PRO <em>FC</em></span>
                    </a>
                </div>

                <div class="collapse navbar-collapse" id="admin-nav-collapse">
                    <ul class="nav navbar-nav">
                        <li><a href="<?= $this->Url->build('/admins/index') ?>"><?= __('Home') ?></a></li>
                        <li><a href="<?= $this->Url->build('/admins/getuserinfo') ?>"><?= __('User Information') ?></a></li>
                        <li><a href="<?= $this->Url->build('/admins/getmatchinfo') ?>">مشخصات بازی</a></li>
                        <li><a href="<?= $this->Url->build('/players/index') ?>">بازیکن</a></li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">انیمیشن <span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li><a href="<?= $this->Url->build('/events/add') ?>">افزودن ایونت</a></li>
                                <li><a href="<?= $this->Url->build('/events') ?>">لیست ایونت</a></li>
                                <li><a href="<?= $this->Url->build('/admins/search') ?>">جستجو ایونت</a></li>
                                <li role="separator" class="divider"></li>
                                <li><a href="<?= $this->Url->build('/eventanimplayers/add') ?>">افزودن بازیکن</a></li>
                                <li><a href="<?= $this->Url->build('/eventanimplayers') ?>">لیست بازیکن</a></li>
                                <li role="separator" class="divider"></li>
                                <li><a href="<?= $this->Url->build('/eventplayers/index') ?>">لیست Eventplayers</a></li>
                                <li><a href="<?= $this->Url->build('/eventplayers/add') ?>">افزودن Eventplayer</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">مدیریت <span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li><a href="<?= $this->Url->build('/admins/matchsetting') ?>">بازی</a></li>
                                <li><a href="<?= $this->Url->build('/admins/leaguesetting') ?>">لیگ</a></li>
                                <li><a href="<?= $this->Url->build('/admins/balance') ?>">تعادل باشگاه</a></li>
                                <li><a href="<?= $this->Url->build('/admins/test') ?>">تست</a></li>
                            </ul>
                        </li>
                        <li><a href="<?= $this->Url->build('/admins/paymentlist') ?>"><?= __('Payment List') ?></a></li>
                        <li><a href="<?= $this->Url->build('/admins/paymentstatus') ?>">وضعیت پرداخت</a></li>
                        <li><a href="<?= $this->Url->build('/admins/support') ?>"><?= __('Support') ?></a></li>
                        <?php if ($role === 'superadmin'): ?>
                        <li><a href="<?= $this->Url->build('/admins/issueCategorySettings') ?>">دسترسی موضوعات پشتیبانی</a></li>
                        <?php endif; ?>
                    </ul>
                    <?php if ($role): ?>
                    <ul class="nav navbar-nav navbar-left">
                        <li><span class="admin-role-badge"><?= h($role) ?></span></li>
                    </ul>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </div>

    <div id="content" class="row admin-content">
        <div class="col-md-12">
            <div class="admin-flash"><?= $this->Flash->render() ?></div>
            <div class="admin-page-body"><?= $this->fetch('content') ?></div>
        </div>
    </div>

    <footer class="admin-footer row">
        <div class="col-md-12">
            &copy; <script>document.write(new Date().getFullYear());</script> <strong>NOA GAMES</strong> — PRO FC Admin
        </div>
    </footer>
</div>

</body>
</html>
