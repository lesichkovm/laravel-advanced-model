<?php

namespace Lesichkovm\AdvancedModel\Tests;

use PHPUnit\Framework\TestCase;
use Illuminate\Database\Capsule\Manager as Capsule;

abstract class ModelTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Capsule::table('snake_models')->delete();
        Capsule::table('camel_models')->delete();
        Capsule::table('incrementing_models')->delete();
    }
}
