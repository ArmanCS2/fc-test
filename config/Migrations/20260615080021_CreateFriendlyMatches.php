<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateFriendlyMatches extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('friendly_matches')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('from_team_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('to_team_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('match_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('time', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('state', 'string', [
                'default' => 'pending',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index('to_team_id')
                    ->setName('FK_FRIENDLY_REFERENCE_USERS')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('friendly_matches')->drop()->save();
    }
}
