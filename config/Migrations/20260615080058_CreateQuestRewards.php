<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateQuestRewards extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('quest_rewards')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('quest_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('reward', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('rewardamount', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('quest_rewards')->drop()->save();
    }
}
