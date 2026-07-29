<?php

namespace Lesichkovm\AdvancedModel\Tests;

use Lesichkovm\AdvancedModel\Tests\Models\SnakeUuidModel;

class UuidTest extends ModelTestCase
{
    public function test_uuid_format()
    {
        $model = new SnakeUuidModel();
        $model->name = 'Test';
        $model->save();

        $uuid = $model->id;
        $this->assertEquals(36, strlen($uuid));
        $this->assertEquals('-', $uuid[8]);
        $this->assertEquals('-', $uuid[13]);
        $this->assertEquals('-', $uuid[18]);
        $this->assertEquals('-', $uuid[23]);
    }

    public function test_uuids_are_unique()
    {
        $ids = [];
        for ($i = 0; $i < 100; $i++) {
            $model = new SnakeUuidModel();
            $model->name = "Test $i";
            $model->save();
            $ids[] = $model->id;
        }

        $this->assertEquals(100, count(array_unique($ids)));
    }

    public function test_uuid_version_is_4()
    {
        $model = new SnakeUuidModel();
        $model->name = 'Test';
        $model->save();

        // The 14th character (index 13 is '-', index 14 is version) should be '4'
        $this->assertEquals('4', $model->id[14]);
    }
}
