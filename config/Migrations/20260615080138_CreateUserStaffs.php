<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUserStaffs extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('user_staffs')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('trainer_id', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('trainer_salary_time', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('assistantcoach_id', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('assistantcoach_salary_time', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('doctor_id', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('doctor_salary_time', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('bodybuildingtrainer_id', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('bodybuildingtrainer_salary_time', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('transfermanager_id', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('transfermanager_salary_time', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('coachacademy_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('coachacademy_salary_time', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addIndex(
                $this->index('user_id')
                    ->setName('user_id')
            )
            ->addIndex(
                $this->index('trainer_salary_time')
                    ->setName('idx_trainer_salary_time')
            )
            ->addIndex(
                $this->index('assistantcoach_salary_time')
                    ->setName('idx_assistantcoach_salary_time')
            )
            ->addIndex(
                $this->index('doctor_salary_time')
                    ->setName('idx_doctor_salary_time')
            )
            ->addIndex(
                $this->index('bodybuildingtrainer_salary_time')
                    ->setName('idx_bodybuildingtrainer_salary_time')
            )
            ->addIndex(
                $this->index('transfermanager_salary_time')
                    ->setName('idx_transfermanager_salary_time')
            )
            ->addIndex(
                $this->index('coachacademy_salary_time')
                    ->setName('idx_coachacademy_salary_time')
            )
            ->addIndex(
                $this->index('bodybuildingtrainer_id')
                    ->setName('bodybuildingtrainer_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('user_staffs')->drop()->save();
    }
}
