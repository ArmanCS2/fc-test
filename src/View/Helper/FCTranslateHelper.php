<?php
declare(strict_types=1);

namespace App\View\Helper;

use Cake\View\Helper;

class FCTranslateHelper extends Helper
{

    private function serializeOutput($result,$arr){
        foreach($arr as $item){
            $result = $result + $this->$item();
        }
        $result = $result + $this->layout();
        return "\n<script>\n var lang =" . json_encode($result) . "; \n</script>\n";
    }
    public function layoutTranslate(){
        $result = $this->layout();
        return "\n<script>\n var lang =" . json_encode($result) . "; \n</script>\n";
    }
    public function bank($arr=[]){

        $translations = array(
            'remove'=>__('remove'),// حذف
            'num'=>__('num'),//ردیف
            'cardNum'=>__('cardNum'),//شماره کارت
            'refrenceNum'=>__('refrenceNum'),//شماره ارجاع
            'paymentMehtod'=>__('paymentMehtod'),//نحوه پرداخت
            'state'=>__('state'),//وضعیت
            'online'=>__('online'),//آنلاین
            'card2card'=>__('card2card'),//کارت به کارت
            'bankFish'=>__('bankFish'),//فیش بانکی
            'phonePayment'=>__('phonePayment'),//تلفن همراه
            'waiting'=>__('waiting'),//در حال انتظار
            'accepted'=>__('accepted'),//پذیرفته شده
            'noPayment'=>__('noPayment'),//در این بازه پرداختی نداشته اید.
        );

        return $this->serializeOutput($translations,$arr);
    }

    public function building($arr=[]){

        $translations = array(
            'stadiumAbility1'=>__('stadiumAbility1'),// حداکثر ظرفیت {0} نفر
            'stadiumAbility2'=>__('stadiumAbility2'),//بلیط {0} سکه ای
            'hospitalAbility1'=>__('hospitalAbility1'),// افزایش سرعت بهبود {0}%
            'hospitalAbility2'=>__('hospitalAbility2'),//افزایش سرعت آماده سازی {0}%
            'manageAbility1'=>__('manageAbility1'),//افزایش شهرت {0} واحد
            'manageAbility2'=>__('manageAbility2'),//تولید {0} سکه در روز
            'rndAbility1'=>__('rndAbility1'),//ظرفیت {0} واحد
            'rndAbility2'=>__('rndAbility2'),//تولید {0} واحد در روز
            'transAbility1'=>__('transAbility1'),//کاهش مالیات فروش {0}%
            'trainAbility1'=>__('trainAbility1'),//{0} دقیقه تمرین در روز
            'transportAbility1'=>__('transportAbility1'),//افزایش خشنودی هواداران {0}%
            'transportAbility2'=>__('transportAbility2'),//ظرفیت {0} نفر
            'academyAbility'=>__('academyAbility'),//انتقال {0} بازیکن جوان در هر فصل
            'dressingAbility'=>__('dressingAbility'),//افزایش آمادگی بازیکن {0}%
            'museumAbility'=>__('museumAbility'),//افزایش درآمد {0} سکه
            'parkingAbility1'=>__('parkingAbility1'),//افزایش درآمد {0} سکه
            'parkingAbility2'=>__('parkingAbility2'),//ظرفیت {0} نفر
            'restaurantAbility1'=>__('restaurantAbility1'),//افزایش درآمد {0} سکه
            'seatAbility'=>__('seatAbility'),//افزایش ظرفیت {0} نفر
            'boardAbility'=>__('boardAbility'),//افزایش میدان دید بازیکنان {0}%
            'pitchAbility'=>__('pitchAbility'),// کاهش احتمال مصدومیت {0}%
            'nothing'=>__('nothing'),//هیچ
            'buildingUpgradePopupBody'=>__('buildingUpgradePopupBody'),//ارتقا به سطح {0} ساختمان {1} برای شما {2} هزینه دارد. <br>قیمت خرید شامل هزینه نگهداری دوره اول میباشد.<br>مانده هزینه نگهداری سطح قبل توسط سیستم بازگردانده خواهد شد.
            'buildingUpgradePopupHeader'=>__('buildingUpgradePopupHeader'),//ارتقا ساختمان {0}
            'maintenance'=>__('maintenance'),//نگهداری
            'currentCapacity'=>__('currentCapacity'),//ظرفیت فعلی
            'stadiumGeneralInfo'=>__('stadiumGeneralInfo'),//درآمد اصلی شما از بازی ها از فروش بلیط استادیوم به هوادارانتان است.
            'hospitalGeneralInfo'=>__('hospitalGeneralInfo'),//درمانگاه امکان درمان بازیکنان مصدوم شده در زمین بازی را به شما می دهد .
            'manageGeneralInfo'=>__('manageGeneralInfo'),//یکی از منابع اصلی درآمدزایی برای شما است.
            'rndGeneralInfo'=>__('rndGeneralInfo'),//کار این ساختمان مدیریت و تولید امتیازات R&D که برای ارتقاء ساختمان های بازی استفاده می گردد.
            'transferGeneralInfo'=>__('transferGeneralInfo'),//با کمک این ساختمان می توانید بازیکنانتان را به فروش بگذارید و یا بازیکنان جدید خریداری کنید.
            'trainingGeneralInfo'=>__('trainingGeneralInfo'),//با ارتقا سطح زمین تمرین، بازیکنانتان را در هر روز زمان بیشتری تمرین دهید.
            'transportGeneralInfo'=>__('transportGeneralInfo'),//با ارتقای این ساختمان به ازای انتقال هر هوادار، 1 سکه دریافت خواهید کرد.
            'academyGeneralInfo'=>__('academyGeneralInfo'),//با داشتن باشگاه جوانان می توانید استعدادهای جوان برای آینده ی تیمتان پیدا کرده و پرورش دهید.
            'dressingGeneralInfo'=>__('dressingGeneralInfo'),//ارتقاء این ساختمان باعث می شود بین دو نیمه درصد بیشتری از آمادگی بازیکنان بازگردد.
            'museumGeneralInfo'=>__('museumGeneralInfo'),//ارتقاء این ساختمان درآمد دریافتی شما را افزایش می دهد.
            'parkingGeneralInfo'=>__('parkingGeneralInfo'),//ارتقاء این ساختمان درآمد دریافتی شما را افزایش می دهد.
            'restaurantGeneralInfo'=>__('restaurantGeneralInfo'),//ارتقاء این ساختمان علاوه بر ایجاد منبع درآمد برای شما، خشنودی هواداران را افزایش می دهد.
            'seatGeneralInfo'=>__('seatGeneralInfo'),//ظرفیت استادیوم با ارتقاء سکوها افزایش می یابد.
            'scoreBoardGeneralInfo'=>__('scoreBoardGeneralInfo'),//این تجهیزات تاثیر مستقیمی روی میدان دید بازیکنان در مسابقات برگزار شده در شب دارد.
            'pitchGeneralInfo'=>__('pitchGeneralInfo'),//زمین چمن احتمال مصدومیت در میدان استادیوم را کاهش می دهد.
            'position'=>__('position'),//موقعیت
            'upgrade'=>__('upgrade'),//ارتقا
            'downgrade'=>__('downgrade'),//تنزل
            'bought'=>__('bought'),//خریداری شده.
            'toPayment'=>__('toPayment'),//تا پرداخت
            'youthPlayerTransfer'=>__('youthPlayerTransfer'),//انتقال بازیکن جوان
            'airplaneBuilding'=>__('airplaneBuilding'),//هواپیما
            'terminalBuilding'=>__('terminalBuilding'),//ترمینال
            'hospitalBuilding'=>__('hospitalBuilding'),//بیمارستان
            'manageBuilding'=>__('manageBuilding'),//مدیریت
            'researchBuilding'=>__('researchBuilding'),//تحقیق و توسعه
            'transferBuilding'=>__('transferBuilding'),//انتقالات
            'stadiumBuilding'=>__('stadiumBuilding'),//استادیوم
            'trainingBuilding'=>__('trainingBuilding'),//تمرین
            'youthBuilding'=>__('youthBuilding'),//آکادمی جوانان
            'bankBuilding'=>__('bankBuilding'),//بانک

        );

        return $this->serializeOutput($translations,$arr);
    }
    public function finance($arr=[]){

        $translations = array(
            'charge'=>__('charge'), //هزینه
            'income'=>__('income'), //درآمد
            'transfer_player'=>__('transfer_player'), //انتقال بازیکن
            'maintenance_building'=>__('maintenance_building'), //نگهداری ساختمان
            'salary_staff'=>__('salary_staff'), //حقوق کارمند
            'employ_staff'=>__('employ_staff'), //استخدام کارمند
            'buy_building'=>__('buy_building'), //خرید ساختمان
            'refund_building'=>__('refund_building'), //خرید ساختمان
            'buy_diamond'=>__('buy_diamond'), //خرید الماس
            'salary_player'=>__('salary_player'), //حقوق بازیکنان
            'convert_diamond'=>__('convert_diamond'), //تبدیل الماس
            'weekly_winner'=>__('weekly_winner'), //برنده هفتگی
            'stadium_income'=>__('stadium_income'), //درآمد استادیوم
            'buy_extra_train_time'=>__('buy_extra_train_time'), //خرید زمان تمرین
            'managment_income'=>__('managment_income'), //درآمد مدیریت
            'sponsor_reward'=>__('sponsor_reward'), //جایزه اسپانسر
            'heal_player'=>__('heal_player'), //درمان بازیکن
            'put_player_in_market'=>__('put_player_in_market'), //فروش بازیکن
            'noTransactionInRange'=>__('noTransactionInRange'), //هیچ گزارشی در این تاریخ وجود ندارد
        );

        return $this->serializeOutput($translations,$arr);
    }
    //('.*'):(.*),
    //$1=>__($1), // $2
    public function gameDetail($arr=[]){

        $translations = array(
            'league'=>__('league'), // لیگ
            'knockout'=>__('knockout'), // حذفی
            'friendly'=>__('friendly'), // دوستانه
            'sunny'=>__('sunny'), //  آفتابی
            'rainy'=>__('rainy'), //  بارانی
            'snowy'=>__('snowy'), //  برفی
            'cloudy'=>__('cloudy'), //  ابری
            'live'=>__('live'), //  گزارش زنده
            'recorded'=>__('recorded'), //  گزارش ضبط شده
            'stadiumState'=>__('stadiumState'), //  وضعیت استادیوم
            'tactic'=>__('tactic'), //  تاکتیک
            'playerList'=>__('playerList'), //  لیست بازیکنان
            'gameStatic'=>__('gameStatic'), //  جزییات بازی
            'ballKeep'=>__('ballKeep'), //  حفظ توپ {0} درصد


        );

        return $this->serializeOutput($translations,$arr);
    }
    public function layout(){

        $translations = array(
            'date'=>__('date'),//تاریخ
            'more'=>__('more'),//بیشتر...
            'nothingFound'=>__('nothingFound'),//موردی پیدا نشد
            'price'=>__('price'),//مبلغ
            'increaseResearch'=>__('increaseResearch'), // افزایش تحقیقات
            'increaseResearchBody'=>__('increaseResearchBody'), // امتیاز R&D برای ارتقا ساختمان ها استفاده می شود.
            'noMessage'=>__('noMessage'), // هیچ پیامی نداری
            'weeklyRanking'=>__('weeklyRanking'), //  'رتبه های برتر هفتگی'
            'totalRanking'=>__('totalRanking'), //  رتبه های برتر کل
            'newPass'=>__('newPass'), //  رمز عبور جدید
            'newPassBody'=>__('newPassBody'), //  برای امنیت بیشتر لازم است رمز عبور برای خود انتخاب کنید.
            'password'=>__('password'), //  رمز عبور
            'passwordHint'=>__('passwordHint'), //  باید رمز جدید را وارد کنید.
            'passwordRepeat'=>__('passwordRepeat'), //  تکرار رمز عبور
            'passwordRepeatReq'=>__('passwordRepeatReq'), //  باید تکرار رمز جدید را وارد کنید.
            'passwordRepeatSame'=>__('passwordRepeatSame'), //  باید مثل رمز جدید باشد.
            'coin'=>__('coin'),//سکه
            'rnd'=>__('rnd'),//سکه
            'diamond'=>__('diamond'), //الماس
            'buy'=>__('buy'),//خرید
            'alert'=>__('alert'),//توجه
            'notEnoughResource'=>__('notEnoughResource'),//{0} کافی ندارید، آیا میخواهید همین الان افزایش دهید؟
            'cancel'=>__('cancel'),//بیخیال
            'ok'=>__('ok'),//باشه
            'error'=>__('error'),//خطا
            'saturday'=>__('saturday'),//شنبه
            'sunday'=>__('sunday'),//یکشنبه
            'monday'=>__('monday'),//دو شنبه
            'tuesday'=>__('tuesday'),//سه شنبه
            'wednesday'=>__('wednesday'),//چهار شنبه
            'thursday'=>__('thursday'),//پنج شنبه
            'friday'=>__('friday'),//جمعه
            'speed'=>__('speed'), // سرعت
            'tackling'=>__('tackling'), // تکل زنی
            'control'=>__('control'), // کنترل توپ
            'marking'=>__('marking'), // یارگیری
            'curve'=>__('curve'), // دریبل
            'placekick'=>__('placekick'), // کاشته زنی
            'playmaking'=>__('playmaking'), // بازیسازی
            'power'=>__('power'), // شوت زنی
            'accuracy'=>__('accuracy'), // گلزنی
            'gktake'=>__('gktake'), // توپ گیری
            'gkreflex'=>__('gkreflex'), // واکنش
            'gkhandle'=>__('gkhandle'), // پرش
            'gkthrow'=>__('gkthrow'), // قدرت پرتاب
            'teamwork'=>__('teamwork'), // کار تیمی
            'pass'=>__('pass'), // پاس
            'dexterity'=>__('dexterity'), // چالاکی
            'stamina'=>__('stamina'), // استقامت
            'balance'=>__('balance'), // تعادل
            'talent'=>__('talent'), // استعداد
            'confidence'=>__('confidence'), // روحیه
            'wfusage'=>__('wfusage'), // پای ضعیف
            'amenity'=>__('amenity'), // اخلاق
            'second'=>__('second'), // {0} ثانیه
            'minute'=>__('minute'), // {0} دقیقه
            'hour'=>__('hour'), // {0} ساعت
            'day'=>__('day'), // {0} روز
            'month'=>__('month'), // {0} ماه
            'year'=>__('year'), // {0} سال
            'forgotPass'=>__('forgotPass'), // فراموشی رمز عبور
            'forgotPassBody'=>__('forgotPassBody'), // برای دریافت رمز عبور جدید باید آدرس ایمیل خود را وارد نمایید.
            'email'=>__('email'), // ایمیل
            'emailReq'=>__('emailReq'), // باید حتما ایمیل را وارد کنید.
            'emailFormat'=>__('emailFormat'), // فرمت صحیح نیست
            'emailavailable'=>__('emailavailable'), // این کاربر وجود ندارد.
            'prevLabel'=>__('prevLabel'), //قبلی
            'nextLabel'=>__('nextLabel'), //بعدی
            'doneLabel'=>__('doneLabel'), //پایان
            'skipLabel'=>__('skipLabel'), //بیخیال
            'score'=>__('score'), //امتیاز
            'newName'=>__('newName'), //نام جدید
            'newNameReq'=>__('newNameReq'), //باید حتما نام را وارد کنید.
            'newNameLen'=>__('newNameLen'), //تعداد حروف باید بین 3 تا 25 باشد.
            'designFace'=>__('designFace'), //تغییر چهره
            'secondUntilGame'=>__('second'), // {0} ثانیه تا بازی
            'minuteUntilGame'=>__('minute'), // {0} دقیقه تا بازی
            'hourUntilGame'=>__('hour'), // {0} ساعت تا بازی
        );

        return $translations;
    }

    public function manager($arr=[]){

        $translations = array(
            'contractFinish'=>__('contractFinish'), // مهلت قرارداد تیم با اسپانسر "{0}" تمام شده است.
            'contractRenew'=>__('contractRenew'), // برای تمدید قرارداد به صفحه قراردادها برو.
            'unknown'=>__('unknown'), // نامشخص
            'state'=>__('state'), //  وضعیت
            'home'=>__('home'), //  تیم میزبان
            'away'=>__('away'), //  تیم میهمان
            'requestTime'=>__('requestTime'), //  زمان درخواست
            'MatchTime'=>__('MatchTime'), //  زمان بازی
            'approved'=>__('approved'), //  تایید شده.
            'rejected'=>__('rejected'), //  لغو شده.
            'waiting'=>__('waiting'), //  منتظر تایید
            'ballKeep'=>__('ballKeep'), //  حفظ توپ {0} درصد
            'awayMatches'=>__('awayMatches'), //  بازی های رفت
            'homeMatches'=>__('homeMatches'), //  بازی های برگشت
            'leagueTab'=>__('leagueTab'), //  جدول و بازیهای لیگ {0}
            'trainingly'=>__('trainingly'), //  تمرینی
            'knockout'=>__('knockoutTableManagement'), //  جدول جام حذفی
            'friendly'=>__('friendlyTableManagement'), //  دوستانه
            'noKnockout'=>__('noKnockout'), //  فعلا جام حذفی نداری.
            'leagueGroup'=>__('leagueGroup'), // دسته
            'fanNumber'=>__('fanNumber'), //  تعداد هوادار
            'fanHappines'=>__('fanHappines'), //  خشنودی هواداران
            'noNewAnnouncment'=>__('noNewAnnouncment'), //  اطلاعیه جدیدی ندارید.
            'lastLeagueWinner'=>__('lastLeagueWinner'), //  برنده لیگ دور قبل
        );

        return $this->serializeOutput($translations,$arr);
    }

    public function message($arr=[]){

        $translations = array(
            'newMessage'=>__('newMessage'), // پیام جدید
            'recivedMessage'=>__('recivedMessage'), //پیام های دریافتی
            'sentMessage'=>__('sentMessage'), // پیام های ارسالی
            'supportMessage'=>__('supportMessage'), //  پیام های پشتیبانی
            'sender'=>__('sender'), //  فرستنده
            'state'=>__('state'), //  'وضعیت'
            'reciver'=>__('reciver'), //  گیرنده
            'newTicket'=>__('newTicket'), //  تیکت جدید
            'category'=>__('category'),
            'otherProblem'=>__('otherProblem'),
            'paymentProblem'=>__('paymentProblem'),
            'penaltyProblem'=>__('penaltyProblem'),
            'helpProblem'=>__('helpProblem'),
            'manager'=>__('manager'), //  مدیریت
            'subject'=>__('subject'), //  موضوع
            'messageBody'=>__('messageBody'), //  متن پیام
            'time'=>__('time'), //  زمان
        );

        return $this->serializeOutput($translations,$arr);
    }

    public function playerProfile($arr=[]){

        $translations = array(
            'noTransferHistory'=>__('noTransferHistory'), // سابقه خرید و فروشی برای این بازیکن ثبت نشده است.
            'fromTeam'=>__('fromTeam'), //از تیم
            'toTeam'=>__('toTeam'), //به تیم
        );

        return $this->serializeOutput($translations,$arr);
    }
    public function ranking($arr=[]){

        $translations = array(
            'weeklyScore'=>__('weeklyScore'), // امتیاز هفتگی
            'totalScore'=>__('totalScore'), //امتیاز کلی
            'noScoreYet'=>__('noScoreYet'), //هنوز امتیازی ثبت نشده است.
            'totalRanking'=>__('totalRanking'), //رتبه کلی
            'weeklyRanking'=>__('weeklyRanking'), //رتبه هفته
        );

        return $this->serializeOutput($translations,$arr);
    }
    public function report($arr=[]){

        $translations = array(
            'substitue'=>__('substitue'), // تعویض {0}
            'matchStop'=>__('matchStop'), //در توقف بازی
            'inGame'=>__('inGame'), //در هنگام بازی
            'subtitueBody'=>__('subtitueBody'), //بازیکنی که میخواهید تعویض شود، درگ کنید و در جای مناسب بیاندازید.
            'tactic'=>__('tactic'), //تاکتیک
            'formation'=>__('formation'), //چینش
            'custom'=>__('custom'), //سفارشی
            'liveMatch'=>__('liveMatch'), //بازی زنده
            'gameStartIn'=>__('gameStartIn'), //بازی تا {0} دیگر آغاز میشود.
            'longTimeRemaining'=>__('longTimeRemaining'), //زمان زیادی تا شروع بازی باقی است.
            'statsScore'=>__('statsScore'), //نتیجه مسابقه
            'statsFoul'=>__('statsFoul'), //خطا
            'statsoffside'=>__('statsoffside'), //آفساید
            'statsCorner'=>__('statsCorner'), //کرنر
            'statsYellowCard'=>__('statsYellowCard'), //کارت زرد
            'statsRedCard'=>__('statsRedCard'), //کارت قرمز
            'statsGoalKick'=>__('statsGoalKick'), //ضربه دروازه
            'statsSubs'=>__('statsSubs'), //تعویض
            'statsOut'=>__('statsOut'), //اوت
            'gameReoprt'=>__('gameReoprt'), // گزارش بازی!
            'gameFinish'=>__('gameFinish'), // پایان بازی
            'substitueMessage'=>__('substitueMessage'), // {0} با {1} تعویض شد
            'redCardMessage'=>__('redCardMessage'), //کارت قرمز برای {0}
            'yellowCardMessage'=>__('yellowCardMessage'), //کارت زرد برای {0}
            'outMessage'=>__('outMessage'), //پرتاب اوت برای تیم {0}
            'inOurPenaltyArea'=>__('inOurPenaltyArea'), //در محوطه خودی
            'inOurGround'=>__('inOurGround'), //در نیمه خودی
            'inTheirGround'=>__('inTheirGround'), //در نیمه حریف
            'freeKickPosition'=>__('freeKickPosition'), //پشت محوطه جریمه
            'foulMessage'=>__('foulMessage'), //خطا {0} برای تیم {1}
            'offsideMessage'=>__('offsideMessage'), //آفساید برای تیم {0}
            'cornerMessage'=>__('cornerMessage'), //کرنر از {0} برای تیم {1}
            'goalKickMessage'=>__('goalKickMessage'), //ضربه دروازه برای تیم {0}
            'penaltyMessage'=>__('penaltyMessage'), //پنالتی برای تیم {0}
            'goalMessage'=>__('goalMessage'), //گل توسط {0}
            'dangerSituation'=>__('dangerSituation'), //موقعیت خطرناک
            'start'=>__('start'), //شروع
            'halfTime'=>__('halfTime'), //نیمه
            'fullTime'=>__('fullTime'), //نیمه
            'firstAddedTime'=>__('firstAddedTime'), //وقت اضافه اول
        );

        return $this->serializeOutput($translations,$arr);
    }
    public function result($arr=[]){

        $translations = array(
            'noGamesFound'=>__('noGamesFound'), // هیچ مسابقه ای پیدا نشد.
            'MatchType'=>__('MatchType'), //نوع مسابقه
            'home'=>__('home'), //تیم میزبان
            'away'=>__('away'), //تیم میهمان
            'weather'=>__('weather'), //آب و هوا
            'matchTime'=>__('matchTime'), //ساعت مسابقه
            'leagueTable'=>__('leagueTable'), //جدول لیگ
            'friendlyTable'=>__('friendlyTable'), //جدول دوستانه
            'knockoutTable'=>__('knockoutTable'), //جدول حذفی
            'notStarted'=>__('notStarted'), //برگزار نشده
            'seasonNum'=>__('seasonNum'), //فصل {0}
        );

        return $this->serializeOutput($translations,$arr);
    }
    public function setting($arr=[]){

        $translations = array(
            'personalInfo'=>__('personalInfo'), // اطلاعات شخصی
            'securitySettings'=>__('securitySettings'), //تنظیمات امنیتی
            'logoDesign'=>__('logoDesign'), //طراحی لوگو
            'logoClose'=>__('logoClose'), //جلوتر بیاد
            'logoBack'=>__('logoBack'), //عقبتر بره
            'remove'=>__('remove'), //حذف بشه
            'mirrorLogo'=>__('mirrorLogo'), //آینه بشه
            'changeTeamName'=>__('changeTeamName'), //تغییر نام تیم
            'changeTeamnameBody'=>__('changeTeamnameBody'), //نام جدید برای تیم خود انتخاب کنید.
        );

        return $this->serializeOutput($translations,$arr);
    }
    public function sponsor($arr=[]){

        $translations = array(
            'signature'=>__('signature'), // امضا
            'withSigningContract'=>__('withSigningContract'), //با امضای این قرارداد
            'scoreReq'=>__('scoreReq'), //نیاز به حداقل {0} امتیاز دارید.
            'firstDay'=>__('firstDay'), //روز اول
            'secDay'=>__('secDay'), //روز دوم
            'thirdDay'=>__('thirdDay'), //روز سوم
            'every_day_contract'=>__('every_day_contract'), //تحت هر شرایطی هر روز {0} دریافت میکنید.
            'sign_contract'=>__('sign_contract'), //در هنگام امضای قرارداد {0} دریافت میکنید.
            'three_sequence_day_contract'=>__('three_sequence_day_contract'), //برای هر سه روز پیاپی سر زدن به بازی {0} دریافت میکنید.
            'win_match_league_contract'=>__('win_match_league_contract'), //برای برد در هر بازی لیگ {0} دریافت میکنید.
            'win_match_knockout_contract'=>__('win_match_knockout_contract'), //برای برد در هر بازی حذفی {0} دریافت میکنید.
            'win_league_contract'=>__('win_league_contract'), //برای قهرمانی در مسابقات لیگ {0} دریافت میکنید.
            'win_knockout_contract'=>__('win_knockout_contract'), //برای قهرمانی در مسابقات حذفی {0} دریافت میکنید.
            'visitGameContract'=>__('visitGameContract'), //قرارداد سر زدن به بازی
            'multipleGame'=>__('multipleGame'), //قرارداد بازی پیاپی
            'winGames'=>__('winGames'), //قرارداد پیروزی در بازی ها
            'winTournament'=>__('winTournament'), //قرارداد قهرمانی
            'untilFinish'=>__('untilFinish'), //{0} تا پایان قرارداد
            'contractLength'=>__('contractLength'), //قرارداد {0} روزه

        );

        return $this->serializeOutput($translations,$arr);
    }
    public function staff($arr=[]){

        $translations = array(
            'trainPerDay'=>__('trainPerDay'), // {0} دقیقه در هر روز
            'trainTime'=>__('trainTime'), //زمان تمرین
            'trainMinute'=>__('trainMinute'), //{0} دقیقه
            'eachPlayer'=>__('eachPlayer'), //هر بازیکن
            'monthlySalary'=>__('monthlySalary'), //حقوق ماهیانه
            'ability'=>__('ability'), //توانایی
            'decreaseInjury'=>__('decreaseInjury'), //کاهش مصدومیت
            'decreaseInjuryProbability'=>__('decreaseInjuryProbability'), //کاهش احتمال مصدومیت
            'increaseEnergy'=>__('increaseEnergy'), //افزایش انرژی
            'transferPlayerNumber'=>__('transferPlayerNumber'), //{0} بازیکن در فصل
            'totalTransfers'=>__('totalTransfers'), //انتقالات
            'academyPlayers'=>__('academyPlayers'), //{0} بازیکن
            'academyTrainAbility'=>__('academyTrainAbility'), //توانایی تمرین
            'staffUpgradeMessage'=>__('staffUpgradeMessage'), //استخدام {0} برای شما {1} هزینه دارد.
            'staffDowngradeMessage'=>__('staffDowngradeMessage'), //آیا از اخراج {0} مطمئن هستی؟
            'trainerGeneralInfo'=>__('trainerGeneralInfo'), //مدت زمان تمرین در هر روز با سطح مربی تمرین مشخص می شود.
            'assistantCoachGeneralInfo'=>__('assistantCoachGeneralInfo'), //با راهنمایی کمک مربی می توانید ترکیب تیمتان را انتخاب کنید.
            'doctorGeneralInfo'=>__('doctorGeneralInfo'), //پزشک به شما اجازه می دهد تا مدت زمان مصدومیت بازیکنانتان را کاهش دهید.
            'bodyBuildingGeneralInfo'=>__('bodyBuildingGeneralInfo'), //مربی بدنسازی، باعث کاهش احتمال مصدومیت و افزایش سریعتر انرژی بازیکنان می شود.
            'transferManagerGeneralInfo'=>__('transferManagerGeneralInfo'), //با استخدام این مدیر می توانید از بخش نقل و انتقالات برای خرید و فروش بازیکنان استفاده کنید.
            'coachAcademyGeneralInfo'=>__('coachAcademyGeneralInfo'), //با کمک مربی آکادمی، سرعت استعدادیابی برای باشگاه جوانانتان را افزایش دهید.
            'fireStaff'=>__('fireStaff'), //اخراج
            'staffContractFinish'=>__('staffContractFinish'), //پایان قرارداد
            'doctorAbility'=>__('doctorAbility'), //کاهش مدت مصدومیت
            'bodyBuildingAbility'=>__('bodyBuildingAbility'), //کاهش احتمال مصدومیت و افزایش سریعتر انرژی بازیکنان
            'transferManagerAbility'=>__('transferManagerAbility'), //افزایش تعداد نقل و انتقالات مجاز در یک فصل
            'coachAcademyAbility'=>__('coachAcademyAbility'), //افزایش سریعتر قدرت بازیکنان آکادمی
            'acceptStaff'=>__('acceptStaff'), //استخدام
        );

        return $this->serializeOutput($translations,$arr);
    }
    public function tactic($arr=[]){

        $translations = array(
            'striker'=>__('striker'), // مهاجم
            'midfielder'=>__('midfielder'), //هافبک
            'defender'=>__('defender'), //دفاع
            'goalKeeper'=>__('goalKeeper'), //دروازه بان
            'costumTackticForMatch'=>__('costumTackticForMatch'), //تاکتیک سفارشی برای
            'thisGame'=>__('thisGame'), //این بازی
            'needMinAssistantCoach'=>__('needMinAssistantCoach'), //نیاز به کمک به مربی با حداقل سطح {0} دارید
            'custom'=>__('custom'), //سفارشی
        );

        return $this->serializeOutput($translations,$arr);
    }
    public function training($arr=[]){

        $translations = array(
            'playerAllreadyTrained'=>__('playerAllreadyTrained'), // این بازیکن قبلا تمرین کرده است.
            'trainDiamondPrice'=>__('trainDiamondPrice'), //مقدار زمان مورد نظر را انتخاب کنید هر 10 دقیقه زمان معادل یک الماس است.
            'time'=>__('time'), //زمان
            'isEqual'=>__('isEqual'), //معادل
            'buyTime'=>__('buyTime'), //خرید زمان
            'playerIsTraining'=>__('playerIsTraining'), //بازیکن در حال تمرین است.
            'notEnoughTime'=>__('notEnoughTime'), //وقت کافی ندارید.
            'teamIsTraining'=>__('teamIsTraining'), //تیم در حال تمرین است.
        );

        return $this->serializeOutput($translations,$arr);
    }
    public function transfer($arr=[]){

        $translations = array(
            'age'=>__('age'), // سن
            'overallPower'=>__('overallPower'), //قدرت
            'inputRangeIsWrong'=>__('inputRangeIsWrong'), //بازه صحیح وارد نشده است.
            'shouldEmploy'=>__('shouldEmploy'), //باید استخدام کنی
            'employ'=>__('employ'), //استخدام
            'noTransferHistory'=>__('noTransferHistory'), // سابقه خرید و فروشی برای این بازیکن ثبت نشده است.
            'fromTeam'=>__('fromTeam'), //از تیم
            'toTeam'=>__('toTeam'), //به تیم
            'noPlayerFound'=>__('noPlayerFound'), //هیچ بازیکنی پیدا نشد.
            'palyerPosition'=>__('palyerPosition'), //پست
            'playerName'=>__('playerName'), //نام بازیکن
            'player'=>__('player'), //بازیکن
            'noExcessPlayer'=>__('noExcessPlayer'), //لیست مازاد باشگاه خالی است.
        );

        return $this->serializeOutput($translations,$arr);
    }
    public function userProfile($arr=[]){

        $translations = array(
            'sendFriendRequest'=>__('sendFriendRequest'), // تقاضای دوستی فرستاده شود؟
            'areYouShore'=>__('areYouShore'), //از این کار مطمئن هستید؟
            'iAmAlone'=>__('iAmAlone'), //تنهای تنهای تنها با من دوست شو
            'friendRequest'=>__('friendRequest'), //درخواست دوستی
            'sendMessage'=>__('sendMessage'), //ارسال پیام
            'friendlyMatch'=>__('friendlyMatch'), //بازی دوستانه
            'crimeReport'=>__('crimeReport'), //گزارش تخلف
            'subject'=>__('subject'), //عنوان
            'messageBody'=>__('messageBody'), //متن نامه
            'crimeReportReason'=>__('crimeReportReason'), //علت تخلف این بازیکن را گزارش دهید
            'reason'=>__('reason'), //علت
            'badPhoto'=>__('badPhoto'), //عکس بد
            'badWord'=>__('badWord'), //حرف بد
            'cheatReport'=>__('cheatReport'), //حرف بد
            'other'=>__('other'), //دیگر
            'description'=>__('description'), //توضیحات
            'friendlyMatchRequestBody'=>__('friendlyMatchRequestBody'), //مطمئنی که میخوای با این بازیکن بازی دوستانه داشته باشی؟
            'noGamesYet'=>__('noGamesYet'), //هیچ بازی انجام نشده است.
            'MatchType'=>__('MatchType'), //نوع مسابقه
            'home'=>__('home'), //تیم میزبان
            'away'=>__('away'), //تیم میهمان
            'sponsorContractFinished'=>__('sponsorContractFinished'), //قرار داد شما با اسپانسر به پایان رسیده است.
        );

        return $this->serializeOutput($translations,$arr);
    }



    //////////////////////////////////////////////////////////////////////////////////////////// componentSection
    public function cupPopUp(){

        $translations = array(
            'leagueFirstPlace'=>__('leagueFirstPlace'), // قهرمانی لیگ
            'leagueSecPlace'=>__('leagueSecPlace'), //دوم لیگ
            'leagueThirdPlace'=>__('leagueThirdPlace'), //سوم لیگ
            'leagueFriendly'=>__('leagueFriendly'), //لیگ دوستانه
            'leagueWinnerOfWinner'=>__('leagueWinnerOfWinner'), //قهرمان قهرمانان
            'knockoutWinner'=>__('knockoutWinner'), //قهرمان جام حذفی
            'noCupYet'=>__('noCupYet'), //هیچ کاپی وجود ندارد.
            'seasonNum'=>__('seasonNum'), //فصل {0}
            'leagueTitle'=>__('leagueTitle'), //عنوان جام
            'season'=>__('season'), //فصل
            'group'=>__('group'), //دسته
        );

        return $translations;
    }
    public function leagueTable(){

        $translations = array(
            'teamName'=>__('teamName'), // نام تیم
            'numberOfGames'=>__('numberOfGames'), //تعداد بازی
            'win'=>__('win'), //برد
            'draw'=>__('draw'), //تساوی
            'loose'=>__('loose'), //باخت
            'goalDiff'=>__('goalDiff'), //تفاضل
            'leagueTableTutFirstStep1'=>__('leagueTableTutFirstStep1'), //این جدول وضعیت تیم های مختلف در لیگ شما که همگی در یک دسته قرار دارند را نشان می دهد. در هر لیگ 14 تیم قرار دارند که به مدت یک فصل که دو هفته طول می کشد، با هم  26 مسابقه می دهند.
            'leagueTableTutFirstStep2'=>__('leagueTableTutFirstStep2'), //برای هر تیم روزانه دو بازی در ساعات 18 و 22 برنامه ریزی شده است. روزهای جمعه تنها یک بازی در ساعت 18 انجام خواهد شد. با برنده شدن در بازی های لیگ، در لیگ خودتان بالاتر خواهید رفت.
            'leagueTableTutSecStep'=>__('leagueTableTutSecStep'), //انتهای هر فصل ساعت 24 روزهای جمعه است. دو تیم بالای جدول در پایان فصل به دسته ی بالاتر صعود خواهند کرد.
            'leagueTableTutThirdStep'=>__('leagueTableTutThirdStep'), //هشت تیم میانی جدول برای فصل بعد نیز در همین لیگ خواهند ماند.
            'leagueTableTutFourthStep'=>__('leagueTableTutFourthStep'), //چهار تیم پایین جدول با پایان فصل به دسته ی پایین تر سقوط می کنند.

        );

        return $translations;
    }
    public function playerInfo(){

        $translations = array(
            'employ'=>__('employ'), // استخدام
            'cancelSellPlayer'=>__('cancelSellPlayer'), //انصراف از فروش
            'sell'=>__('sell'), //فروش
            'fire'=>__('fire'), //اخراج
            'playerSellRangeMessage'=>__('playerSellRangeMessage'), //حداقل قیمت فروش این بازیکن {0} و حد اکثر {1} است.
            'forSellPrice'=>__('forSellPrice'), //برای گذاشتن 10 روز در بازار فروش 1 الماس لازم هست
            'insertSellPrice'=>__('insertSellPrice'), //لطفا قیمت مورد نظر خود را وارد کنید.
            'sellPrice'=>__('sellPrice'), //قیمت فروش
            'sellPriceReq'=>__('sellPriceReq'), //باید حتما قیمت را وارد کنید.
            'sellPriceFormat'=>__('sellPriceFormat'), //قیمت درست وارد کنید.
            'firePlayerAreYourShure'=>__('firePlayerAreYourShure'), //آیا از اخراج این بازیکن مطمئن هستی؟
            'injuredTakesTime'=>__('injuredTakesTime'), //مصدوم {0} تا بهبود کامل
            'ready'=>__('ready'), //آماده
            'captain'=>__('captain'), //کاپیتان
            'suspended'=>__('suspended'), //محروم
            'playerForSell'=>__('playerForSell'), //در لیست فروش
            'playerTutStep1'=>__('playerTutStep1'), //با انتخاب هر یک از بازیکنانتان می توانید اطلاعات مختلفی در رابطه با توانایی های آن ها در این پنجره مشاهده کنید.
            'playerTutStep2'=>__('playerTutStep2'), //پستی که این بازیکن در آن مهارت بیشتری دارد در اینجا نشان داده می شود که می تواند GK (دروازه بان)، DF (دفاع)، MD (هافبک) و یا ST (حمله) باشد.
            'playerTutStep3'=>__('playerTutStep3'), //میزان توانایی هر یک از پاهای بازیکن از این بخش مشخص می شود. میزان استفاده و دقت شوت و پاس از این بخش معلوم می شود.
            'playerTutStep4'=>__('playerTutStep4'), //میزان قدرت بازیکن، عددی که متوسط مقدار توانایی های مختلف او را نشان می دهد.
            'playerTutStep5'=>__('playerTutStep5'), //وضعیت های مختلف مثل مصدوم بودن، کارت ها، محروم بودن، در حالت فروش و کاپیتان بودن در این قسمت مشخص است.
            'playerTutStep6'=>__('playerTutStep6'), //بازیکن برای بازی بهتر و تمرین دیدن به انرژی احتیاج دارند که میزان آن از صفر تا 100 است. میزان انرژی در نحوه ی بازی کردن آن ها بسیار تاثیرگذار است.
            'playerTutStep7'=>__('playerTutStep7'), //با قرار دادن بازیکنان در ترکیب اصلی و ذخیره ی تیمتان و پیروز شدن در بازی ها روحیه ی او بهتر خواهد شد.
            'playerTutStep8'=>__('playerTutStep8'), //هر چه اخلاق یک بازیکن بهتر باشد کمتر احتمال دارد که در طول بازی کارت دریافت کند.//هر چه اخلاق یک بازیکن بهتر باشد کمتر احتمال دارد که در طول بازی کارت دریافت کند.
            'playerTutStep9'=>__('playerTutStep9'), //فرم بازیکن میزان آمادگی روحی او برای قرار گرفتن در زمین بازی را نشان می دهد. این فرم در هر روز تغییر می کند و نباید بازیکنانی با فرم منفی در ترکیبتان داشته باشید.
            'playerTutStep10'=>__('playerTutStep10'), // تعداد بازی های بازیکن، سن و ملیت او در این بخش مشخص می شود.
            'playerTutStep11'=>__('playerTutStep11'), //چهره و لباس بازیکنانتان را با کلیک کردن بر روی این بخش می توانید عوض کنید.
            'playerTutStep12'=>__('playerTutStep12'), // هر بازیکن تعدادی مهارت عمومی و تعدادی مهارت تخصصی بسته به پست خود دارد. مهارت های تخصصی در اینجا با سبز تیره مشخص شده اند. ارتقا دادن مهارت های تخصصی در بازی بازیکن اهیمت ویژه ای دارد.
            'playerTutStep13'=>__('playerTutStep13'), //با کلیک کردن بر روی این دکمه می توانید این بازیکن را برای فروش بگذارید. قیمت او را با توجه به حداقل و حداکثر قیمت نشان داده شده بر اساس الماس و سکه تعیین کنید و با پرداخت یک الماس او را برای فروش بگذارید و با این کار بازیکن شما برای 10 روز در لیست بازیکنان فروشی قرار می گیرد تا زمانی که به فروش برود.
            'playerTutStep14'=>__('playerTutStep14'), //میتوانید بازیکن خود را اخراج کنید.
        );

        return $translations;
    }
    public function tacticDesigner(){

        $translations = array(
            'custom'=>__('custom'), //سفارشی
            'sideAttack'=>__('sideAttack'), //حمله از جناحین
            'depthAttack'=>__('depthAttack'), //حمله از عمق
            'counterAttack'=>__('counterAttack'), //ضد حمله
            'longPass'=>__('longPass'), //پاس بلند
            'tacticTutStep2'=>__('tacticTutStep2'), //از اینجا ترکیب اصلی تیمتان را مشخص کنید. بازیکنانتان را از لیست سمت راست روی بخش های مختلف زمین بکشید تا از این به بعد در آن پست بازی کنند.
            'tacticTutStep3'=>__('tacticTutStep3'), //از این قسمت می توانید بازیکنانی را در بخش ذخیره ها قرار دهید تا در صورت صلاح دید مربی و با مصدوم یا اخراج شدن بازیکنان زمین، جایگزین آن ها شوند.
            'ATTDEFplayer'=>__('ATTDEFplayer'), //بازیکن جلو رونده
            'penaltyTaker'=>__('penaltyTaker'), //ضربه پنالتی
            'freeKick'=>__('freeKick'), //ضربه ایستگاهی
            'foulKick'=>__('foulKick'), //ضربه آزاد دور
            'leftCorner'=>__('leftCorner'), //کرنر چپ
            'rightCorner'=>__('rightCorner'), //کرنر راست
            'tacticTutStep4'=>__('tacticTutStep4'), //بازیکنان ترکیب اصلیتان را در این نقش ها قرار دهید تا مشخص شود در هر وضعیت مشخص شده، کدام یک وارد عمل شود.
            'freeKickTakers'=>__('freeKickTakers'), //کاشته زن ها
            'onlyInPlayersError'=>__('onlyInPlayersError'), //فقط از بازیکنان داخل زمین باید انتخاب کنید.
            'onlyDefPlayerError'=>__('onlyDefPlayerError'), //باید از بازیکنان خط دفاع انتخاب کنید.
            'morePlayerInGameError'=>__('morePlayerInGameError'), //تعداد بازیکنان داخل زمین نمیتواند بیشتر از این باشد.
            'minPlayerInGameError'=>__('minPlayerInGameError'), //تعداد بازیکنان خط {0} نمیتواند کمتر از {1} باشد.
            'maxPlayerInGameError'=>__('maxPlayerInGameError'), //تعداد بازیکنان خط {0} نمیتواند بیشتر از {1} باشد.
            'thisPlayerCantPlay'=>__('thisPlayerCantPlay'), //این بازیکن نمیتواند بازی کند.
            'playerCantBeLess'=>__('playerCantBeLess'), //تعداد بازیکنان نباید کمتر از 11 باشد.
            'notMoreThanThreeChange'=>__('notMoreThanThreeChange'), //بیشتر از 3 تا تعویض نمیتوانی انجام بدهی.
            'supportValue'=>__('supportValue'), //میزان پشتیبانی
            'supportRange'=>__('supportRange'), //محدوده پشتیبانی
            'pressValue'=>__('pressValue'), //پرس
            'deffendLine'=>__('deffendLine'), //خط دفاعی
            'attacker'=>__('attacker'), //هجومی
            'defender'=>__('defender'), //دفاعی
        );

        return $translations;
    }
    public function playerList(){

        $translations = array(
            'injured'=>__('injured'), //مصدوم
            'noPlayer'=>__('noPlayer'), //هیچ بازیکنی ندارید.
            'suspended'=>__('suspended'), //محروم
            'playerPosition'=>__('playerPosition'), //پست
            'state'=>__('state'), //وضعیت
            'playerName'=>__('playerName'), //نام بازیکن
            'playerEnergy'=>__('playerEnergy'), //انرژی
            'overallPower'=>__('overallPower'), //قدرت
            'playerForm'=>__('playerForm'), //فرم
            'all'=>__('all'), //همه
            'doctorReasonHeal'=>__('doctorReasonHeal'), //دکتر باعث
            'hospitalReasonHeal'=>__('hospitalReasonHeal'), //بیمارستان  باعث
            'heal'=>__('heal'), //شفا بده
            'reduceInjury'=>__('reduceInjury'), //افزایش {0} سرعت بهبود بازیکن
            'shouldEmploy'=>__('shouldEmploy'), //باید استخدام کنی
            'shouldBuyBuilding'=>__('shouldBuyBuilding'), //باید ساختمان بخری
            'doctorIncreaseHealing'=>__('doctorIncreaseHealing'), //دکتر باعث افزایش سرعت بهبود
            'hospitalIncreaseHealing'=>__('hospitalIncreaseHealing'), //بیمارستان باعث افزایش سرعت بهبود
            'fastHealing'=>__('fastHealing'), //بهبود سریع بازیکنان
        );

        return $translations;
    }
}
