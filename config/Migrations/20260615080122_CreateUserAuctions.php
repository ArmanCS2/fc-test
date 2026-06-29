<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUserAuctions extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('user_auctions')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('team_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('transfer_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addIndex(
                $this->index([
                        'transfer_id',
                        'team_id',
                    ])
                    ->setName('ux_transfer_team')
                    ->setType('unique')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('user_auctions')->drop()->save();
    }
}
