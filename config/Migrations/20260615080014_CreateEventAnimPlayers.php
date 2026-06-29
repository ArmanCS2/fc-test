<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateEventAnimPlayers extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('event_anim_players')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('position', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('foot', 'string', [
                'default' => 'r',
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('pspeed', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('pacc', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('speed', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('power', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('accuracy', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('dexterity', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('placekick', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('tackling', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('curve', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('balance', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('amenity', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('control', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('marking', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('playmaking', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('teamwork', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('stamina', 'smallinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('confidence', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('wfaccuracy', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('wfusage', 'smallinteger', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('talent', 'tinyinteger', [
                'default' => '7',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('gktake', 'integer', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('gkthrow', 'integer', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('gkhandle', 'integer', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('gkreflex', 'integer', [
                'default' => '40',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('form', 'smallinteger', [
                'default' => '3',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('cond', 'smallinteger', [
                'default' => '100',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('iscaptain', 'boolean', [
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('event_anim_players')->drop()->save();
    }
}
