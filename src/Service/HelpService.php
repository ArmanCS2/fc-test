<?php
declare(strict_types=1);

namespace App\Service;

class HelpService
{
    public function getHelp(): array
    {
        $topics=array(
            'start'=>array(
                'logo'=>'quick-start-icon',
                'title'=>__('start-title'),
                'desc'=>__('start-desc'),
                'content'=>array(
                    __('what is secure margin?')=>array(__('what is secure margin answer.'),'secure_margin'),
                    __('i need more help what should i do?')=>array(__('more help answer')),
                    __('how to win games?')=>array(__('how to win games answer')),
                )
            ),
            'league'=>array(
                'desc'=>__('league-desc'),
                'logo'=>'bazihayelig-icon',
                'title'=>__('league-title'),
                'content'=>array(
                    __('what is league? how games are managed?')=>array(__('what is league answer')),
                    __('what is training group?')=>array(__('what is training group answer')),
                    __('what happen at the end of league?')=>array(__('what happen at the end of league answer')),
                    __('what happen after each game?')=>array(__('what happen at the end of each game')),
                )
            ),
            'knockout'=>array(
                'desc'=>__('knockout-desc'),
                'logo'=>'jamehazfi-icon',
                'title'=>__('knockout-title'),
                'content'=>array(
                    __('how to progress in knockout cup?')=>array(__('progress in knockout answer')),
                    __('what happen at the end of knockout games?')=>array(__('what happen at the end of knockout answer')),

                )
            ),
            'friendly'=>array(
                'desc'=>__('friendly-desc'),
                'logo'=>'bazidoostaneh-icon',
                'title'=>__('friendly-title'),
                'content'=>array(
                    __('how to create a friendly match?')=>array(__('friendly match creation answer.')),
                    __('what happen after each friendly match to my game')=>array(__('explain what happen after each friendly match')),
                )
            ),

            'fan'=>array(
                'desc'=>__('fan-desc'),
                'logo'=>'fans-icon',
                'title'=>__('fan-title'),
                'content'=>array(
                    __('what is fan satisfaction and what is its effect on my team performance?')=>array(__('fan satisfaction explained'),'fan_satisfaction')
                )
            ),

            'online'=>array(
                'desc'=>__('online-desc'),
                'logo'=>'online-game-icon',
                'title'=>__('online-title'),
                'content'=>array(
                    __('what are diffrent parts of online game?')=>array(__('online game parts answer')),
                    __('how to change my team formation during game?')=>array(__('how to change formation answer')),
                    __('what happen if i am not available at the time of game?')=>array(__('what happen if i am not available at the time of game answer'))
                )
            ),

            'staffmanager'=>array(
                'desc'=>__('staffmanager-desc'),
                'logo'=>'staffs-icon',
                'title'=>__('staffmanager-title'),
                'content'=>array(
                    __('what is coach responsibility?')=>array(__('coach responsibility')),
                    __('what is trainer responsibility')=>array(__('trainer responsibility')),
                    __('what is doctor responsibility')=>array(__('doctor responsibility')),
                    __('what is budybuilding responsibility?')=>array(__('budy building responsibility')),
                    __('what is transfer manager responsibility?')=>array(__('transfer manager responsibility')),
                    __('what is academi coach responsibility')=>array(__('academi coach responsibility'))
                )
            ),

            'buildingmanager'=>array(
                'desc'=>__('buildingmanager-desc'),
                'logo'=>'buildings-icon',
                'title'=>__('buildingmanager-title'),
                'content'=>array(
                    __('how can i have better buildings?')=>array(__('buy building explain')),
                    __('what is stadium building and how can i upgrade it?')=>array(__('upgrade stadium answer'),'stadium'),
                    __('what is hospital?')=>array(__('hospital explain')),
                    __('what is transport building')=>array(__('transport building explain')),
                    __('what is youth academi?')=>array(__('youth academi explain')),
                    __('what is R&D building')=>array(__('R&D explain')),
                    __('what is managment building')=>array(__('managment building explain')),
                    __('what is transfer building')=>array(__('transfer building explain')),
                )
            ),
            'finance'=>array(
                'desc'=>__('finance-desc'),
                'logo'=>'hesabdari-icon',
                'title'=>__('finance-title'),
                'content'=>array(
                    __('how to gain diamond?')=>array(__('how to gain diamond answer')),
                    __('how to gain coin?')=>array(__('how to gain coin')),
                    __('what are maintenace coin?')=>array(__('maintanace coin explain'))
                )
            ),
            'sponsor'=>array(
                'desc'=>__('sponsor-desc'),
                'logo'=>'contract-icon',
                'title'=>__('sponsor-title'),
                'content'=>array(
                    __('what are diffrent contracts?')=>array(__('diffrent contracts explain')),
                    __('how long sponsor continue?')=>array(__('long sponsor explain'))
                )
            ),
            'tactic'=>array(
                'desc'=>__('tactic-desc'),
                'logo'=>'menu-tactic-icon',
                'title'=>__('tactic-title'),
                'content'=>array(
                    __('how to choose tactic')=>array(__('tactic selection')),
                    __('how to substitue player')=>array(__('substituation explain')),
                    __('what is advance section in tactic?')=>array(__('advance tactic')),
                    __('what is caption effect?')=>array(__('caption effect')),
                    __('why my players go out of formation')=>array(__('go out of formation'))
                )
            ),

            'train'=>array(
                'desc'=>__('train-desc'),
                'logo'=>'menu-training-icon',
                'title'=>__('train-title'),
                'content'=>array(
                    __('what is train effect on players?')=>array(__('train effect explain')),
                    __('what is team train and player train?')=>array(__('team train and player train explain')),
                    __('what skills can improve with trainig?')=>array(__('trained skill trains')),
                    __('how train time calculated?')=>array(__('train time calculation')),
                    __('why train has diffrent effect on players?')=>array(__('train effect on players')),
                    __('what is train effect amount')=>array(__('train effect amount '))
                )
            ),

            'players'=>array(
                'desc'=>__('players-desc'),
                'logo'=>'takhassosi-icon',
                'title'=>__('players-title'),
                'content'=>array(
                    __('what are general and special skills?')=>array(__('general and special skills explain')),
                    __('what is general skill?')=>array(__('general skill explain')),
                    __('what is special skill')=>array(__('special skill explain')),
                    __('what is red and yellow card effect')=>array(__('card explain')),
                    __('what is injury effect?')=>array(__('injury effect explain')),
                    __('what are player states at the end of league')=>array(__('player state at the end of league')),
                    __('when my player retire')=>array(__('player retire explain')),
                )
            ),
            'transfer'=>array(
                'desc'=>__('transfer-desc'),
                'logo'=>'menu-transfer-icon',
                'title'=>__('transfer-title'),
                'content'=>array(
                    __('how to put a playe for sell')=>array(__('sell player explain')),
                    __('why transfer costs some coin')=>array(__('transfer coin explain'))
                )
            ),

            'youth'=>array(
                'desc'=>__('youth-desc'),
                'logo'=>'youth-icon',
                'title'=>__('youth-title'),
                'content'=>array(
                    __('why i cant add youth player?')=>array(__('youth player explain')),
                    __('how to add youth player?')=>array(__('add youth player explain')),
                    __('what is youth coach and youth building effect')=>array(__('youth building effect')),
                    __('how long players can stay in youth club')=>array(__('player in  youth club effect')),
                    __('add youth player instead of retired')=>array(__('youth player retired')),
                )
            ),

            'result'=>array(
                'desc'=>__('result-desc'),
                'logo'=>'menu-result-icon',
                'title'=>__('result-title'),
                'content'=>array(
                    __('can i see other team results?')=>array(__('other team result')),
                    __('what can be seen in result')=>array(__('result contain explain')),
                )
            ),

            'bank'=>array(
                'desc'=>__('bank-desc'),
                'logo'=>'menu-bank-icon',
                'title'=>__('bank-title'),
                'content'=>array(
                    __('how to track income and charges?')=>array(__('income and charge explain')),
                    __('how to increase diamond in bank?')=>array(__('bank increase diamond')),
                    __('how to increase R&D?')=>array(__('increase R&D explain')),
                )
            ),

            'tasks'=>array(
                'desc'=>__('tasks-desc'),
                'logo'=>'menu-mission-icon',
                'title'=>__('tasks-title'),

            ),
            'ranking'=>array(
                'desc'=>__('ranking-desc'),
                'logo'=>'ranking-icon',
                'title'=>__('ranking-title'),
                'content'=>array(
                    __('how to increase my points?')=>array(__('increase point explain')),
                    __('how ranking calculate?')=>array(__('ranking calculate explain')),
                    __('what is weekly ranking effect?')=>array(__('weekly ranking effect')),
                    __('how to gain cup in game?')=>array(__('gain cup in game')),
                )
            ),
            'faq'=>array(
                'desc'=>__('faq-desc'),
                'logo'=>'faq-icon',
                'title'=>__('faq-title'),
                'content'=>array(
                    __('what are incomes from friendly match?')=>array(__('income from friendly explain')),
                    __('is it possible to cancel friendly match?')=>array(__('no you could not cancel friendly match')),
                    __('what is friendly match effect on morality?')=>array(__('friendly match effect explain')),
                    __('how many friendly match possible in each day?')=>array(__('max game in each day')),
                    __('how to increase fans')=>array(__('increase fan explain')),
                    __('why 4 min is not equal to 4 point')=>array(__('is 4 min train equal to 4 point explain')),
                    __('how to participate in tournament?')=>array(__('how to exit tournament')),
                    __('where daily costs and incomes go')=>array(__('income and daily costs position explain')),
                    __('is it possible to change player face and shirts ?')=>array(__('change shirt and face explain')),
                    __('does injured player cure automatically?')=>array(__('player cure automatically')),
                    __('why player morality does not go?')=>array(__('change morality')),
                    __('how can we train player?')=>array(__('train explain')),
                )
            )

        );
        return $topics;
    }
}