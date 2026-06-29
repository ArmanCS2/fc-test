var validated = false;
function successFullCaptcha(response){
  validated = true;
}
$(function(){
  var $loginAlert = $('#loginAlert');
  var showLoginError = function (msg) {
    if (!msg) {
      msg = lang.error || 'خطا';
    }
    $loginAlert.html('<div class="login-flash-error">' + msg + '</div>').show();
  };
  fc.initParsleyForm($('#loginForm'), true)
    .subscribe('parsley:form:error', function () {
      var msg = '';
      $('#loginForm input').each(function () {
        var field = $(this).parsley();
        if (field && !field.isValid()) {
          var msgs = field.getErrorsMessages();
          if (msgs && msgs.length) {
            msg = msgs[0];
            return false;
          }
        }
      });
      showLoginError(msg);
    })
    .subscribe('parsley:form:success', function () {
      if (!$loginAlert.find('.message').length) {
        $loginAlert.empty().hide();
      }
    });
  fc.initParsleyForm($('#registerForm'),true).subscribe('parsley:form:success', function(e) {
    if(!validated){
      e.$element.find('.btn-ok.ladda-button').ladda('stop');
      throw "error";
    }
  });
  $('.forgot-password').click(function(){
    fc.dialog({
      title:lang.forgotPass,
      message: lang.forgotPassBody,
      hasValidation: true,
      form: /*'<form id="forgotForm" class="form-horizontal" autocomplete="off" style="line-height: 36px;" method="post">'+*/
      '<div class="form-group form-validation-relative">'+
      '<label for="forgotEmail">'+lang.email+':</label>'+
      '<input id="forgotEmail" type="text" class="form-control" name="email"'+
      'data-parsley-required data-parsley-required-message="'+lang.emailReq+'"'+
      'data-parsley-type="email" data-parsley-type-message="'+lang.emailFormat+'"'+
      'data-parsley-remote-reverse="' + fc.address + 'users/isavailable" data-parsley-remote-message="'+lang.emailavailable+'">'+
      '<div class="error-sign" title="">!'+
      '<div class="validation-mes"></div>'+
      '</div></div><!--</form>-->',
      callback:function(e){
        if(!e){
          return;
        }
        $.ajax({
          url: fc.address + 'users/forgetPassword',
          method: 'POST',
          data: 'username=' + e['email'],
          success: function(d){
            fc.showServerPrompt(false,d);
          }
        });

      }
    },[{}])
  });
});
var carousel;

FWDR3DCarUtils.onReady(function(){
  fc.initSlider();
});

function setupCarousel(){
  //if(parseInt($(window).width())<800){
  //  return;
  //}
  var address=fc.address+"libs/slider/";
  carousel = new FWDRoyal3DCarousel({
    //required settings
    carouselHolderDivId:"myDiv",
    carouselDataListDivId:"playList1",
    displayType:"fluidwidth",
    autoScale:"yes",
    carouselWidth:940,
    carouselHeight:538,
    skinPath: address+"load/skin_modern_silver",

//      main settings
//			backgroundImagePath: address+"load/skin_modern_silver/background.jpg",
//			thumbnailsBackgroundImagePath: address+"load/skin_modern_silver/thumbnailsBackground.jpg",
//			scrollbarBackgroundImagePath: address+"load/skin_modern_silver/scrollbarBackground.jpg",
    backgroundRepeat:"repeat-x",
    showDisplay2DAlways:"no",
    carouselStartPosition:"center",
    numberOfThumbnailsToDisplayLeftAndRight:4,
    slideshowDelay:5000,
    autoplay:"no",
    showPrevButton:fc.isMobile()?"yes":"no",
    showNextButton:fc.isMobile()?"yes":"no",
    showSlideshowButton:"no",
    disableNextAndPrevButtonsOnMobile:"no",
    controlsMaxWidth:940,
    slideshowTimerColor:"#777777",
    showContextMenu:"no",
    addKeyboardSupport:"no",

    //thumbnail settings
    thumbnailWidth:420,
    thumbnailHeight:286,
    thumbnailSpaceOffset3D:-22,
    thumbnailSpaceOffset2D:-22,
    thumbnailBorderSize:10,
    thumbnailBackgroundColor:"#666666",
    thumbnailBorderColor1:"#fcfdfd",
    thumbnailBorderColor2:"#e4e4e4",
    transparentImages:"no",
    maxNumberOfThumbnailsOnMobile:13,
    showThumbnailsGradient:"yes",
    showThumbnailsHtmlContent:"no",
    textBackgroundColor:"#333333",
    textBackgroundOpacity:.7,
    showText:"yes",
    showTextBackgroundImage:"yes",
    showThumbnailBoxShadow:"yes",
    thumbnailBoxShadowCss:"0px 2px 2px #555555",
    showReflection:"yes",
    reflectionHeight:60,
    reflectionDistance:0,
    reflectionOpacity:.2,

    //scrollbar settings
    showScrollbar:"no",
    disableScrollbarOnMobile:"no",
    enableMouseWheelScroll:"no",
    scrollbarHandlerWidth:300,
    scrollbarTextColorNormal:"#777777",
    scrollbarTextColorSelected:"#000000",

    //combobox settings
    showComboBox:"no",
    startAtCategory:1,

    //lightbox settings
    addLightBoxKeyboardSupport:"yes",
    showLightBoxNextAndPrevButtons:"yes",
    showLightBoxZoomButton:"yes",
    showLightBoxInfoButton:"yes",
    showLighBoxSlideShowButton:"yes",
    showLightBoxInfoWindowByDefault:"no",
    slideShowAutoPlay:"no",
    lightBoxVideoAutoPlay:"no",
    lightBoxVideoWidth:640,
    lightBoxVideoHeight:480,
    lightBoxIframeWidth:800,
    lightBoxIframeHeight:600,
    lightBoxBackgroundColor:"#000000",
    lightBoxInfoWindowBackgroundColor:"#FFFFFF",
    lightBoxItemBorderColor1:"#fcfdfd",
    lightBoxItemBorderColor2:"#e4e4e4",
    lightBoxItemBackgroundColor:"#333333",
    lightBoxMainBackgroundOpacity:.8,
    lightBoxInfoWindowBackgroundOpacity:.9,
    lightBoxBorderSize:5,
    lightBoxBorderRadius:0,
    lightBoxSlideShowDelay:4000
  });
}
