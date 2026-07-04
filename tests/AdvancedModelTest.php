<?php

use Orchestra\Testbench\TestCase;

class AdvancedModelTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Setup simple database for testing
        $this->app['config']->set('database.default', 'testbench');
        $this->app['config']->set('database.connections.testbench', [
            'driver'   => 'sqlite',
            'database' => ':memory:',
            'prefix'   => '',
        ]);

        $this->setUpDatabase();
    }

    protected function setUpDatabase()
    {
        $this->app['db']->connection()->getSchemaBuilder()->create('test_models', function ($table) {
            $table->string('Id')->primary();
            $table->string('name')->nullable();
            $table->timestamps();
            $table->timestamp('DeletedAt')->nullable();
        });

        $this->app['db']->connection()->getSchemaBuilder()->create('snake_models', function ($table) {
            $table->string('id')->primary();
            $table->string('name')->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });
    }

    public function test_camel_case_model_generates_uuid()
    {
        $model = new class extends AdvancedCamelCaseModel {
            protected $table = 'test_models';
            public $useUuid = true;
        };

        $model->name = 'Test UUID';
        $model->save();

        $this->assertNotNull($model->Id);
        $this->assertMatchesRegularExpression('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $model->Id);
    }

    public function test_camel_case_model_generates_human_friendly_unique_id()
    {
        $model = new class extends AdvancedCamelCaseModel {
            protected $table = 'test_models';
            public $useUniqueId = true;
        };

        $model->name = 'Test UniqueID';
        $model->save();

        $this->assertNotNull($model->Id);
        // HUID format: date('YmdHis') . substr(microtime(), 2, 6) -> approx 20 digits
        $this->assertMatchesRegularExpression('/^\d{20}$/', $model->Id);
    }

    public function test_snake_case_model_generates_uuid()
    {
        $model = new class extends AdvancedSnakeCaseModel {
            protected $table = 'snake_models';
            public $useUuid = true;
        };

        $model->name = 'Test Snake UUID';
        $model->save();

        $this->assertNotNull($model->id);
        $this->assertMatchesRegularExpression('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $model->id);
    }
}
