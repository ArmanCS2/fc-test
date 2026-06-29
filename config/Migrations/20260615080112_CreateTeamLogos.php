<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateTeamLogos extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('team_logos')
            ->addColumn('user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('data', 'text', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('layout_data', 'text', [
                'default' => null,
                'limit' => 16777215,
                'null' => true,
            ])
            ->addColumn('layout_version', 'smallinteger', [
                'default' => '1',
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('updated_at', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('ismobile', 'boolean', [
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index('user_id')
                    ->setName('user_id')
                    ->setType('unique')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('team_logos')->drop()->save();
    }
}
