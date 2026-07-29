<?php

namespace Lesichkovm\AdvancedModel\Tests\Models;

class SnakeUniqueIdModel extends \AdvancedSnakeCaseModel
{
    protected $table = 'snake_models';
    public $useUniqueId = true;
    protected $fillable = ['id', 'name', 'created_at', 'updated_at', 'deleted_at'];
}
