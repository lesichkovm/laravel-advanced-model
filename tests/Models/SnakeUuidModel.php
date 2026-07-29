<?php

namespace Lesichkovm\AdvancedModel\Tests\Models;

class SnakeUuidModel extends \AdvancedSnakeCaseModel
{
    protected $table = 'snake_models';
    public $useUuid = true;
    protected $fillable = ['id', 'name', 'created_at', 'updated_at', 'deleted_at'];
}
