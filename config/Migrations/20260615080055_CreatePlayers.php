<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreatePlayers extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('players')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('type', 'smallinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('age', 'tinyinteger', [
                'default' => '20',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('position', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('foot', 'string', [
                'default' => 'r',
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('talent', 'tinyinteger', [
                'default' => '7',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('mentality', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('coin_price', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('diamond_price', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('pspeed', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('pacc', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('speed', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('power', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('accuracy', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('dexterity', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('placekick', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('tackling', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('curve', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('balance', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('amenity', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('control', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('marking', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('playmaking', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('gktake', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('gkreflex', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('gkhandle', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('gkthrow', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('teamwork', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('confidence', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('wfaccuracy', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('wfusage', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('stamina', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('potential', 'integer', [
                'default' => '30',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('salary', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('division', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('players')->drop()->save();
    }
}
