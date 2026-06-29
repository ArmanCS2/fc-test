<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateEvents extends BaseMigration
{
    public bool $autoId = false;

    public function up(): void
    {
        $this->table('events')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('user_id', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('duration', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('avgstat', 'float', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->addColumn('verticalpos', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('horizontalpos', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('startactorside', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('startsubject', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('startobject', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('endactorside', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('startevent', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('startfoul', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('foulkicker', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('endevent', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('endsubject', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('endobject', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => true,
            ])
            ->addColumn('strategy', 'string', [
                'default' => 'default',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('ver', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('verify', 'tinyinteger', [
                'default' => '0',
                'limit' => null,
                'null' => false,
                'signed' => true,
            ])
            ->create();
    }

    public function down(): void
    {
        $this->table('events')->drop()->save();
    }
}
