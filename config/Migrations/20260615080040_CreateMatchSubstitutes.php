<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateMatchSubstitutes extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('match_substitutes')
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
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('team_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('userplayer_id_bench', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('userplayer_id_in', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('side', 'char', [
                'default' => null,
                'limit' => 4,
                'null' => false,
            ])
            ->addColumn('time', 'smallinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addIndex(
                $this->index('match_id')
                    ->setName('match_id')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('match_substitutes')->drop()->save();
    }
}
