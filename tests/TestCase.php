<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    protected function setUpTraits(): array
    {
        $connection = DB::connection();

        if (! app()->environment('testing')
            || app()->configurationIsCached()
            || $connection->getDriverName() !== 'mysql'
            || $connection->getDatabaseName() !== 'inventory_admin_test'
            || $connection->selectOne('SELECT DATABASE() AS name')->name !== 'inventory_admin_test') {
            throw new RuntimeException('Tes fitur membutuhkan database MySQL terisolasi inventory_admin_test.');
        }

        return parent::setUpTraits();
    }
}
