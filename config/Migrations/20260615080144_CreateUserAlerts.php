<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Legacy Cake2 table `useralerts` (not snake_case — optional on some DBs).
 * @see footballclub/fc/app/Model/Useralert.php
 */
class CreateUserAlerts extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        if ($this->hasTable('useralerts')) {
            return;
        }

        $this->table('useralerts')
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
            ->addColumn('emailsubject', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('emailtemplate', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('sendtype', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('alerttype', 'tinyinteger', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('state', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addIndex(
                $this->index('user_id')
                    ->setName('user_id')
            )
            ->create();
    }

    public function down(): void
    {
        if ($this->hasTable('useralerts')) {
            $this->table('useralerts')->drop()->save();
        }
    }
}
