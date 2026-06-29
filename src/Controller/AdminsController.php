<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;

class AdminsController extends AppController
{
    use AdminWebTrait;

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->viewBuilder()->setLayout('admin');
    }

    public function index()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }
    }

    public function getuserinfo()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }
    }

    public function getmatchinfo()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }
    }

    public function paymentlist()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }
    }

    public function paymentstatus()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }
    }

    public function support()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }
    }

    public function issueCategorySettings()
    {
        if ($this->setupAdminWeb(true) === false) {
            return;
        }
    }

    public function leaguesetting()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }
    }

    public function matchsetting()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }
    }

    public function test()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }
    }

    public function search()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }
    }

    public function balance()
    {
        if ($this->setupAdminWeb() === false) {
            return;
        }

        $userPlayers = $this->fetchTable('UserPlayers')->find()
            ->where(['team_id' => 1])
            ->enableHydration(false)
            ->all()
            ->toList();

        $data = [
            'userBuildings' => [
                'stadia'           => $this->allRows('Stadia'),
                'parking'          => $this->allRows('Parkings'),
                'museum'           => $this->allRows('Museums'),
                'pitchgrass'       => $this->allRows('PitchGrasses'),
                'restaurant'       => $this->allRows('Restaurants'),
                'scoreboard'       => $this->allRows('Scoreboards'),
                'dressing'         => $this->allRows('Dressings'),
                'seat'             => $this->allRows('Seats'),
                'trainingground'   => $this->allRows('TrainingGrounds'),
                'transferbuilding' => $this->allRows('TransferBuildings'),
                'hospital'         => $this->allRows('Hospitals'),
                'rnd'              => $this->allRows('Rnds'),
                'transport'        => $this->allRows('Transports'),
                'managebuilding'   => $this->allRows('ManageBuildings'),
            ],
            'userStaff' => [
                'trainer'             => $this->allRows('Trainers'),
                'assistantcoach'      => $this->allRows('AssistantCoaches'),
                'doctor'              => $this->allRows('Doctors'),
                'bodybuildingtrainer' => $this->allRows('BodybuildingTrainers'),
                'transfermanager'     => $this->allRows('TransferManagers'),
                'coachacademy'        => $this->allRows('CoachAcademies'),
            ],
            'userPlayer' => $this->wrapLegacyRows($userPlayers, 'Userplayer'),
        ];

        $this->set('response', [
            'status'  => 'success',
            'data'    => $data,
            'message' => __('Done'),
        ]);
    }

    public function userPlayer()
    {
        if (!$this->requireAdminStaff()) {
            return;
        }

        $rows = $this->fetchTable('UserPlayers')->find()
            ->where(['team_id' => 1])
            ->enableHydration(false)
            ->all()
            ->toList();

        $this->jsonSuccess($this->wrapLegacyRows($rows, 'Userplayer'));
    }

    private function allRows(string $table): array
    {
        return $this->fetchTable($table)->find()
            ->enableHydration(false)
            ->all()
            ->toList();
    }
}
