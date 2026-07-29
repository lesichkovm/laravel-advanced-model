<?php

namespace Lesichkovm\AdvancedModel\Tests\Models;

class SnakeIncrementingModel extends \AdvancedSnakeCaseModel
{
    protected $table = 'incrementing_models';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['name', 'created_at', 'updated_at', 'deleted_at'];
}
