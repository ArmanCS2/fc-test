<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUserPlayerLogos extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('user_player_logos')
            ->addColumn('userplayer_id', 'biginteger', [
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
            ->addIndex(
                $this->index('userplayer_id')
                    ->setName('userplayer_id')
                    ->setType('unique')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('user_player_logos')->drop()->save();
    }
}
