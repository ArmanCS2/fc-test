<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateMatchEvents extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('match_events')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('match_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('userplayer_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('team_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('type', 'string', [
                'default' => 'goal',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('owngoal', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('bothcard', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('duration', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('time', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addIndex(
                $this->index('match_id')
                    ->setName('match_id')
            )
            ->addIndex(
                $this->index('userplayer_id')
                    ->setName('userplayer_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('match_events')->drop()->save();
    }
}
