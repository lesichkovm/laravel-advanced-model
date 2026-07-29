<?php

namespace Lesichkovm\AdvancedModel\Tests;

use Lesichkovm\AdvancedModel\Tests\Models\SnakeUniqueIdModel;
use Lesichkovm\AdvancedModel\Tests\Models\SnakeUuidModel;
use Lesichkovm\AdvancedModel\Tests\Models\SnakeIncrementingModel;

class SnakeCaseModelTest extends ModelTestCase
{
    public function test_unique_id_is_generated_on_create()
    {
        $model = new SnakeUniqueIdModel();
        $model->name = 'Test';
        $model->save();

        $this->assertNotEmpty($model->id);
        $this->assertEquals(20, strlen($model->id));
        $this->assertTrue(ctype_digit($model->id));
    }

    public function test_uuid_is_generated_on_create()
    {
        $model = new SnakeUuidModel();
        $model->name = 'Test';
        $model->save();

        $this->assertNotEmpty($model->id);
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/',
            $model->id
        );
    }

    public function test_incrementing_model_does_not_generate_id()
    {
        $model = new SnakeIncrementingModel();
        $model->name = 'Test';
        $model->save();

        $this->assertNotEmpty($model->id);
        $this->assertTrue(is_int($model->id) || ctype_digit((string) $model->id));
    }

    public function test_pre_assigned_id_is_not_overwritten()
    {
        $model = new SnakeUniqueIdModel();
        $model->id = '12345678901234567890';
        $model->name = 'Test';
        $model->save();

        $this->assertEquals('12345678901234567890', $model->id);
    }

    public function test_trash_and_untrash()
    {
        $model = new SnakeUniqueIdModel();
        $model->name = 'Test';
        $model->save();

        $this->assertNull($model->deleted_at);

        $model->trash();
        $this->assertNotNull($model->deleted_at);

        $model->untrash();
        $this->assertNull($model->deleted_at);
    }

    public function test_chunks()
    {
        for ($i = 0; $i < 10; $i++) {
            $m = new SnakeUniqueIdModel();
            $m->name = "Test $i";
            $m->save();
        }

        $this->assertEquals(2, SnakeUniqueIdModel::chunks(5));
        $this->assertEquals(4, SnakeUniqueIdModel::chunks(3));
    }

    public function test_get_table_name()
    {
        $this->assertEquals('snake_models', SnakeUniqueIdModel::getTableName());
    }

    public function test_get_conn_name()
    {
        $this->assertNull(SnakeUniqueIdModel::getConnName());
    }

    public function test_timestamps_are_set_on_create()
    {
        $model = new SnakeUniqueIdModel();
        $model->name = 'Test';
        $model->save();

        $this->assertNotNull($model->created_at);
        $this->assertNotNull($model->updated_at);
    }
}
