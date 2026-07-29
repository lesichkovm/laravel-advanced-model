<?php

namespace Lesichkovm\AdvancedModel\Tests;

use Lesichkovm\AdvancedModel\Tests\Models\CamelUniqueIdModel;
use Lesichkovm\AdvancedModel\Tests\Models\CamelUuidModel;

class CamelCaseModelTest extends ModelTestCase
{
    public function test_unique_id_is_generated_on_create()
    {
        $model = new CamelUniqueIdModel();
        $model->Name = 'Test';
        $model->save();

        $this->assertNotEmpty($model->Id);
        $this->assertEquals(20, strlen($model->Id));
        $this->assertTrue(ctype_digit($model->Id));
    }

    public function test_uuid_is_generated_on_create()
    {
        $model = new CamelUuidModel();
        $model->Name = 'Test';
        $model->save();

        $this->assertNotEmpty($model->Id);
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/',
            $model->Id
        );
    }

    public function test_pre_assigned_id_is_not_overwritten()
    {
        $model = new CamelUniqueIdModel();
        $model->Id = '12345678901234567890';
        $model->Name = 'Test';
        $model->save();

        $this->assertEquals('12345678901234567890', $model->Id);
    }

    public function test_trash_and_untrash()
    {
        $model = new CamelUniqueIdModel();
        $model->Name = 'Test';
        $model->save();

        $this->assertNull($model->DeletedAt);

        $model->trash();
        $this->assertNotNull($model->DeletedAt);

        $model->untrash();
        $this->assertNull($model->DeletedAt);
    }

    public function test_get_table_name()
    {
        $this->assertEquals('camel_models', CamelUniqueIdModel::getTableName());
    }

    public function test_timestamps_are_set_on_create()
    {
        $model = new CamelUniqueIdModel();
        $model->Name = 'Test';
        $model->save();

        $this->assertNotNull($model->CreatedAt);
        $this->assertNotNull($model->UpdatedAt);
    }
}
