<?php $profcDescription = __('ProFC online game description'); ?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php echo $this->Html->charset('UTF-8'); ?>
    <meta name="description" content="<?php echo __("description meta"); ?>"/>
    <meta name="keywords" content="<?php echo __("keywords meta"); ?>"/>
    <title>
        <?php echo $profcDescription ?>::
        <?php echo h($this->fetch('title') ?: (string)($title ?? '')); ?>
    </title>
    <?php
    echo "\t" . $this->Html->meta('icon') . "\r\n";

    //START_CSS_MINI
    echo "\t" . $this->Html->css("/libs/slider/skin_modern_silver") . "\r\n";
    echo "\t" . $this->Html->css("/libs/slider/page") . "\r\n";
    echo "\t" . $this->Html->css("/libs/ladda/dist/ladda-themeless.min") . "\r\n";
    echo "\t" . $this->Html->css("/libs/bootstrap/bootstrap/css/bootstrap.min") . "\r\n";
    echo "\t" . $this->Html->css("/libs/vex/css/vex") . "\r\n";
    echo "\t" . $this->Html->css("/libs/vex/css/vex-theme-default") . "\r\n";
    echo "\t" . $this->Html->css("/libs/jquery-ui/themes/smoothness/jquery-ui") . "\r\n";
    echo "\t" . $this->Html->css("game/home") . "\r\n";
    //END_CSS_MINI

    //START_MINI
    echo "\t" . $this->Html->script("/libs/jquery/dist/jquery.min") . "\r\n";
    echo "\t" . $this->Html->script("/libs/ladda/dist/spin.min") . "\r\n";
    echo "\t" . $this->Html->script("/libs/ladda/dist/ladda.min") . "\r\n";
    echo "\t" . $this->Html->script("/libs/ladda/dist/ladda.jquery.min") . "\r\n";
    echo "\t" . $this->Html->script("/libs/vex/js/vex.combined.min") . "\r\n";
    echo "\t" . $this->Html->script("/libs/jquery-ui/jquery-ui.min") . "\r\n";
    echo "\t" . $this->Html->script("/libs/parsleyjs/dist/parsley.remote.min") . "\r\n";
    echo "\t" . $this->Html->script("/libs/parsleyjs/dist/parsley.min") . "\r\n";
    echo "\t" . $this->Html->script("general") . "\r\n";
    //END_MINI

    echo "\t" . $this->fetch('css') . "\r\n";
    echo "\t" . $this->fetch('script') . "\r\n";

    ?>


</head>
<body>
<script>
    var fc = fc || {};
    fc.address = "<?php echo $this->Url->build('/')?>";
    vex.defaultOptions.className = 'vex-theme-default';
</script>
<header>
    <div class="headerWrapper">
        <div class="container login-container">
            <div id="loginAlert" class="login-alert">
                <?= $this->Flash->render('login') ?>
            </div>
            <form id="loginForm" class="form-inline" autocomplete="off" style="line-height: 36px;"
                  action="<?php echo $this->Url->build('/'); ?>users/login" method="post">
                <div class="form-group form-validation-relative">
                    <label for="loginEmail" class="input-sm"><?php echo __("email"); ?>:</label>
                    <input id="loginEmail" type="text" class="input-sm form-control" name="data[User][username]"
                           data-parsley-required data-parsley-required-message="<?php echo __("emailReq"); ?>"
                           data-parsley-type="email" data-parsley-type-message="<?php echo __("emailFormat"); ?>">
                    <div class="error-sign" title="">!
                        <div class="validation-mes"></div>
                    </div>
                </div>
                <div class="form-group form-validation-relative">
                    <label for="loginPass" class="input-sm"><?php echo __("password"); ?>:</label>
                    <input id="loginPass" type="password" class="input-sm form-control" name="data[User][password]"
                           data-parsley-required data-parsley-required-message="<?php echo __("enter password"); ?>">
                    <div class="error-sign" title="">!
                        <div class="validation-mes"></div>
                    </div>
                </div>

                <div class="form-group form-validation-relative" style="display: none;">
                    <label for="loginLanguage" class="input-sm"><?php echo __("language"); ?>:</label>
                    <input id="loginLanguage" class="input-sm form-control" name="data[User][language]" value="fa">
                </div>

                <button type="submit" class="btn btn-ok btn-inline ladda-button" data-style="zoom-in"><span
                            class="ladda-label"><?php echo __("login"); ?></span></button>

                <button type="button" class="btn btn-error btn-inline ladda-button google-login-btn" data-style="zoom-in"
                        style="width: 100px; position: relative; margin-right: 0">
                    <img src="<?php echo $this->Url->build('/'); ?>img/template/icons/Gplus.png"
                         style="position:absolute; left:5px; top:0; height: 24px;"><span
                            class="ladda-label"><?php echo __("login with"); ?></span>
                </button>

                <div class="next-line">
                    <div class="checkbox" style="float: right;">
                        <label>
                            <input type="checkbox" name="data[User][remember_me]"
                                   style="margin-right: -20px"> <?php echo __("remember me"); ?>
                        </label>
                    </div>
                    <a class="forgot-password" style="float: right;">
                        <?php echo __("forget password"); ?>
                    </a>
                </div>
            </form>
        </div>
    </div>
</header>
<div class="container">
    <?php echo $this->fetch('content'); ?>
</div>
<footer>
    <style>
        .login-container .login-alert {
            clear: both;
            width: 100%;
            margin-bottom: 6px;
        }
        .login-container .login-alert .message,
        .login-container .login-alert .login-flash-error {
            float: none;
            display: block;
            margin: 0;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 13px;
            line-height: 1.4;
            color: #fff;
            background: #c0392b;
            border: 1px solid #962d22;
        }
        .login-container .login-alert:empty {
            display: none;
        }

        /* wrapper فوتر */
        .footerWraperHome {
            position: relative; /* برای موقعیت‌دهی مطلق Enamad */
        }

        /* Enamad پایین-راست */
        .enamadSeal {
            position: absolute;
            right: 0; /* پایین-راست فوتر */
            bottom: 0;
            height: 80px; /* اندازه دو برابر لوگو */
            z-index: 10;
        }

        .enamadSeal img {
            height: 100%;
            display: block;
            cursor: pointer;
        }
    </style>

    <nav class="navbar" style="margin-bottom: 0">
        <div class="container footerWraperHome">
            <a href="#" class="logo" style="width: 15%"></a>
            <div class="collapse navbar-collapse" style="width: 70%">
                <ul class="nav navbar-nav">
                    <li><a id="poshtibani"
                           href="<?php echo $this->Url->build('/'); ?>messages?section=support"><?php echo __("support"); ?></a>
                    </li>
                    <li><a href="<?php echo $this->Url->build('/'); ?>pages/advertisment"><?php echo __("ads"); ?></a></li>
                    <li><a href="http://www.noagames.co"><?php echo __("blog"); ?></a></li>
                    <li><a href="<?php echo $this->Url->build('/'); ?>fa/forum"><?php echo __("forum"); ?></a></li>
                    <li><a href="<?php echo $this->Url->build('/'); ?>pages/rules"><?php echo __("rules"); ?></a></li>
                    <li><a href="<?php echo $this->Url->build('/'); ?>pages/policy"><?php echo __("policy"); ?></a></li>
                </ul>
            </div>

            <!-- Div Enamad قبل از Social -->
            <div class="enamadSeal">
                <a referrerpolicy="origin" target="_blank"
                   href="https://trustseal.enamad.ir/?id=5862533&Code=xGYYA6LhELePqiSIV2kZPt2LeNRjwOuj">
                    <img referrerpolicy="origin"
                         src="https://trustseal.enamad.ir/logo.aspx?id=5862533&Code=xGYYA6LhELePqiSIV2kZPt2LeNRjwOuj"
                         alt="Enamad">
                </a>
            </div>

            <!--            <div class="social" style="width: 15%; float: right">-->
            <!--                <a href="#" class="gp"></a>-->
            <!--                <a href="#" class="fb"></a>-->
            <!--            </div>-->

            <div class="copyright"><?php echo __("copyright"); ?> </div>

        </div>
    </nav>
</footer>
<?php echo $this->fetch('scriptBottom'); ?>
</body>
<!-- Google Analytics -->
<script>
    window.ga = window.ga || function () {
        (ga.q = ga.q || []).push(arguments)
    };
    ga.l = +new Date;
    ga('create', 'UA-72121929-1', 'auto');
    ga('send', 'pageview');
    $('#poshtibani').click(function (d) {
        d.preventDefault();
        fc.inform({
            status: "success",
            message: "<?php echo __("you should login in order to send ticket to support"); ?>"
        });
    });
</script>
<script async src='//www.google-analytics.com/analytics.js'></script>
<!-- End Google Analytics -->
</html>
