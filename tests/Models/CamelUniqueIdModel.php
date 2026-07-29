<?php

namespace Lesichkovm\AdvancedModel\Tests\Models;

class CamelUniqueIdModel extends \AdvancedCamelCaseModel
{
    protected $table = 'camel_models';
    public $useUniqueId = true;
    protected $fillable = ['Id', 'Name', 'CreatedAt', 'UpdatedAt', 'DeletedAt'];
}
