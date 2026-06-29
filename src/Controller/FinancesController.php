<?php
declare(strict_types=1);

namespace App\Controller;

class FinancesController extends AppController
{
    public function getFinance()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return;
        }

        $userId = (int)$identity->get('id');
        $type = preg_replace('/[^a-z_]/', '', (string)$this->request->getData('type'));
        $service = preg_replace('/[^a-zA-Z]/', '', (string)$this->request->getData('service'));
        $startDate = (int)$this->request->getData('startDate');
        $endDate = (int)$this->request->getData('endDate');
        $currency = preg_replace('/[^a-z]/', '', (string)$this->request->getData('currency'));

        $conditions = [
            'user_id' => $userId,
            'time >=' => $startDate,
            'time <=' => $endDate,
        ];

        if ($type === 'income') {
            $conditions['type'] = 'income';
        } elseif ($type === 'charge') {
            $conditions['type'] = 'charge';
        }

        if ($currency === 'coin') {
            $conditions['currency'] = 'coin';
        } elseif ($currency === 'diamond') {
            $conditions['currency'] = 'diamond';
        }

        $serviceMap = [
            'transferPlayer'      => 'transfer_player',
            'maintenanceBuilding' => 'maintenance_building',
            'salaryStaff'         => 'salary_staff',
            'salaryPlayer'        => 'salary_player',
            'employStaff'         => 'employ_staff',
            'buyBuilding'         => 'buy_building',
            'buyDiamond'          => 'buy_diamond',
            'stadiumIncome'       => 'stadium_income',
            'StadiumIncome'       => 'stadium_income',
        ];
        if (isset($serviceMap[$service])) {
            $conditions['service'] = $serviceMap[$service];
        }

        $rows = $this->fetchTable('Finances')->find()
            ->where($conditions)
            ->orderBy(['time' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($rows === []) {
            $this->jsonFail(__('There is no finance transaction to show'));
            return;
        }

        $this->jsonSuccess($rows);
    }
}
