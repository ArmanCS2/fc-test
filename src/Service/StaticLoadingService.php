<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Datasource\ConnectionManager;

class StaticLoadingService
{
    public function load(): array
    {
        $conn = ConnectionManager::get('game');

        return [
            'building' => [
                'Stadium'        => $this->loadStadiums($conn),
                'Hospital'       => $conn->execute('SELECT * FROM hospitals ORDER BY id')->fetchAll('assoc'),
                'Transport'      => $conn->execute('SELECT * FROM transports ORDER BY id')->fetchAll('assoc'),
                'Youthacademy'   => $conn->execute('SELECT * FROM youth_academies ORDER BY id')->fetchAll('assoc'),
                'Rnd'            => $conn->execute('SELECT * FROM rnds ORDER BY id')->fetchAll('assoc'),
                'Managebuilding' => $conn->execute('SELECT * FROM manage_buildings ORDER BY id')->fetchAll('assoc'),
                'Transferbuilding' => $conn->execute('SELECT * FROM transfer_buildings ORDER BY id')->fetchAll('assoc'),
                'Trainingground' => $conn->execute('SELECT * FROM training_grounds ORDER BY id')->fetchAll('assoc'),
            ],
            'staff' => [
                'Trainer'             => StaffCatalogService::formatList($conn->execute('SELECT * FROM trainers ORDER BY id')->fetchAll('assoc'), 'Trainer'),
                'Assistantcoach'      => StaffCatalogService::formatList($conn->execute('SELECT * FROM assistant_coaches ORDER BY id')->fetchAll('assoc'), 'Assistantcoach'),
                'Doctor'              => StaffCatalogService::formatList($conn->execute('SELECT * FROM doctors ORDER BY id')->fetchAll('assoc'), 'Doctor'),
                'Bodybuildingtrainer' => StaffCatalogService::formatList($conn->execute('SELECT * FROM bodybuilding_trainers ORDER BY id')->fetchAll('assoc'), 'Bodybuildingtrainer'),
                'Transfermanager'     => StaffCatalogService::formatList($conn->execute('SELECT * FROM transfer_managers ORDER BY id')->fetchAll('assoc'), 'Transfermanager'),
                'Coachacademy'        => StaffCatalogService::formatList($conn->execute('SELECT * FROM coach_academies ORDER BY id')->fetchAll('assoc'), 'Coachacademy'),
            ],
            'sponsor' => $conn->execute('SELECT * FROM sponsors ORDER BY id')->fetchAll('assoc'),
        ];
    }

    private function loadStadiums($conn): array
    {
        $stadiums     = $conn->execute('SELECT * FROM stadia ORDER BY id')->fetchAll('assoc');
        $pitchGrasses = $conn->execute('SELECT * FROM pitch_grasses ORDER BY stadium_id, id')->fetchAll('assoc');
        $dressings    = $conn->execute('SELECT * FROM dressings ORDER BY stadium_id, id')->fetchAll('assoc');
        $museums      = $conn->execute('SELECT * FROM museums ORDER BY stadium_id, id')->fetchAll('assoc');
        $restaurants  = $conn->execute('SELECT * FROM restaurants ORDER BY stadium_id, id')->fetchAll('assoc');
        $scoreboards  = $conn->execute('SELECT * FROM scoreboards ORDER BY stadium_id, id')->fetchAll('assoc');
        $parkings     = $conn->execute('SELECT * FROM parkings ORDER BY stadium_id, id')->fetchAll('assoc');
        $seats        = $conn->execute('SELECT * FROM seats ORDER BY stadium_id, id')->fetchAll('assoc');

        $sub = [
            'Pitchgrass'  => $this->groupByStadiumId($pitchGrasses),
            'Dressing'    => $this->groupByStadiumId($dressings),
            'Museum'      => $this->groupByStadiumId($museums),
            'Restaurant'  => $this->groupByStadiumId($restaurants),
            'Scoreboard'  => $this->groupByStadiumId($scoreboards),
            'Parking'     => $this->groupByStadiumId($parkings),
            'Seat'        => $this->groupByStadiumId($seats),
        ];

        $result = [];
        foreach ($stadiums as $stadium) {
            $sid = (int)$stadium['id'];
            $flat = $stadium;
            foreach ($sub as $key => $byId) {
                $flat[$key] = $byId[$sid] ?? [];
            }
            $result[] = $flat;
        }

        return StadiumCatalogService::wrapRows($result);
    }

    private function groupByStadiumId(array $rows): array
    {
        $out = [];
        foreach ($rows as $row) {
            $out[(int)$row['stadium_id']][] = $row;
        }
        return $out;
    }
}
