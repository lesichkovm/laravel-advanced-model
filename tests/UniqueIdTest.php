<?php

namespace Lesichkovm\AdvancedModel\Tests;

use Lesichkovm\AdvancedModel\Tests\Models\SnakeUniqueIdModel;

class UniqueIdTest extends ModelTestCase
{
    public function test_unique_id_is_numeric()
    {
        $model = new SnakeUniqueIdModel();
        $model->name = 'Test';
        $model->save();

        $this->assertTrue(ctype_digit($model->id), 'HUID should be purely numeric');
    }

    public function test_unique_id_length_is_20()
    {
        $model = new SnakeUniqueIdModel();
        $model->name = 'Test';
        $model->save();

        $this->assertEquals(20, strlen($model->id));
    }

    public function test_unique_id_starts_with_date_prefix()
    {
        $model = new SnakeUniqueIdModel();
        $model->name = 'Test';
        $model->save();

        // First 14 chars should be YYYYMMDDHHMMSS
        $datePart = substr($model->id, 0, 14);
        $year  = substr($datePart, 0, 4);
        $month = substr($datePart, 4, 2);
        $day   = substr($datePart, 6, 2);

        $this->assertTrue(checkdate((int) $month, (int) $day, (int) $year), 'HUID date prefix should be valid date');
    }

    public function test_unique_ids_are_unique()
    {
        $ids = [];
        for ($i = 0; $i < 50; $i++) {
            $model = new SnakeUniqueIdModel();
            $model->name = "Test $i";
            $model->save();
            $ids[] = $model->id;
        }

        $this->assertEquals(50, count(array_unique($ids)));
    }
}
