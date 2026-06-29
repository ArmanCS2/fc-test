<?php
declare(strict_types=1);

namespace App\Controller;

class UserInfosController extends AppController
{
    public function updateUserInfo()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('not logged in');

            return;
        }

        $userId = (int)$identity->get('id');

        $name      = (string)($this->request->getData('name')     ?? '');
        $family    = (string)($this->request->getData('family')   ?? '');
        $sex       = (int)($this->request->getData('sex')         ?? 0);
        $birthday  = (int)($this->request->getData('birthday')    ?? 0);
        $cellphone = (string)($this->request->getData('cellphone') ?? '');
        $address   = (string)($this->request->getData('address')  ?? '');
        $country   = (string)($this->request->getData('country')  ?? '');
        $language  = (string)($this->request->getData('lang')     ?? '');

        $this->fetchTable('UserInfos')->upsertInfo([
            'user_id'   => $userId,
            'name'      => $name,
            'family'    => $family,
            'sex'       => $sex,
            'birthday'  => $birthday,
            'cellphone' => $cellphone,
            'address'   => $address,
            'country'   => $country,
        ]);

        if ($language !== '') {
            $this->fetchTable('Users')->setLanguage($userId, $language);
        }

        $this->jsonSuccess(null);
    }
}
