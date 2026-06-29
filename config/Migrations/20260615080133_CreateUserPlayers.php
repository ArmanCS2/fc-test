<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateUserPlayers extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('user_players')
            ->addColumn('id', 'biginteger', [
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
            ->addColumn('player_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 45,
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
                'null' => true,
            ])
            ->addColumn('shirtnumber', 'smallinteger', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('foot', 'string', [
                'default' => 'r',
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('experience', 'float', [
                'default' => '0',
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('mentality', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('pacc', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('speed', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('power', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('accuracy', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('dexterity', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('placekick', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('tackling', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('curve', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('balance', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('amenity', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('control', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('marking', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('playmaking', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('gktake', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('gkreflex', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('gkhandle', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('gkthrow', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('teamwork', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('confidence', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('wfusage', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('stamina', 'decimal', [
                'default' => '40',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('talent', 'tinyinteger', [
                'default' => '7',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('salary', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('salary_time', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('form', 'decimal', [
                'default' => '3',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('cond', 'decimal', [
                'default' => '100',
                'limit' => 10,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('injury', 'float', [
                'default' => null,
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('startinjurytime', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('endinjurytime', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('suspended', 'boolean', [
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('location', 'string', [
                'default' => 'bench',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('placex', 'tinyinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('placey', 'tinyinteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('iscaptain', 'boolean', [
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('istrained', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('coin_price', 'biginteger', [
                'default' => '0',
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('diamond_price', 'smallinteger', [
                'default' => '0',
                'limit' => null,
                'null' => true,
                'signed' => true,
            ])
            ->addColumn('time', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('howmanytimeplayed', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('hasphoto', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('agechecker', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('isretired', 'boolean', [
                'default' => false,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('state', 'tinyinteger', [
                'default' => '1',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addIndex(
                $this->index('team_id')
                    ->setName('team_id')
            )
            ->addIndex(
                $this->index('injury')
                    ->setName('injury')
            )
            ->create();
    }

    public function down(): void
    {
        $this->table('user_players')->drop()->save();
    }
}
