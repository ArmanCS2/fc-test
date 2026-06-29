<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateEventPlayers extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('event_players')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('event_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('eventanimplayer_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('gname', 'text', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('importance', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('verticalpos', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('horizontalpos', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('event_id')
                    ->setName('event_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('event_players')->drop()->save();
    }
}
