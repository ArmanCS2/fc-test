// Encoding: UTF-8

/**
 * in order not to populate the global namespace.
 *
 * @type {fc|*|{}}
 */
var fc = fc || {};
// it is the dialog library
var vex = vex || {};

var en = {
  error: "Error",
  success: "Success",
  ok: "Ok",
  cancel: "Cancel",
};

var fa = {
  error: "خطا",
  success: "موفق",
  ok: "باشه",
  cancel: "کنسل",
};

var lang = fa;

/**
 * use this for ajax calls.
 *
 * @type {string}
 */
//fc.address = "http://localhost/footballclub/fc/";
/**
 * selects tab
 * @param id selected tab number start from zero
 */
fc.setSelectedTab = function (id, subId) {
    if (id == 0) {
        var elem = $('.tab-item:eq(0)');
        elem.next().data('opened', true);
        elem.next().css('z-index', '19');
        $('.main-window').css('top', 143);
        elem.next().find('.sub-tab-item:eq(' + subId + ')').addClass('selected');
    }
    if (id == 3) {
        elem = $('.tab-item:eq(3)');
        elem.next().data('opened', true);
        elem.next().css('z-index', '19');
        $('.main-window').css('top', 143);
        elem.next().find('.sub-tab-item:eq(' + subId + ')').addClass('selected');
    }
    $('.tabs .tab-item:eq(' + id + ')').addClass('selected');
};

fc.createCircle = function (id, options) {
    var opt = {
        radius: 30,
        maxValue: 100,
        width: 5,
        colors: ['#e6e6e6', '#335c1a'],
        duration: 300,
        wrpClass: 'circles-wrp',
        textClass: 'circles-text',
        valueStrokeClass: 'circles-valueStroke',
        maxValueStrokeClass: 'circles-maxValueStroke',
        styleWrapper: true,
        styleText: true
    };
    options = $.extend({}, opt, options);
    options['id'] = id;
    return Circles.create(options);
};

fc.showNotEnoughCoinDialog = function (type) {
    this.dialog({
        type: 'inform', //inform,warning,error
        title: lang.alert,
        message: lang.notEnoughResource.replace(/\{0}/, lang[type]),
        callback: function (d) {
            if (!d) {
                return;
            }
            if (type == "rnd") {
                fc.showRdPopUp();
            } else {
                setTimeout(function () {
                    location.href = fc.address + 'bank';
                }, 300);
            }
        },
        hasValidation: false,
    }, [{text: lang.buy}, {color: 'red', text: lang.cancel}])
};

fc.dialog = function (options, buttons) {
    var def = {
        className: 'vex-theme-default',
        type: 'inform', //inform,warning,error
        title: lang.alert,
        message: ' ', //message body can be html and have {elements} in it.
        form: null, //message body can be html and have {elements} in it.
        afterOpen: null,
        afterClose: null,
        callback: null,
        hasValidation: false,
        validationPosition: {my: "right", at: "left-5"},
        overlayClosesOnClick: true
    };
    options = $.extend({}, def, options);

    var butarr = [];
    for (var i in buttons) {
        if (buttons[i].color == 'red') {
            butarr.push($.extend({}, vex.dialog.buttons.NO, {
                text: buttons[i].text || lang.cancel,
                className: 'vex-dialog-button-secondary ' + (buttons[i].className || '')
            }))
        } else {
            butarr.push($.extend({}, vex.dialog.buttons.YES, {
                text: buttons[i].text || lang.ok,
                className: 'vex-dialog-button-primary ' + (buttons[i].className || '')
            }))
        }
    }
    var field = "";
    if (options.type == 'error') {
        field = " color-error"
    }
    var eventE = null;
    var isValid = false;
    var diaE = null;
    var dia = {
        className: options.className,
        message: '<div class="vex-content-header' + field + '">' + options.title + '</div>' +
            '<div class="vex-content-body">' + options.message + '</div>',
        input: options.form,
        buttons: butarr,
        overlayClosesOnClick: options.overlayClosesOnClick,
        afterClose: options.afterClose,
        afterOpen: function () {
            if (options.hasValidation) {
                fc.initParsleyForm($('.vex-dialog-form'), false, options.ValidationPosition).subscribe('parsley:form:success', function () {
                    isValid = true;
                    dia.onSubmit.call(diaE);
                });
            }
            if (options.afterOpen) {
                options.afterOpen.call(null);
            }
        }
    };
    if (options.callback) {
        dia['callback'] = options.callback;
    }
    if (options.hasValidation) {
        dia['onSubmit'] = function (event) {
            if (!event) {
                event = eventE;
            } else {
                eventE = event;
            }
            var $form, $vexContent;
            $form = $(this);
            diaE = $(this);
            $vexContent = $form.parent();
            event.preventDefault();
            event.stopPropagation();
            $vexContent.data().vex.value = fc.formToObject($form);
            if (isValid) {
                return vex.close($vexContent.data().vex.id);
            } else {
                return false;
            }
        }
    }
    vex.dialog.open(dia);
};

/**
 *  creates general dialog
 *
 * @param message {object} header: title of dialog
 * @param isError {bool} if sets true shows error dialog
 * @param contentElm {string} html of extra form in dialog
 * @param cb{function} callback function to call and get data when extra form is present
 */
fc.generalDialog = function (message, isError, contentElm, cb, buttonsNum, afteropen, afterclose) {
    var butarr = [];
    if (!buttonsNum || buttonsNum == 2) {
        butarr = [
            $.extend({}, vex.dialog.buttons.YES, {text: lang.ok}),
            $.extend({}, vex.dialog.buttons.NO, {text: lang.cancel})
        ];
    } else if (buttonsNum == 1) {
        butarr = [
            $.extend({}, vex.dialog.buttons.YES, {text: lang.ok})
        ];
    }
    var field = "";
    if (isError) {
        field = " color-error"
    }
    vex.dialog.open({
        message: '<div class="vex-content-header' + field + '">' + message.header + '</div>' +
            '<div class="vex-content-body">' + message.body + '</div>',
        input: contentElm,
        buttons: butarr,
        afterOpen: afteropen,
        afterClose: afterclose,
        callback: function (data) {
            if (data && cb) {
                cb.call(null, data);
            }
        }
    })
};

fc.confirm = function (message, isError, cb, anyway) {
    this.dialog({
        type: isError ? 'error' : 'inform', //inform,warning,error
        title: lang.alert,
        message: message,
        callback: function (d) {
            if (anyway) {
                cb.call(null, d);
            } else if (d != false) {
                cb.call(null, d);
            }
        },
        hasValidation: false,
    }, [{text: lang.ok}, {color: 'red', text: lang.cancel}]);
};

fc.inform = function (message) {
    this.dialog({
        type: message.status === "success" ? "inform" : "error",
        title: message.status === "success" ? lang.alert : lang.error,
        message: message.message
    }, [{}]);
};

fc.initChart = function (elem, data, options, tic) {
    var Days = {
        '0': lang.saturday,
        '1': lang.sunday,
        '2': lang.monday,
        '3': lang.tuesday,
        '4': lang.wednesday,
        '5': lang.thursday,
        '6': lang.friday
    };
    Highcharts.dateFormats = {
        'p': function (ts) {
            return Days[new Date(ts).getJalaliDay()]
        },
        'e': function (ts) {
            return new Date(ts).getJalaliDate()
        },
        'b': function (ts) {
            return (new Date(ts).getJalaliMonth()) + 1
        },
        'H': function (ts) {
            return new Date(ts).getHours()
        },
    };
    var initData = {
        chart: {
            type: 'spline'
        },
        title: {
            text: ''
        },
        xAxis: {
            type: 'datetime',
            dateTimeLabelFormats: {
                millisecond: '%p - %H:%M',
                second: '%p - %H:%M',
                minute: '%p - %H:%M',
                hour: '%p - %H:%M',
                day: '%p - %H:%M',
                week: '%p-%e',
                month: '%p-%e',
                year: '%p-%e',
            },
        },
        yAxis: {
            title: {
                text: null
            },
            min: 0
        },
        credits: {
            enabled: false
        },
        tooltip: {
            enabled: false,
        },
        plotOptions: {
            spline: {
                marker: {
                    enabled: false
                },
                enableMouseTracking: false
            }
        }
    };
    if (!tic) {
        initData.yAxis.tickPositioner = function () {
            if (this.dataMin == null) {
                return;
            }
            var positions = [],
                tick = (Math.floor(this.dataMin / 5) - 1) * 5,
                increment = 5;
            var i = 0;
            for (tick; tick - increment <= this.dataMax + 5; tick += increment) {
                if (tick >= 100) {
                    positions.push(100);
                }
                if (i % 2 == 0) {
                    positions.push(tick);
                }
                i++;
            }
            return positions;
        };
    }
    if (data) {
        initData['series'] = data
    }
    if (options && options.showLegend) {
        initData['legend'] = {
            enabled: options.showLegend,
            padding: 0,
            margin: 0
        };
    } else {
        initData['legend'] = {
            enabled: false
        };
    }
    if (options && options.inverted) {
        initData['yAxis']['reversed'] = options.inverted;
    }
    $(elem).highcharts(initData);
};

/**
 * this is used to convert server side player position to client side representation
 * @type {{MID: string, ATT: string, DEF: string, GK: string}}
 */
fc.POSITIONS = {MID: "MD", ATT: "ST", DEF: "DF", GK: "GK"};

/**
 * gets player special ability.
 *
 * @param data {object} data.position : has player position.
 * @returns {{key: string, name: string, value: *}[]} player special abilities list
 */
fc.getPlayerSpecialTalents = function (data) {
    var result = [];
    if (data.position == "DEF") {
        result = [{
            name: lang.speed,
            key: "speed",
            value: data && data["speed"],
            isSpecial: true
        },
            {
                name: lang.tackling,
                key: "tackling",
                value: data && data["tackling"],
                isSpecial: true
            },
            {
                name: lang.control,
                key: "control",
                value: data && data["control"],
                isSpecial: true
            },
            {
                name: lang.marking,
                key: "marking",
                value: data && data["marking"],
                isSpecial: true
            }];
    } else if (data.position == "MID") {
        result = [{
            name: lang.speed,
            key: "speed",
            value: data && data["speed"],
            isSpecial: true
        },
            {
                name: lang.curve,
                key: "curve",
                value: data && data["curve"],
                isSpecial: true
            },
            {
                name: lang.placekick,
                key: "placekick",
                value: data && data["placekick"],
                isSpecial: true
            },
            {
                name: lang.playmaking,
                key: "playmaking",
                value: data && data["playmaking"],
                isSpecial: true
            }];
    } else if (data.position == "ATT") {
        result = [{
            name: lang.speed,
            key: "speed",
            value: data && data["speed"],
            isSpecial: true
        },
            {
                name: lang.power,
                key: "power",
                value: data && data["power"],
                isSpecial: true
            },
            {
                name: lang.accuracy,
                key: "accuracy",
                value: data && data["accuracy"],
                isSpecial: true
            },
            {
                name: lang.placekick,
                key: "placekick",
                value: data && data["placekick"],
                isSpecial: true
            }];

    } else if (data.position == "GK") {
        result = [{
            name: lang.gktake,
            key: "gktake",
            value: data && data["gktake"],
            isSpecial: true
        },
            {
                name: lang.gkreflex,
                key: "gkreflex",
                value: data && data["gkreflex"],
                isSpecial: true
            },
            {
                name: lang.gkhandle,
                key: "gkhandle",
                value: data && data["gkhandle"],
                isSpecial: true
            },
            {
                name: lang.gkthrow,
                key: "gkthrow",
                value: data && data["gkthrow"],
                isSpecial: true
            }];

    }
    return result;
};
fc.colorDB = {
    gktake: "#335c1a",
    gkreflex: "#77191c",
    gkhandle: "#095555",
    gkthrow: "#9e4f0b",

    speed: "#335c1a",
    power: "#77191c",
    accuracy: "#095555",
    placekick: "#9e4f0b",

    curve: "#77191c",
    playmaking: "#9e4f0b",

    tackling: "#77191c",
    control: "#095555",
    marking: "#9e4f0b",
};

/**
 * gets player general abilities.
 *
 * @param data{object} data.position contains player position
 * @param notAll{bool} if show all general skills
 * @returns {{key: string, name: string, value: *}[]}
 */
fc.getPlayerGeneralTalents = function (data, notAll) {
    var res = [
        {   //should be first.!!!
            key: "teamwork",
            name: lang.teamwork,
            value: data && data["teamwork"]
        },
        {
            key: "pacc",
            name: lang.pass,
            value: data && data["pacc"]
        },
        {
            key: "dexterity",
            name: lang.dexterity,
            value: data && data["dexterity"]
        },
        {
            key: "stamina",
            name: lang.stamina,
            value: data && data["stamina"]
        },
        {
            key: "balance",
            name: lang.balance,
            value: data && data["balance"]
        },
        {
            key: "talent",
            name: lang.talent,
            value: data && data["talent"]
        }

    ];
    if (!notAll) {
        res = res.concat([{
            key: "confidence",
            name: lang.confidence,
            value: data && data["confidence"]
        },
            {
                key: "wfusage",
                name: lang.wfusage,
                value: data && data["wfusage"]
            },
            {
                key: "amenity",
                name: lang.amenity,
                value: data && data["amenity"]
            }]);
    }
    return res;
};
/**
 * use this to toggle between element of the same class
 *
 * @param elem jquery element.
 * @param callback callback function to call after select
 * @param className class to add to clicked element default is selected
 */
fc.toggleItems = function (elem, callback, className) {
    elem.click(function (e) {
        $(this).addClass(className || 'selected').siblings().removeClass(className || 'selected');
        if (callback) {
            callback.call(this, e);
        }
    });
};
fc.parseLegacyResponse = function (data) {
    if (data === null || data === undefined) {
        return data;
    }
    if (typeof data === 'string') {
        return JSON.parse(data);
    }
    return data;
};
fc.showServerPrompt = function (onlyError, obj) {
    obj = this.parseLegacyResponse(obj);
    if (onlyError && obj.status == 'success') {
        return;
    }
    if (obj.status == 'success' || obj.status == 'fail') {
        this.inform(obj);
    }
};
/**
 * calculates player power based on all abilities value.
 *
 * @param data userplayer info from server
 * @returns {number} calculated power.
 */
fc.calculatePlayerPower = function (data) {
    var power = 0;
    var special = this.getPlayerSpecialTalents(data);
    for (var i = 0; i < special.length; i++) {
        power += parseInt(special[i].value);
    }
    var general = this.getPlayerGeneralTalents(data, true);
    for (i = 0; i < general.length; i++) {
        if (general[i].key == "talent") {
            continue;
        }
        power += parseInt(general[i].value);
    }
    return power;
};
fc.getHumanTimeDiff = function (time1, servertime) {
    var diff = parseInt(time1) - parseInt(servertime);
    var sec = diff % 60;
    diff = diff / 60;
    if (diff <= 1) {
        return lang.second.replace(/\{0}/, Math.floor(sec));
    }
    var min = diff % 60;
    diff = diff / 60;
    if (diff <= 1) {
        return lang.minute.replace(/\{0}/, Math.floor(min));
    }
    var hour = diff % 24;
    diff = diff / 24;
    if (diff <= 1) {
        return lang.hour.replace(/\{0}/, Math.floor(hour));
    }
    var day = diff % 30;
    diff = diff / 30;
    if (diff <= 1) {
        return lang.day.replace(/\{0}/, Math.floor(day));
    }
    var month = diff % 12;
    diff = diff / 30;
    if (diff <= 1) {
        return lang.month.replace(/\{0}/, Math.floor(month));
    }
    return lang.year.replace(/\{0}/, Math.floor(diff));
};
fc.getCriticalValue = function (type, b) {
    switch (type) {
        case "Userstadium":
            return b['capacity'];
        case "Hospital":
            return b['preparation_recovery'];
        case "Managebuilding":
            return b['produce_coin_per_day'];
        case "Rnd":
            return b['generate_per_day'];
        case "Transferbuilding":
            return b['transfer_tax'];
        case "Trainingground":
            return b['train_time'];
        case "Transport":
            return b['satisfaction'];
        case "Youthacademy":
            return b['transfer_youth_player'];
        default :
            break;
    }
};
fc.isMobile = function (index) {
    var isMobile = {
        Android: function () {
            return /Android/i.test(navigator.userAgent);
        },
        BlackBerry: function () {
            return /BlackBerry/i.test(navigator.userAgent);
        },
        iOS: function () {
            return /iPhone|iPad|iPod/i.test(navigator.userAgent);
        },
        Windows: function () {
            return /IEMobile/i.test(navigator.userAgent);
        },
        any: function () {
            return (isMobile.Android() || isMobile.BlackBerry() || isMobile.iOS() || isMobile.Windows());
        }
    };
    return isMobile[index || 'any']();
};
fc.convertToTimeStamp = function (input) {
    if (input.indexOf('/') == -1) {
        return input;
    }
    var persian = {'۰': 0, '۱': 1, '۲': 2, '۳': 3, '۴': 4, '۵': 5, '۶': 6, '۷': 7, '۸': 8, '۹': 9};
    console.log(input);
    var list = input.match(/[۰۱۲۳۴۵۶۷۸۹]/g);
    if (list != null && list.length != 0) {
        for (var i = 0; i < list.length; i++)
            input = input.replace(list[i], persian[list[i]]);
    }
    var parts = input.split('/');
    var temp = JalaliDate.jalaliToGregorian(parts[0], parts[1], parts[2]);
    var d = new Date(temp[0], temp[1] - 1, temp[2], 0, 0, 0, 0);
    return Math.round(d.getTime() / 1000);
};
fc.convertFromTimeStamp = function (input) {
    var d = new Date(parseInt(input) * 1000);
    return d.getJalaliFullYear() + '/' + (d.getJalaliMonth() + 1) + '/' + d.getJalaliDate();
};
fc.showLiveMatches = function (elem, arr) {
    var live = [];
    for (var i in arr) {
        live.push({
            home: {Img: '...', Name: arr[i]['Home']['User']['teamname']},
            guest: {Img: '...', Name: arr[i]['Away']['User']['teamname']},
            match: {state: parseInt(arr[i]['Match']['state']), start: arr[i]['Match']['matchtime']}
        });
    }
    fc.smallLiveMatches.call(elem, live);
};
fc.initParsleyForm = function (elem, notAjax, position) {
    console.log(notAjax);
    if (!notAjax) {
        elem.submit(function (e) {
            e.preventDefault();
        });
    }
    elem.find('.btn-ok.ladda-button').ladda();

    return elem.parsley({
        //errorClass: 'has-er',
        errorsWrapper: '<span class="parsley-errors-list"></span>',
        errorTemplate: '<span></span>',
        //classHandler: function (ParsleyField) {
        //  return ParsleyField.$element.parent();
        //},
        errorsContainer: function (ParsleyField) {
            return ParsleyField.$element.siblings('.error-sign').find('.validation-mes');
        }
    }).subscribe('parsley:form:validate', function (a) {
        a.$element.find('.btn-ok.ladda-button').ladda('start');
    }).subscribe('parsley:form:error', function (a) {
        a.$element.find('.btn-ok.ladda-button').ladda('stop');
    }).subscribe('parsley:field:validated', function (a) {
        if (a.$element.hasClass('parsley-error')) {
            var oldContent = '';
            var mes = a.$element.siblings('.error-sign').find('.validation-mes');
            var content = mes.html();
            if (a.$element.tooltip("instance")) {
                oldContent = a.$element.tooltip('option', 'content');
            }
            if (content != oldContent) {
                if (a.$element.tooltip("instance")) {
                    a.$element.tooltip("destroy");
                }
                a.$element.on('mouseleave', function (event) {
                    event.stopImmediatePropagation();
                }).tooltip({
                    content: content,
                    items: "input",
                    show: false,
                    hide: false,
                    position: position || {my: "right", at: "left-5"}
                }).tooltip("open");
            }
        } else if (a.$element.parent().hasClass('parsley-error')) {
            console.log("Salam");
            oldContent = '';
            mes = a.$element.siblings('.error-sign').find('.validation-mes');
            content = mes.html();
            if (a.$element.parent().tooltip("instance")) {
                oldContent = a.$element.parent().tooltip('option', 'content');
            }
            if (content != oldContent) {
                if (a.$element.parent().tooltip("instance")) {
                    a.$element.parent().tooltip("destroy");
                }
                a.$element.parent().on('mouseleave', function (event) {
                    event.stopImmediatePropagation();
                }).tooltip({
                    content: content,
                    items: "label",
                    show: false,
                    hide: false,
                    position: position || {my: "right", at: "left-5"}
                }).tooltip("open");
            }
        } else {
            if (a.$element.tooltip("instance")) {
                a.$element.tooltip("destroy");
            }
            if (a.$element.parent().tooltip("instance")) {
                a.$element.parent().tooltip("destroy");
            }
        }
    });

};

fc.getHumanNumber = function (num) {
    var res;
    if (num > -10000 && num < 10000) {
        return num;
    } else if ((num >= 10000 && num < 1000000) || (num <= -10000 && num > -1000000)) {
        res = Math.round(num / 1000 * 10) / 10 + 'K';
    } else if (num >= 1000000 || num <= -1000000) {
        res = Math.round(num / 1000000 * 10) / 10 + 'M';
    }
    return res;
};

fc.animateNumberChange = function (elem, start, end) {
    var diff = end - start;
    var div = Math.pow(10, Math.floor(Math.log10(Math.abs(diff)))) * (diff > 0 ? 1 : -1);
    var increase = div;
    var mod = diff % div;
    var inter = setInterval(function () {
        if (start + mod != end) {
            start += increase;
            elem.html(fc.getHumanNumber(start));
        } else {
            start += (mod);
            elem.html(fc.getHumanNumber(start));
            clearInterval(inter);
        }
    }, 200);
};
fc.animateIncrease = function (amount, options) {
    options = $.extend({
        type: 'coin'
    }, options || {});
    var elem = $('#incAnimation' + options.type);
    var right = $('#nameDiv').width();
    if (options.type == 'coin') {
        elem.css('right', right + 30);
    } else if (options.type == 'Diamond') {
        elem.css('right', right + 130);
    } else if (options.type == 'randd') {
        elem.css('right', right + 200);
    }
    var coinTemplate = '<div class="{icon-class} icon-cur {icon-number}"></div>';
    var op = amount > 0 ? '+' : '-';
    elem.find('.amount').html(Math.abs(amount) + op);
    var content = '';
    for (var i = 1; i <= 5; i++) {
        content += coinTemplate.replace(/\{icon-class}/gi, options.type + '-icon').replace(/\{icon-number}/gi, 'num-' + i);
    }
    elem.find('.icons').html(content);
    if (amount > 0) {
        elem.addClass('money-inc-animaiton');
    } else {
        elem.addClass('money-dec-animaiton');
    }
    elem.one("animationend", function () {
        $(this).find('icon-cur').remove();
        $(this).removeClass('money-inc-animaiton');
        $(this).removeClass('money-dec-animaiton');
    });
};
fc.formToObject = function ($form) {
    var object;
    object = {};
    $.each($form.serializeArray(), function () {
        if (object[this.name]) {
            if (!object[this.name].push) {
                object[this.name] = [object[this.name]];
            }
            return object[this.name].push(this.value || '');
        } else {
            return object[this.name] = this.value || '';
        }
    });
    return object;
};
fc.getBuildingByLevel = function (name, level) {
    var pre = fc.address + 'img/template/building/';
    switch (name) {
        case "Transport":
            level = 'CBA'.indexOf(level) + 1;
            return pre + "Terminal/" + level + ".png";
        case "Hospital":
            level = 'CBA'.indexOf(level) + 1;
            return pre + "Hospital/" + level + ".png";
        case "Managebuilding":
            level = 'CBA'.indexOf(level) + 1;
            return pre + "Manager/" + level + ".png";
        case "Rnd":
            level = 'CBA'.indexOf(level) + 1;
            return pre + "R&D/" + level + ".png";
        case "Transferbuilding":
            level = 'CBA'.indexOf(level) + 1;
            return pre + "Transfer/" + level + ".png";
        case "TrainingGround":
        case "Trainingground":
            level = 'CBA'.indexOf(level) + 1;
            return pre + "Exercise/" + level + ".png";
        case "Stadium":
        case "Userstadium":
            level = 'GFEDCBA'.indexOf(level) + 1;
            return pre + "Stadium/" + level + ".png";
        case "Youthacademy":
            level = 'CBA'.indexOf(level) + 1;
            return pre + "Youth/" + level + ".png";
        case "Dressing":
            level = 'DCBA'.indexOf(level) + 1;
            return pre + "StadiumAssets/recovery/" + level + ".png";
        case "Museum":
            level = 'DCBA'.indexOf(level) + 1;
            return pre + "StadiumAssets/museum/" + level + ".png";
        case "Parking":
            level = 'DCBA'.indexOf(level) + 1;
            return pre + "StadiumAssets/Parking/" + level + ".png";
        case "Restaurant":
            level = 'DCBA'.indexOf(level) + 1;
            return pre + "StadiumAssets/Food/" + level + ".png";
        case "Seat":
            level = 'DCBA'.indexOf(level) + 1;
            return pre + "StadiumAssets/Seats/" + level + ".png";
        case "Scoreboard":
            level = 'DCBA'.indexOf(level) + 1;
            return pre + "StadiumAssets/Lights/" + level + ".png";
        case "Pitchgrass":
            level = 'DCBA'.indexOf(level) + 1;
            return pre + "StadiumAssets/Grass/" + level + ".png";
        default :
            console.error(name + ' not found');
    }
};
fc.getStaffByLevel = function (type, level) {
    level = 'GFEDCBA'.indexOf(level) + 1;
    return fc.address + 'img/template/staff/' + type + '/' + level + '.png';
};
fc.getTeamLogo = function (user) {
    if (!user) {
        user = fc.response['userInfo']['User'];
    }
    if (user['hasphoto'] && user['hasphoto'] != "0") {
        return fc.address + 'img/logo/' + fc.response['userInfo']['dbName'] + '/teamlogo/' + user['id'] + '.png?' + user['hasphoto'];
    }
    return fc.address + 'img/logo/' + fc.response['userInfo']['dbName'] + '/teamlogo/' + user['id'] + '.png';
};
fc.getPlayerFace = function (player) {
    if (player['hasphoto'] && player['hasphoto'] != "0") {
        return fc.address + 'img/logo/' + fc.response['userInfo']['dbName'] + '/playerlogo/' + player['team_id'] + '/' + player['id'] + '.png?' + player['hasphoto'];
    }
    return fc.address + 'img/logo/' + fc.response['userInfo']['dbName'] + '/playerlogo/' + player['team_id'] + '/' + player['id'] + '.png';
};
fc.getHumanTime = function (input) {
    var d = new Date(parseInt(input) * 1000);
    return fc.convertFromTimeStamp(input) + ' ساعت ' + d.getHours() + ':' + d.getMinutes();
};
fc.beautyPrice = function (price) {
    var res = '';
    while (price >= 1000) {
        var temp = (price % 1000) + '';
        while (temp.length < 3) {
            temp = '0' + temp;
        }
        res = ',' + temp + res;
        price = Math.floor(price / 1000);
    }
    res = price + res;
    return res;
};
fc.whoIsWinner = function (match) {
    if (match.state != "2") {
        return null;
    }
    if (match['goalshome'] > match['goalsaway'] || match['penaltieshome'] > match['penaltiesaway']) {
        return 'Home';
    }
    if (match['goalshome'] < match['goalsaway'] || match['penaltieshome'] < match['penaltiesaway']) {
        return 'Away';
    }
    return 'Draw';
};
fc.getMatchState = function (match, servertime) {
    servertime = servertime || (new Date()).getTime() / 1000;

    if (match.state == "2") {
        return 2;
    }
    if (match.state == "0") {
        return 0;
    }
    if (match.state == "1") {
        if (match.matchtime <= servertime) {
            return 1;
        } else {
            return 0;
        }
    }
};

fc.gotoSMF = function (user, pass) {
    $.ajax({
        url: fc.address + 'fa/forum/index.php?action=login2;',
        Method: 'POST',
        data: 'user=fanaei.ahmad@gmail.com&passwrd=12345'
    });
};

fc.createCookie = function (name, value, days) {
    if (days) {
        var date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        var expires = "; expires=" + date.toGMTString();
    } else var expires = "";
    document.cookie = name + "=" + JSON.stringify(value) + expires + "; path=/";
};

fc.readCookie = function (name) {
    var nameEQ = name + "=";
    var ca = document.cookie.split(';');
    for (var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == ' ') c = c.substring(1, c.length);
        if (c.indexOf(nameEQ) == 0) return JSON.parse(c.substring(nameEQ.length, c.length));
    }
    return {};
};

fc.eraseCookie = function (name) {
    this.createCookie(name, "", -1);
};
fc.setTimeoutInWorker = function (callback, time) {
    if (!this.worker) {
        this.worker = new Worker(this.address + "js/component/backgroundInterval.js");
        this.worker.onmessage = function (e) {
            if (this.workerCallbacks[e.data]) {
                this.workerCallbacks[e.data]();
                delete this.workerCallbacks[e.data];
            }
        }.bind(this);
    }
    if (!this.workerCallbacks) {
        this.workerCallbacks = {};
    }
    var id = (new Date().getTime()) + callback.name;
    this.workerCallbacks[id] = callback;
    this.worker.postMessage(['timeout', id, time]);
};
