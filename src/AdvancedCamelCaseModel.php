<?php

/**
 * Advanced Eloquent model with CamelCase column naming.
 *
 * Uses CamelCase for the primary key and timestamp columns:
 * - Id (primary key)
 * - CreatedAt
 * - UpdatedAt
 * - DeletedAt (soft delete)
 *
 * Supports automatic primary key generation via UUIDs or Human-friendly Unique IDs (HUIDs).
 * Extend this class and set $useUuid or $useUniqueId to true, or enable $incrementing for auto-increment.
 *
 * Usage:
 * ```php
 * class MyModel extends \AdvancedCamelCaseModel {
 *     public $useUniqueId = true;
 * }
 * ```
 */
class AdvancedCamelCaseModel extends \Illuminate\Database\Eloquent\Model
{

    use AdvancedModelTrait;

    /** @var string The primary key column name. */
    protected $primaryKey = 'Id';

    /** @var bool Whether the primary key is auto-incrementing. Set to true for auto-increment PKs. */
    public $incrementing = false;

    /** @var bool Whether to maintain timestamp columns. */
    public $timestamps = true;

    /** @var bool Whether to auto-generate a UUID v4 for the primary key on create. */
    public $useUuid = false;

    /** @var bool Whether to auto-generate a Human-friendly Unique ID (HUID) for the primary key on create. */
    public $useUniqueId = false;

    /**
     * The name of the "created at" column.
     * @var string
     */
    const CREATED_AT = 'CreatedAt';

    /**
     * The name of the "updated at" column.
     * @var string
     */
    const UPDATED_AT = 'UpdatedAt';

    /**
     * The name of the "deleted at" column.
     * @var string
     */
    const DELETED_AT = 'DeletedAt';
}
