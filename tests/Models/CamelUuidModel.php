<?php

namespace Lesichkovm\AdvancedModel\Tests\Models;

class CamelUuidModel extends \AdvancedCamelCaseModel
{
    protected $table = 'camel_models';
    public $useUuid = true;
    protected $fillable = ['Id', 'Name', 'CreatedAt', 'UpdatedAt', 'DeletedAt'];
}
