<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

/*
 * This file is loaded in the context of the `Application` class.
  * So you can use  `$this` to reference the application class instance
  * if required.
 */
return function (RouteBuilder $routes): void {
    /*
     * The default class to use for all routes
     *
     * The following route classes are supplied with CakePHP and are appropriate
     * to set as the default:
     *
     * - Route
     * - InflectedRoute
     * - DashedRoute
     *
     * If no call is made to `Router::defaultRouteClass()`, the class used is
     * `Route` (`Cake\Routing\Route\Route`)
     *
     * Note that `Route` does not do any inflections on URLs which will result in
     * inconsistently cased URLs when used with `{plugin}`, `{controller}` and
     * `{action}` markers.
     */
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        /*
         * Here, we are connecting '/' (base path) to a controller called 'Pages',
         * its action called 'display', and we pass a param to select the view file
         * to use (in this case, templates/Pages/home.php)...
         */
        $builder->connect('/', ['controller' => 'AuthGoogles', 'action' => 'index']);
        $builder->connect('/googleresp', ['controller' => 'AuthGoogles', 'action' => 'googleResp']);
        $builder->connect('/oauth2callback', ['controller' => 'AuthGoogles', 'action' => 'googleResp']);

        $builder->connect('/transfer/buy', ['controller' => 'UserPlayerTransfers', 'action' => 'buy']);
        $builder->connect('/transfer/sell', ['controller' => 'UserPlayerTransfers', 'action' => 'sell']);
        $builder->connect('/transfers/userauction', ['controller' => 'Transfers', 'action' => 'userAuction']);
        $builder->connect('/transfers/transferInfo', ['controller' => 'Transfers', 'action' => 'transferInfo']);
        $builder->connect('/userbids/bid', ['controller' => 'UserBids', 'action' => 'bid']);

        // Building
        $builder->connect('/building', ['controller' => 'UserBuildings', 'action' => 'index']);
        $builder->connect('/userbuildings/userbuilding', ['controller' => 'UserBuildings', 'action' => 'userBuilding']);
        $builder->connect('/userbuildings/buildingexplainstate', ['controller' => 'UserBuildings', 'action' => 'buildingExplainState']);

        // Building catalogs (Cake2 parity)
        $builder->connect('/stadia/getBuildings', ['controller' => 'Stadia', 'action' => 'getBuildings']);
        $builder->connect('/hospitals/getBuildings', ['controller' => 'Hospitals', 'action' => 'getBuildings']);
        $builder->connect('/traininggrounds/getBuildings', ['controller' => 'TrainingGrounds', 'action' => 'getBuildings']);
        $builder->connect('/transports/getBuildings', ['controller' => 'Transports', 'action' => 'getBuildings']);
        $builder->connect('/youthacademies/getBuildings', ['controller' => 'YouthAcademies', 'action' => 'getBuildings']);
        $builder->connect('/managebuildings/getBuildings', ['controller' => 'ManageBuildings', 'action' => 'getBuildings']);
        $builder->connect('/transferbuildings/getBuildings', ['controller' => 'TransferBuildings', 'action' => 'getBuildings']);
        $builder->connect('/rnds/getBuildings', ['controller' => 'Rnds', 'action' => 'getBuildings']);

        // Quest admin (Cake2 parity)
        $builder->connect('/questgivers/admingetrecords', ['controller' => 'QuestGivers', 'action' => 'adminGetRecords']);
        $builder->connect('/questgivers/admineditrecord', ['controller' => 'QuestGivers', 'action' => 'adminEditRecord']);
        $builder->connect('/questtasks/admingetrecords', ['controller' => 'QuestTasks', 'action' => 'adminGetRecords']);
        $builder->connect('/questtasks/admineditrecord', ['controller' => 'QuestTasks', 'action' => 'adminEditRecord']);

        // Staff
        $builder->connect('/staff', ['controller' => 'UserStaffs', 'action' => 'index']);
        $builder->connect('/userstaffs/userstaff', ['controller' => 'UserStaffs', 'action' => 'userStaff']);

        // Stadium parts
        $builder->connect('/userstadia/upgradestadiumbuilding', ['controller' => 'UserStadiums', 'action' => 'upgradeStadiumBuilding']);

        // Finance / Sponsor / Team logo
        $builder->connect('/finances/getFinance', ['controller' => 'Finances', 'action' => 'getFinance']);
        $builder->connect('/sponsors', ['controller' => 'Sponsors', 'action' => 'index']);
        $builder->connect('/usersponsors/signcontract', ['controller' => 'UserSponsors', 'action' => 'signContract']);
        $builder->connect('/usersponsors/getcontract', ['controller' => 'UserSponsors', 'action' => 'getContract']);

        // Tactic
        $builder->connect('/tactic', ['controller' => 'Teams', 'action' => 'getTeamInfo']);
        $builder->connect('/tactic/{matchId}', ['controller' => 'Teams', 'action' => 'getTeamInfo'])
            ->setPass(['matchId'])->setPatterns(['matchId' => '[0-9]+']);
        $builder->connect('/teams/getteaminfo', ['controller' => 'Teams', 'action' => 'getTeamInfo']);
        $builder->connect('/teams/getteaminfo/{matchId}', ['controller' => 'Teams', 'action' => 'getTeamInfo'])
            ->setPass(['matchId'])
            ->setPatterns(['matchId' => '[0-9]+']);
        $builder->connect('/teams/updateGamePlan', ['controller' => 'Teams', 'action' => 'updateGamePlan']);
        $builder->connect('/teams/teamstrategy', ['controller' => 'Teams', 'action' => 'teamStrategy']);
        $builder->connect('/teams/teamabilitychart', ['controller' => 'Teams', 'action' => 'teamAbilityChart']);
        $builder->connect('/teams/tacticexplainstate', ['controller' => 'Teams', 'action' => 'tacticExplainState']);
        $builder->connect('/teamstrategies/index', ['controller' => 'TeamStrategies', 'action' => 'index']);

        // Phase E — League / Match
        $builder->connect('/leaguetables/getLeagueTable', ['controller' => 'LeagueTables', 'action' => 'getLeagueTable']);
        $builder->connect('/leaguetables/matchresults', ['controller' => 'LeagueTables', 'action' => 'matchResults']);
        $builder->connect('/leaguetables/result', ['controller' => 'LeagueTables', 'action' => 'result']);
        $builder->connect('/leaguetables/resultseasoninfo', ['controller' => 'LeagueTables', 'action' => 'resultSeasonInfo']);
        $builder->connect('/leaguetables/resultSeasonInfo', ['controller' => 'LeagueTables', 'action' => 'resultSeasonInfo']);
        $builder->connect('/leaguetables/currentleaguetableinfo', ['controller' => 'LeagueTables', 'action' => 'currentLeagueTableInfo']);
        $builder->connect('/leaguetables/leagueFixer', ['controller' => 'LeagueTables', 'action' => 'leagueFixer']);
        $builder->connect('/leagues/createLeague', ['controller' => 'Leagues', 'action' => 'createLeague']);
        $builder->connect('/leagues/deleteLeague', ['controller' => 'Leagues', 'action' => 'deleteLeague']);
        $builder->connect('/leagues/showLeagueStructure', ['controller' => 'Leagues', 'action' => 'showLeagueStructure']);
        $builder->connect('/matches/matchinfo', ['controller' => 'Matches', 'action' => 'matchInfo']);
        $builder->connect('/matches/report/{matchId}', ['controller' => 'Matches', 'action' => 'report'])
            ->setPass(['matchId'])->setPatterns(['matchId' => '[0-9]+']);
        $builder->connect('/matches/report', ['controller' => 'Matches', 'action' => 'report']);
        $builder->connect('/matches/reportFinish', ['controller' => 'Matches', 'action' => 'reportFinish']);
        $builder->connect('/matches/liveReport', ['controller' => 'Matches', 'action' => 'liveReport']);
        $builder->connect('/matches/getrecentmatch', ['controller' => 'Matches', 'action' => 'getRecentMatch']);
        $builder->connect('/matches/livematchfinished', ['controller' => 'Matches', 'action' => 'liveMatchFinished']);
        $builder->connect('/matches/matchrunnermanualparser', ['controller' => 'Matches', 'action' => 'matchRunnerManualParser']);
        $builder->connect('/matches/matchrunneradmin', ['controller' => 'Matches', 'action' => 'matchRunnerAdmin']);
        $builder->connect('/matches/matchrunnermanual', ['controller' => 'Matches', 'action' => 'matchRunnerManual']);
        $builder->connect('/matches/setMatchTime', ['controller' => 'Matches', 'action' => 'setMatchTime']);
        $builder->connect('/matches/matchApplyManual', ['controller' => 'Matches', 'action' => 'matchApplyManual']);
        $builder->connect('/matches/matchInfoUpdate', ['controller' => 'Matches', 'action' => 'matchInfoUpdate']);
        $builder->connect('/matches/coachOrder', ['controller' => 'Matches', 'action' => 'coachOrder']);
        $builder->connect('/friendlymatches/getpendingsmatches', ['controller' => 'FriendlyMatches', 'action' => 'getPendingsMatches']);
        $builder->connect('/friendlymatches/showallrequest', ['controller' => 'FriendlyMatches', 'action' => 'showAllRequest']);
        $builder->connect('/friendlymatches/newrequest', ['controller' => 'FriendlyMatches', 'action' => 'newRequest']);
        $builder->connect('/friendlymatches/approverequest', ['controller' => 'FriendlyMatches', 'action' => 'approveRequest']);
        $builder->connect('/friendlymatches/rejectrequest', ['controller' => 'FriendlyMatches', 'action' => 'rejectRequest']);

        // Bank / Payment
        $builder->connect('/bank', ['controller' => 'Banks', 'action' => 'index']);
        $builder->connect('/banks/submitmobilepayment', ['controller' => 'Banks', 'action' => 'submitMobilePayment']);
        $builder->connect('/banks/gatewaytoken', ['controller' => 'Banks', 'action' => 'gatewayToken']);
        $builder->connect('/banks/checkgetwaytrancaction', ['controller' => 'Banks', 'action' => 'checkGetwayTransaction']);
        $builder->connect('/banks/checkGetwayTransaction', ['controller' => 'Banks', 'action' => 'checkGetwayTransaction']);
        $builder->connect('/banks/showuserpaymentlist', ['controller' => 'Banks', 'action' => 'showUserPaymentList']);
        $builder->connect('/banks/goToBank', ['controller' => 'Banks', 'action' => 'goToBank']);
        $builder->connect('/banks/submitPayment', ['controller' => 'Banks', 'action' => 'submitPayment']);
        $builder->connect('/banks/deletePayment', ['controller' => 'Banks', 'action' => 'deletePayment']);
        $builder->connect('/banks/zarinpalpayment', ['controller' => 'Banks', 'action' => 'zarinpalPayment']);
        $builder->connect('/banks/gateway', ['controller' => 'Banks', 'action' => 'gateway']);
        $builder->connect('/banks/sepVerify', ['controller' => 'Banks', 'action' => 'sepVerify']);
        $builder->connect('/banks/zibalVerify', ['controller' => 'Banks', 'action' => 'zibalVerify']);
        $builder->connect('/pardisavals/mo', ['controller' => 'Pardisavals', 'action' => 'mo']);
        $builder->connect('/pardisavals/charge', ['controller' => 'Pardisavals', 'action' => 'charge']);
        $builder->connect('/pardisavals/delivery', ['controller' => 'Pardisavals', 'action' => 'delivery']);
        $builder->connect('/pardisavals/notification', ['controller' => 'Pardisavals', 'action' => 'notification']);
        $builder->connect('/map', ['controller' => 'Users', 'action' => 'map']);
        $builder->connect('/users/loadingModels', ['controller' => 'Users', 'action' => 'loadingModels']);
        $builder->connect('/users/userHealer', ['controller' => 'Users', 'action' => 'userHealer']);
        $builder->connect('/crosspromotiontrackers/crossPromotion', ['controller' => 'CrossPromotionTrackers', 'action' => 'crossPromotion']);
        $builder->connect('/finance', ['controller' => 'Users', 'action' => 'finance']);
        $builder->connect('/setting', ['controller' => 'Users', 'action' => 'setting']);
        $builder->connect('/setting/{id}', ['controller' => 'Users', 'action' => 'setting'])
            ->setPass(['id'])->setPatterns(['id' => '[0-9]+']);
        $builder->connect('/logout', ['controller' => 'Users', 'action' => 'logout']);
        $builder->connect('/train', ['controller' => 'Users', 'action' => 'training']);
        $builder->connect('/messages', ['controller' => 'Messages', 'action' => 'index']);
        $builder->connect('/messages/inbox', ['controller' => 'Messages', 'action' => 'inbox']);
        $builder->connect('/messages/outbox', ['controller' => 'Messages', 'action' => 'outbox']);
        $builder->connect('/messages/sendMessage', ['controller' => 'Messages', 'action' => 'sendMessage']);
        $builder->connect('/messages/changestatemessage', ['controller' => 'Messages', 'action' => 'changeStateMessage']);
        $builder->connect('/messagecontents/messagecontent', ['controller' => 'MessageContents', 'action' => 'messageContent']);
        $builder->connect('/messagecontents/reply', ['controller' => 'MessageContents', 'action' => 'reply']);
        $builder->connect('/usernotifications/getnotification', ['controller' => 'UserNotifications', 'action' => 'getNotification']);
        $builder->connect('/usernotifications/changestate', ['controller' => 'UserNotifications', 'action' => 'changeState']);
        $builder->connect('/usernotifications/readallnotifications', ['controller' => 'UserNotifications', 'action' => 'readAllNotifications']);
        $builder->connect('/issues/getissuelist', ['controller' => 'Issues', 'action' => 'getIssueList']);
        $builder->connect('/issues/getallissues', ['controller' => 'Issues', 'action' => 'getAllIssues']);
        $builder->connect('/issues/submitnewissuebyuser', ['controller' => 'Issues', 'action' => 'submitNewIssueByUser']);
        $builder->connect('/issues/changeticketstatus', ['controller' => 'Issues', 'action' => 'changeTicketStatus']);
        $builder->connect('/issues/submitrequsest', ['controller' => 'Issues', 'action' => 'submitRequest']);
        $builder->connect('/issuecategories/showAllCategory', ['controller' => 'IssueCategories', 'action' => 'showAllCategory']);
        $builder->connect('/issuecategories/adminRoleData', ['controller' => 'IssueCategories', 'action' => 'adminRoleData']);
        $builder->connect('/issuecategories/saveAdminRoles', ['controller' => 'IssueCategories', 'action' => 'saveAdminRoles']);
        $builder->connect('/managment', ['controller' => 'LeagueTables', 'action' => 'index']);
        $builder->connect('/register', ['controller' => 'Users', 'action' => 'register']);
        $builder->connect('/login', ['controller' => 'AuthGoogles', 'action' => 'index']);
        $builder->connect('/logoutmobile', ['controller' => 'Users', 'action' => 'logoutMobile']);
        $builder->connect('/users/isavailable', ['controller' => 'Users', 'action' => 'isAvailable']);
        $builder->connect('/users/forgetPassword', ['controller' => 'Users', 'action' => 'forgetPassword']);
        $builder->connect('/awards/getAward', ['controller' => 'Awards', 'action' => 'getAward']);
        $builder->connect('/events/animationList', ['controller' => 'Events', 'action' => 'animationList']);
        $builder->connect('/users/rankingList', ['controller' => 'Users', 'action' => 'rankingList']);
        $builder->connect('/users/awardRanking', ['controller' => 'Users', 'action' => 'awardRanking']);
        $builder->connect('/users/setTutorialStep', ['controller' => 'Users', 'action' => 'setTutorialStep']);
        $builder->connect('/users/buyExtraTrainingTime', ['controller' => 'Users', 'action' => 'buyExtraTrainingTime']);
        $builder->connect('/users/convertCredit', ['controller' => 'Users', 'action' => 'convertCredit']);
        $builder->connect('/users/shopMobile', ['controller' => 'Users', 'action' => 'shopMobile']);
        $builder->connect('/users/rndBuy', ['controller' => 'Users', 'action' => 'rndBuy']);
        $builder->connect('/matches/index/{matchId}', ['controller' => 'Matches', 'action' => 'index'])
            ->setPass(['matchId'])->setPatterns(['matchId' => '[0-9]+']);

        // Unity client URL casing (canonical — one route per endpoint)
        $builder->connect('/News/getnews', ['controller' => 'News', 'action' => 'getNews']);
        $builder->connect('/Userplayerlogos/getUserplayerLogoLayout', ['controller' => 'UserPlayerLogos', 'action' => 'getUserPlayerLogoLayout']);
        $builder->connect('/Teamlogodbs/saveTeamlogodbLayout', ['controller' => 'TeamLogoDbs', 'action' => 'saveTeamLogoDbLayout']);
        $builder->connect('/Userstadia/upgradeStadiumBuilding', ['controller' => 'UserStadiums', 'action' => 'upgradeStadiumBuilding']);
        $builder->connect('/Matchsubistutes/matchSubstitute', ['controller' => 'MatchSubstitutes', 'action' => 'matchSubstitute']);
        $builder->connect('/users/userprofile/{userId}', ['controller' => 'Users', 'action' => 'userProfile'])
            ->setPass(['userId'])->setPatterns(['userId' => '[0-9]+']);
        $builder->connect('/Users/userprofile/{userId}', ['controller' => 'Users', 'action' => 'userProfile'])
            ->setPass(['userId'])->setPatterns(['userId' => '[0-9]+']);
        $builder->connect('/Users/debugPromotionPreview', ['controller' => 'Users', 'action' => 'debugPromotionPreview']);
        $builder->connect('/Users/setUuid', ['controller' => 'Users', 'action' => 'setUuid']);
        $builder->connect('/Leaguetables/managerMobile', ['controller' => 'LeagueTables', 'action' => 'managerMobile']);
        $builder->connect('/Leaguetables/refreshManager', ['controller' => 'LeagueTables', 'action' => 'refreshManager']);
        $builder->connect('/Leaguetables/matchScheduleNotification', ['controller' => 'LeagueTables', 'action' => 'matchScheduleNotification']);
        $builder->connect('/Userquestapps/giveReward', ['controller' => 'UserQuestApps', 'action' => 'giveReward']);
        $builder->connect('/Usernotifications/notficationChannelIds', ['controller' => 'UserNotifications', 'action' => 'notficationChannelIds']);
        $builder->connect('/Userplayers/changeCapitan', ['controller' => 'UserPlayers', 'action' => 'changeCapitan']);
        $builder->connect('/Userplayers/userPlayerInfo', ['controller' => 'UserPlayers', 'action' => 'userPlayerInfo']);
        $builder->connect('/Userplayerlogos/savePlayerLogoLayout', ['controller' => 'UserPlayerLogos', 'action' => 'savePlayerLogoLayout']);
        $builder->connect('/Userplayerlogos/getUserplayerFace', ['controller' => 'UserPlayerLogos', 'action' => 'getUserplayerFace']);
        $builder->connect('/Teamlogos/saveTeamLogoLayout', ['controller' => 'TeamLogos', 'action' => 'saveTeamLogoLayout']);
        $builder->connect('/Teamlogos/loadTeamLogoLayout', ['controller' => 'TeamLogos', 'action' => 'loadTeamLogoLayout']);
        $builder->connect('/Teamlogos/publicTeamLogoLayout', ['controller' => 'TeamLogos', 'action' => 'publicTeamLogoLayout']);
        $builder->connect('/Userbuildings/upgradeBuilding', ['controller' => 'UserBuildings', 'action' => 'upgradeBuilding']);
        $builder->connect('/Userstaffs/upgradeStaff', ['controller' => 'UserStaffs', 'action' => 'upgradeStaff']);
        $builder->connect('/Userstaffs/fireStaff', ['controller' => 'UserStaffs', 'action' => 'fireStaff']);
        $builder->connect('/Userplayers/playerTraining', ['controller' => 'UserPlayers', 'action' => 'playerTraining']);
        $builder->connect('/Userplayers/teamTraining', ['controller' => 'UserPlayers', 'action' => 'teamTraining']);
        $builder->connect('/Userplayers/sellPlayer', ['controller' => 'UserPlayers', 'action' => 'sellPlayer']);
        $builder->connect('/Userplayers/sellPlayerInAuction', ['controller' => 'UserPlayers', 'action' => 'sellPlayerInAuction']);
        $builder->connect('/Userplayers/cancelSellPlayer', ['controller' => 'UserPlayers', 'action' => 'cancelSellPlayer']);
        $builder->connect('/Userplayers/transferPlayer', ['controller' => 'UserPlayers', 'action' => 'transferPlayer']);
        $builder->connect('/Userplayers/riddancePlayer', ['controller' => 'UserPlayers', 'action' => 'riddancePlayer']);
        $builder->connect('/Userplayers/searchUserplayer', ['controller' => 'UserPlayers', 'action' => 'searchUserPlayer']);
        $builder->connect('/Knockouts/getKnockoutTable', ['controller' => 'Knockouts', 'action' => 'getKnockoutTable']);
        $builder->connect('/knockouts/getknockouttable', ['controller' => 'Knockouts', 'action' => 'getKnockoutTable']);
        $builder->connect('/Friends/getFriends', ['controller' => 'Friends', 'action' => 'getFriends']);
        $builder->connect('/Friends/sendFriendRequest', ['controller' => 'Friends', 'action' => 'sendFriendRequest']);
        $builder->connect('/Friends/acceptFriendRequest', ['controller' => 'Friends', 'action' => 'acceptFriendRequest']);
        $builder->connect('/Friends/deleteFriend', ['controller' => 'Friends', 'action' => 'deleteFriend']);
        $builder->connect('/friends/sendFriendRequest', ['controller' => 'Friends', 'action' => 'sendFriendRequest']);
        $builder->connect('/Issuetracks/saveReply', ['controller' => 'IssueTracks', 'action' => 'saveReply']);
        $builder->connect('/authgoogles/mobilegooglelogin', ['controller' => 'AuthGoogles', 'action' => 'mobileGoogleLogin']);
        $builder->connect('/users/gettime', ['controller' => 'Users', 'action' => 'getTime']);
        $builder->connect('/users/getTime/', ['controller' => 'Users', 'action' => 'getTime']);
        $builder->connect('/users/version', ['controller' => 'Users', 'action' => 'version']);
        $builder->connect('/users/staticmodelversion', ['controller' => 'Users', 'action' => 'staticModelVersion']);
        $builder->connect('/users/staticModelVersion', ['controller' => 'Users', 'action' => 'staticModelVersion']);
        $builder->connect('/users/tutorialVersion', ['controller' => 'Users', 'action' => 'tutorialVersion']);
        $builder->connect('/users/setDeviceInfo', ['controller' => 'Users', 'action' => 'setDeviceInfo']);
        $builder->connect('/users/dynamicLoadingModels', ['controller' => 'Users', 'action' => 'dynamicLoadingModels']);
        $builder->connect('/users/setlanguage', ['controller' => 'Users', 'action' => 'setLanguage']);
        $builder->connect('/users/setdeviceinfo', ['controller' => 'Users', 'action' => 'setDeviceInfo']);
        $builder->connect('/users/menucount', ['controller' => 'Users', 'action' => 'menuCount']);
        $builder->connect('/users/staticloadingmodels', ['controller' => 'Users', 'action' => 'staticLoadingModels']);
        $builder->connect('/users/dynamicloadingmodels', ['controller' => 'Users', 'action' => 'dynamicLoadingModels']);
        $builder->connect('/users/setnewpassword', ['controller' => 'Users', 'action' => 'setNewPassword']);
        $builder->connect('/users/getnewpassword', ['controller' => 'Users', 'action' => 'getNewPassword']);
        $builder->connect('/users/getnewpassword/{code}', ['controller' => 'Users', 'action' => 'getNewPassword'])
            ->setPass(['code'])
            ->setPatterns(['code' => '[^/]+']);
        // Phase 2 — account / settings (Unity legacy casing)
        $builder->connect('/users/settingChangeUserPassword', ['controller' => 'Users', 'action' => 'settingChangeUserPassword']);
        $builder->connect('/users/settingChangeUserEmail', ['controller' => 'Users', 'action' => 'settingChangeUserEmail']);
        $builder->connect('/users/settingChangeTeamname', ['controller' => 'Users', 'action' => 'settingChangeTeamname']);
        $builder->connect('/users/getUserInfo', ['controller' => 'Users', 'action' => 'getUserInfo']);
        $builder->connect('/users/setPasswordGoogle', ['controller' => 'Users', 'action' => 'setPasswordGoogle']);
        $builder->connect('/users/unlinkGoogle', ['controller' => 'Users', 'action' => 'unlinkGoogle']);
        $builder->connect('/users/help', ['controller' => 'Users', 'action' => 'help']);
        $builder->connect('/users/helpVersion', ['controller' => 'Users', 'action' => 'helpVersion']);
        $builder->connect('/users/searchUser', ['controller' => 'Users', 'action' => 'searchUser']);
        $builder->connect('/users/searchUserIndex', ['controller' => 'Users', 'action' => 'searchUserIndex']);
        $builder->connect('/users/editUserData', ['controller' => 'Users', 'action' => 'editUserData']);
        $builder->connect('/users/emailActivator/{code}', ['controller' => 'Users', 'action' => 'emailActivator'])
            ->setPass(['code'])
            ->setPatterns(['code' => '[^/]+']);
        $builder->connect('/users/emailActivator', ['controller' => 'Users', 'action' => 'emailActivator']);
        $builder->connect('/userinfos/updateuserinfo', ['controller' => 'UserInfos', 'action' => 'updateUserInfo']);

        // Phase I — News / quests / mobile content
        $builder->connect('/news/getallnews', ['controller' => 'News', 'action' => 'getAllNews']);
        $builder->connect('/quests/getAllTutorial', ['controller' => 'Quests', 'action' => 'getAllTutorial']);
        $builder->connect('/usertasks/getactivetasks', ['controller' => 'UserTasks', 'action' => 'getActiveTasks']);
        $builder->connect('/userquestapps/giveReward', ['controller' => 'UserQuestApps', 'action' => 'giveReward']);
        $builder->connect('/usertrophies/getTrophies', ['controller' => 'UserTrophies', 'action' => 'getTrophies']);
        $builder->connect('/logoassets/catalog', ['controller' => 'LogoAssets', 'action' => 'catalog']);
        $builder->connect('/issuetracks/saveReply', ['controller' => 'IssueTracks', 'action' => 'saveReply']);

        // Logo DB layouts (Unity legacy casing)
        $builder->connect('/playerlogodbs/savePlayerlogodbLayout', ['controller' => 'PlayerLogoDbs', 'action' => 'savePlayerLogoDbLayout']);
        $builder->connect('/playerlogodbs/getPlayerlogodbLayout', ['controller' => 'PlayerLogoDbs', 'action' => 'getPlayerLogoDbLayout']);
        $builder->connect('/teamlogodbs/getTeamlogodbLayout', ['controller' => 'TeamLogoDbs', 'action' => 'getTeamLogoDbLayout']);
        $builder->connect('/teamlogodbs/saveteamlogodb', ['controller' => 'TeamLogoDbs', 'action' => 'saveTeamLogoDb']);

        // Phase 3 — Players
        $builder->connect('/userplayers/index/{userplayerId}', ['controller' => 'UserPlayers', 'action' => 'index'])
            ->setPass(['userplayerId'])
            ->setMethods(['POST']);
        $builder->connect('/userplayers/{userplayerId}', ['controller' => 'UserPlayers', 'action' => 'index'])
            ->setPass(['userplayerId'])
            ->setPatterns(['userplayerId' => '[0-9]+']);
        $builder->connect('/userplayers/userplayerinfo', ['controller' => 'UserPlayers', 'action' => 'userPlayerInfo']);
        $builder->connect('/userplayers/searchUserplayer', ['controller' => 'UserPlayers', 'action' => 'searchUserPlayer']);
        $builder->connect('/userplayers/playertraining', ['controller' => 'UserPlayers', 'action' => 'playerTraining']);
        $builder->connect('/userplayers/teamtraining', ['controller' => 'UserPlayers', 'action' => 'teamTraining']);
        $builder->connect('/userplayers/sellplayer', ['controller' => 'UserPlayers', 'action' => 'sellPlayer']);
        $builder->connect('/userplayers/sellplayerinauction', ['controller' => 'UserPlayers', 'action' => 'sellPlayerInAuction']);
        $builder->connect('/userplayers/cancelsellplayer', ['controller' => 'UserPlayers', 'action' => 'cancelSellPlayer']);
        $builder->connect('/userplayers/riddanceplayer', ['controller' => 'UserPlayers', 'action' => 'riddancePlayer']);
        $builder->connect('/userplayers/transferplayer', ['controller' => 'UserPlayers', 'action' => 'transferPlayer']);
        $builder->connect('/userplayers/healbydiamond', ['controller' => 'UserPlayers', 'action' => 'healByDiamond']);
        $builder->connect('/userplayers/changecapitan', ['controller' => 'UserPlayers', 'action' => 'changeCapitan']);
        $builder->connect('/userplayers/smartTraining', ['controller' => 'UserPlayers', 'action' => 'smartTraining']);
        $builder->connect('/userplayers/changeskill', ['controller' => 'UserPlayers', 'action' => 'changeSkill']);
        $builder->connect('/userplayers/playerlogofixer/{userplayerId}', ['controller' => 'UserPlayers', 'action' => 'playerLogoFixer'])
            ->setPass(['userplayerId'])
            ->setPatterns(['userplayerId' => '[0-9]+']);

        // Player logos (Unity legacy casing — get layout route is above with Teamlogodbs block)

        /*
         * ...and connect the rest of 'Pages' controller's URLs.
         */
        $builder->connect('/pages/*', 'Pages::display');

        /*
         * Connect catchall routes for all controllers.
         *
         * The `fallbacks` method is a shortcut for
         *
         * ```
         * $builder->connect('/{controller}', ['action' => 'index']);
         * $builder->connect('/{controller}/{action}/*', []);
         * ```
         *
         * You can remove these routes once you've connected the
         * routes you want in your application.
         */
        $builder->fallbacks();
    });

    /*
     * If you need a different set of middleware or none at all,
     * open new scope and define routes there.
     *
     * ```
     * $routes->scope('/api', function (RouteBuilder $builder): void {
     *     // No $builder->applyMiddleware() here.
     *
     *     // Parse specified extensions from URLs
     *     // $builder->setExtensions(['json', 'xml']);
     *
     *     // Connect API actions here.
     * });
     * ```
     */
};
