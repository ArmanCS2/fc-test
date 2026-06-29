(function ($) {

  $.fn.FCRange = function (options) {
    var wrapper = null;
    var input = $(this);
    options = $.extend({}, {
      min: 0,
      max: 20,
      init: 15,
      from_min: 0,
      from_max: 20
    }, options || {});
    var clicked = function (i, isInit) {
      var val = i;
      if (i < options.from_min) {
        val = options.from_min;
      } else if (i > options.from_max) {
        val = options.from_max;
      }
      var old = input.val();
      if (isInit != true && old != val && options.onChange) {
        options.onChange.call(null, val);
      }
      drawSlider(wrapper, val);
    };
    var drawSlider = function (wrapper, val) {
      input.val(val);
      wrapper.html('');
      for (var i = options.min + 1; i <= options.max; i++) {
        var elem = $('<div class="range-item"><div class="inner"></div></div>');

        if (i <= options.from_min) {
          elem.addClass('filled_disable');
        }
        else if (i <= val) {
          elem.addClass('filled_enable');
        }
        else if (i <= options.from_max) {
          elem.addClass('unfilled_enable').find('.inner').css({'height': 2, 'margin-top': 6});
        }
        else {
          elem.addClass('unfilled_disable').find('.inner').css({'height': 2, 'margin-top': 6});
        }
        if (i == options.from_min) {
          elem.addClass('last-range-item');
        } else if (i == options.from_max) {
          elem.addClass('last-range-item');
        }
        wrapper.append(elem);
        elem.click(clicked.bind($('.range-item'), i));
      }
    };

    $(this).attr('type', 'hidden');
    var container = $('<div class="fcr"></div>');
    wrapper = $('<div class="fcr-slider clearfix"></div>');
    var hLeft = $('<div class="fcr-handle-left text-center"><span>&#62;</span></div>');
    var hRight = $('<div class="fcr-handle-right text-center"><span>&#60;</span></div>');
    hLeft.appendTo(container).click(function (e) {
      clicked(parseInt(input.val()) - 1, e);
    });
    wrapper.appendTo(container);
    hRight.appendTo(container).click(function (e) {
      clicked(parseInt(input.val()) + 1, e);
    });
    $(this).after(container);
    clicked(options.init, 1);
  };

})(jQuery);