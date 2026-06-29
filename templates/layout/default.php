<!DOCTYPE html>
<html>
<head>
	<?php echo $this->Html->charset('UTF-8'); ?>
  <meta name="description" content="<?php echo __("description meta"); ?>" />
  <meta name="keywords" content="<?php echo __("keywords meta"); ?>"/>
  <title>
		<?php echo h($this->fetch('title') ?: (string)($title ?? '')); ?>
	</title>
	<?php
  echo "\t" . $this->Html->meta('icon') . "\r\n";
  echo "\t" . $this->fetch('meta') . "\r\n";
	//START_CSS_MINI
      echo "\t" . $this->Html->css("/libs/bootstrap/bootstrap/css/bootstrap.min") . "\r\n";
      echo "\t" . $this->Html->css("/libs/vex/css/vex") . "\r\n";
      echo "\t" . $this->Html->css("/libs/vex/css/vex-theme-default") . "\r\n";
      echo "\t" . $this->Html->css("/libs/nanoscroller/bin/css/nanoscroller") . "\r\n";
      echo "\t" . $this->Html->css("/libs/jquery-ui/themes/smoothness/jquery-ui") . "\r\n";
      echo "\t" . $this->Html->css("/libs/ladda/dist/ladda-themeless.min") . "\r\n";
      echo "\t" . $this->Html->css("/libs/intro.js/minified/introjs.min") . "\r\n";
      echo "\t" . $this->Html->css("/libs/intro.js/minified/introjs-rtl.min") . "\r\n";
      echo "\t" . $this->Html->css("component/searchResult") . "\r\n";

      echo "\t" . $this->Html->css("game/tutorial") . "\r\n";
      echo "\t" . $this->Html->css("game/ourIntro") . "\r\n";
      echo "\t" . $this->Html->css("general") . "\r\n";
      echo "\t" . $this->Html->css("icons") . "\r\n";
  //END_CSS_MINI

  //START_MINI
      echo "\t" . $this->Html->script("/libs/jquery/dist/jquery.min") . "\r\n";
      echo "\t" . $this->Html->script("/libs/ladda/dist/spin.min") . "\r\n";
      echo "\t" . $this->Html->script("/libs/ladda/dist/ladda.min") . "\r\n";
      echo "\t" . $this->Html->script("/libs/ladda/dist/ladda.jquery.min") . "\r\n";
      echo "\t" . $this->Html->script("/libs/intro.js/intro") . "\r\n";
      echo "\t" . $this->Html->script("/libs/vex/js/vex.combined.min") . "\r\n";
      echo "\t" . $this->Html->script("/libs/jquery-ui/jquery-ui.min") . "\r\n";
      echo "\t" . $this->Html->script("/libs/parsleyjs/dist/parsley.min") . "\r\n";
      echo "\t" . $this->Html->script("/libs/nanoscroller/bin/javascripts/jquery.nanoscroller.min") . "\r\n";
      echo "\t" . $this->Html->script("component/searchResult") . "\r\n";
      echo "\t" . $this->Html->script("general") . "\r\n";
      echo "\t" . $this->Html->script("game/imageLoader") . "\r\n";
      echo "\t" . $this->Html->script("game/tutorial") . "\r\n";
      echo "\t" . $this->Html->script("game/layout") . "\r\n";
      echo "\t" . $this->Html->script("game/ourIntro") . "\r\n";
  //END_MINI

  echo "\t" . $this->fetch('css') . "\r\n";
		echo "\t" . $this->fetch('script') . "\r\n";
	?>
  <script>
    var fc = fc || {};
    fc.address = "<?php echo $this->Url->build('/')?>";
    fc.USER_ROLE = "<?php echo h((string)($adminRole ?? '')); ?>";
    vex.defaultOptions.className = 'vex-theme-default';
  </script>


  <link rel="apple-touch-icon" sizes="57x57" href="/apple-touch-icon-57x57.png">
  <link rel="apple-touch-icon" sizes="60x60" href="/apple-touch-icon-60x60.png">
  <link rel="apple-touch-icon" sizes="72x72" href="/apple-touch-icon-72x72.png">
  <link rel="apple-touch-icon" sizes="76x76" href="/apple-touch-icon-76x76.png">
  <link rel="apple-touch-icon" sizes="114x114" href="/apple-touch-icon-114x114.png">
  <link rel="apple-touch-icon" sizes="120x120" href="/apple-touch-icon-120x120.png">
  <link rel="apple-touch-icon" sizes="144x144" href="/apple-touch-icon-144x144.png">
  <link rel="apple-touch-icon" sizes="152x152" href="/apple-touch-icon-152x152.png">
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon-180x180.png">
  <link rel="icon" type="image/png" href="/favicon-32x32.png" sizes="32x32">
  <link rel="icon" type="image/png" href="/android-chrome-192x192.png" sizes="192x192">
  <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96">
  <link rel="icon" type="image/png" href="/favicon-16x16.png" sizes="16x16">
  <link rel="manifest" href="/manifest.json">
  <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
  <meta name="msapplication-TileColor" content="#da532c">
  <meta name="msapplication-TileImage" content="/mstile-144x144.png">
  <meta name="theme-color" content="#ffffff">


</head>
<body>
  <header>
    <div class="headerWrapper">
      <div class="details">
        <div id="nameDiv" class="name no-overflow">
          <div class="avatar"></div>
          <span>
          -
          </span>
        </div>
        <a href="<?php echo $this->Url->build('/'); ?>bank" class="name n1" id="user-gold">0</a>
        <a href="<?php echo $this->Url->build('/'); ?>bank" class="name n2" id="user-gem">0</a>
        <div class="name n3" id="user-rd">0</div>
      </div>
      <div class="setting">
        <a href="<?php echo $this->Url->build('/'); ?>pages/help" class="about">.</a>
        <a href="<?php echo $this->Url->build('/'); ?>setting" class="set">.</a>
        <a href="<?php echo $this->Url->build('/'); ?>logout" class="logout">.</a>
      </div>
      <div class="message">
        <a href="#" class="search">.</a>
        <input type="text" class="search-box box-thin" placeholder="<?php echo __("teamname"); ?>">
        <a href="<?php echo $this->Url->build('/'); ?>messages" class="mail"><span>0</span></a>
        <a href="#" class="msg" id="notif-btn"><span>0</span></a>
      </div>
    </div>
  </header>
  <div class="nav-pass" id="getPassword">
    <div style="width: 960px;margin:auto;position:relative">
      <a href="#" style="text-decoration: none; color: #fff;">
        <?php echo __("google login need password"); ?>
      </a></div>
  </div>
  <?= $this->Flash->render('success') ?>
  <?= $this->Flash->render('error') ?>
  <?= $this->Flash->render('activated') ?>
  <div style="width: 960px;margin:auto;position:relative">
    <div id="incAnimationcoin" class="money-animation">
      <div class="amount"></div>
      <div class="icons"></div>
    </div>
    <div id="incAnimationDiamond" class="money-animation">
      <div class="amount"></div>
      <div class="icons"></div>
    </div>
    <div id="incAnimationrandd" class="money-animation">
      <div class="amount"></div>
      <div class="icons"></div>
    </div>
  </div>
  <div class="content clearfix animation-height">
    <div class="inner-container clearfix">
      <?php if (!preg_match('#/managment/?$#i', $this->request->getUri()->getPath())): ?>
      <a href="<?php echo $this->Url->build('/'); ?>">
        <img class="profc-logo" src="<?php echo $this->Url->build('/img/template/others/profclogo.png'); ?>">
      </a>
      <?php endif; ?>
      <div class="notification-list-wrapper" id="notif-wrapper" style="display: none; background-color: #EBEBEB">
        <div class="nano" id="notif-list" style="direction: ltr; visibility: hidden;">
          <div class="notification-list nano-content">
          </div>
        </div>
      </div>
      <div id="content" class="main-window drop-light-shadow">
            <?= $this->Flash->render() ?>
            <?php echo $this->fetch('content'); ?>
      </div>
      <div class="tabs">
        <div class="tab-item green-gradiant">
          <a>
            <div class="menu-icon menu-manager-icon"></div>
            <div><?php echo __("managment"); ?></div>
          </a>
        </div>
        <div class="sub-menu managment-sub">
          <div class="sub-tab-item">
            <a href="<?php echo $this->Url->build('/'); ?>managment"> <?php echo __("team status"); ?></a>
          </div>
          <div class="sub-tab-item">
            <a href="<?php echo $this->Url->build('/'); ?>staff">	 <?php echo __("staff managment"); ?> </a>
          </div>
          <div class="sub-tab-item">
            <a  href="<?php echo $this->Url->build('/'); ?>building"><?php echo __("building managment"); ?></a>
          </div>
          <div class="sub-tab-item">
            <a href="<?php echo $this->Url->build('/'); ?>sponsors/"><?php echo __("sponsor"); ?></a>
          </div>
          <div class="sub-tab-item">
            <a href="<?php echo $this->Url->build('/'); ?>finance"><?php echo __("finance"); ?></a>
          </div>
        </div>
        <div class="tab-item  green-gradiant">
          <a href="<?php echo $this->Url->build('/'); ?>train">
            <div class="menu-icon menu-training-icon"></div>
            <div><?php echo __("train"); ?></div>
          </a>
        </div>
        <div class="tab-item green-gradiant">
          <a href="<?php echo $this->Url->build('/'); ?>tactic">
            <div class="menu-icon menu-tactic-icon"></div>
            <div><?php echo __("tactic"); ?></div>
          </a>
        </div>
        <div class="tab-item green-gradiant">
          <a>
            <div class="menu-icon menu-transfer-icon"></div>
            <div><?php echo __("transfer"); ?></div>
          </a>
        </div>
        <div class="sub-menu">
          <div class="sub-tab-item">
            <a href="<?php echo $this->Url->build('/'); ?>transfer/buy"><?php echo __("buy"); ?></a>
          </div>
          <div class="sub-tab-item">
            <a href="<?php echo $this->Url->build('/'); ?>transfer/sell"><?php echo __("sell"); ?></a>
          </div>
        </div>
        <div class="tab-item green-gradiant">
          <a href="<?php echo $this->Url->build('/'); ?>leaguetables/result">
            <div class="menu-icon menu-result-icon"></div>
            <div><?php echo __("result"); ?></div>
          </a>
        </div>
        <div class="tab-item green-gradiant">
          <a href="<?php echo $this->Url->build('/'); ?>bank">
            <div class="menu-icon menu-bank-icon"></div>
            <div><?php echo __("bank"); ?></div>
          </a>
        </div>
        <!--<div class="tab-item green-gradiant" >-->
          <!--<a>-->
            <!--<div class="menu-icon menu-mission-icon"></div>-->
            <!--<div>ماموریت</div>-->
          <!--</a>-->
        <!--</div>-->
      </div>
    </div>
  </div>
  <div class="frameBodyWrapper">
    <div class="bottomWrapper">
      <div class="award">
        <div class="currentTop"><span><?php echo __("awards"); ?></span> <a href="#" class="info"></a></div>
        <section>
          <img src="<?php echo $this->Url->build('/'); ?>img/template/icons/award.jpg"/>
        </section>
      </div>
      <div class="rank">
        <div class="currentTop"><span><?php echo __("total top rank"); ?></span><a href="<?php echo $this->Url->build('/'); ?>users/ranking" class="info"></a><a class="btn toggle-rank">◌ ●</a></div>
        <div class="rank-container">
          <section class="total-ranking ranking-table">
          </section>
          <section class="weekly-ranking ranking-table">
          </section>
        </div>
      </div>
      <div class="nowGame">
        <div class="currentTop"><span><?php echo __("best game today"); ?></span></div>
        <section>
        </section>
      </div>
    </div>
    <div class="clearfix"></div>
  </div>
  <footer>
    <div class="footerWraper">
      <ul class="navFooter">
        <li> <a href="<?php echo $this->Url->build('/'); ?>pages/policy"><?php echo __("policy"); ?></a></li>
        <li> <a href="<?php echo $this->Url->build('/'); ?>pages/rules"><?php echo __("rules"); ?></a></li>
        <li> <a href="<?php echo $this->Url->build('/'); ?>fa/forum"><?php echo __("forum"); ?></a></li>
        <li> <a href="http://www.noagames.co">بلاگ</a></li>
        <li> <a href="<?php echo $this->Url->build('/'); ?>pages/advertisment"><?php echo __("ads"); ?></a></li>
        <li> <a href="<?php echo $this->Url->build('/'); ?>messages?section=support"><?php echo __("support"); ?></a></li>
      </ul>
      <div class="copyright"><?php echo __("copyright"); ?></div>
      <div class="social">
        <a href="#" class="gp"></a>
        <a href="#" class="fb"></a>
      </div>
      <a href="http://www.noagames.co" class="logo"></a>
    </div>
  </footer>
  <script>
    $('.sub-menu').css('visibility','visible');
    $('.tab-item').on('click',function(){
      if($(this).next().hasClass('sub-menu') && $('.main-window').css('top')=='91px'){
        $(this).next().data('opened', true);
        $(this).next().css('z-index','19');
        $('.main-window').css('top',143);
      }else if($(this).next().hasClass('sub-menu') && $('.main-window').css('top')=='143px'){
        if($(this).next().data('opened')){
          $(this).next().data('opened', false);
          setTimeout(function() {
            $(this).next().css('z-index', '15');
          }.bind(this),250);
          $('.main-window').css('top',91);
        }else{
          $('.sub-menu').each(function(i,obj){
            console.log($(this).next().css('z-index'));
            obj = $(obj);
            if(obj.data('opened')){
              obj.data('opened',false);
              setTimeout(function() {
                obj.css('z-index', '15');
              },250);
            }
          });
          $('.main-window').css('top',91);
          setTimeout(function(){
            $(this).next().data('opened',true);
            $(this).next().css('z-index','19');
            $('.main-window').css('top',143);
          }.bind(this),250);
        }

      }
    });
  </script>
</body>
<!-- Google Analytics -->
<!--<script>
  window.ga=window.ga||function(){(ga.q=ga.q||[]).push(arguments)};ga.l=+new Date;
  ga('create', 'UA-72121929-1', 'auto');
  <?php
/*    if(isset($response)){
  */?>
  ga('set', 'userId', "<?php /*echo $response['userInfo']['User']['id']; */?>"); // Set the user ID using signed-in user_id.
  ga('set', 'dimension1', "<?php /*echo $response['userInfo']['User']['id']; */?>");
  <?php
/*    }
  */?>
  ga('send', 'pageview');
  if (window.performance) {
    // Sends the hit, passing `performance.now()` as the timing value.
    ga('send', 'timing', 'holePage', 'load', performance.now());
  }else{
    console.log("salam error");
  }
</script>
<script async src='//www.google-analytics.com/analytics.js'></script>-->
<!-- End Google Analytics -->
<?php echo $this->fetch('scriptBottom'); ?>
</html>

