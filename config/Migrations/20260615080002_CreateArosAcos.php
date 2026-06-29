<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateArosAcos extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('aros_acos')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('aro_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('aco_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('_create', 'string', [
                'default' => '0',
                'limit' => 2,
                'null' => false,
            ])
            ->addColumn('_read', 'string', [
                'default' => '0',
                'limit' => 2,
                'null' => false,
            ])
            ->addColumn('_update', 'string', [
                'default' => '0',
                'limit' => 2,
                'null' => false,
            ])
            ->addColumn('_delete', 'string', [
                'default' => '0',
                'limit' => 2,
                'null' => false,
            ])
            ->addIndex(
                $this->index([
                        'aro_id',
                        'aco_id',
                    ])
                    ->setName('ARO_ACO_KEY')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('aco_id')
                    ->setName('idx_aco_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('aros_acos')->drop()->save();
    }
}
