<?php

/**
 * Advanced Eloquent model with snake_case column naming (Laravel's default convention).
 *
 * Uses snake_case for the primary key and timestamp columns:
 * - id (primary key)
 * - created_at
 * - updated_at
 * - deleted_at (soft delete)
 *
 * Supports automatic primary key generation via UUIDs or Human-friendly Unique IDs (HUIDs).
 * Extend this class and set $useUuid or $useUniqueId to true, or enable $incrementing for auto-increment.
 *
 * Usage:
 * ```php
 * class MyModel extends \AdvancedSnakeCaseModel {
 *     public $useUniqueId = true;
 * }
 * ```
 */
class AdvancedSnakeCaseModel extends \Illuminate\Database\Eloquent\Model
{

    use AdvancedModelTrait;

    /** @var string The primary key column name. */
    protected $primaryKey = 'id';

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
    const CREATED_AT = 'created_at';

    /**
     * The name of the "updated at" column.
     * @var string
     */
    const UPDATED_AT = 'updated_at';

    /**
     * The name of the "deleted at" column.
     * @var string
     */
    const DELETED_AT = 'deleted_at';
}
