<?php

/**
 * This class is now deprecated.
 * Use AdvancedCamelCaseModel or AdvancedSnakeCaseModel
 * @deprecated 2020-06-08
 */
class AdvancedModel extends \Illuminate\Database\Eloquent\Model {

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

    /**
     * Boot the model and register the creating event hook for automatic ID generation.
     *
     * On model creation, if the model is not auto-incrementing:
     * - Generates a UUID v4 if $useUuid is true.
     * - Generates a HUID if $useUniqueId is true and the primary key is not already set.
     *
     * @return void
     */
    public static function boot() {
        parent::boot();
        static::creating(function ($model) {
            if ($model->incrementing == true) {
                return;
            }
            if ($model->useUuid) {
                $model->{$model->getKeyName()} = $model->generateUuid();
                return;
            }
            if ($model->useUniqueId) {
                if (is_null($model->{$model->getKeyName()})) {
                    $model->{$model->getKeyName()} = $model->generateUniqueId();
                }
                return;
            }
        });
    }

    /**
     * Calculate the number of chunks needed to process all records in batches.
     *
     * @param int $perChunk Number of records per chunk.
     * @return float The number of chunks (ceil of total / perChunk).
     */
    public static function chunks($perChunk) {
        $total = static::count();
        $numChunks = ceil($total / $perChunk);
        return $numChunks;
    }

    /**
     * Get the database connection name for this model.
     *
     * @return string|null The connection name, or null if using the default connection.
     */
    public static function getConnName() {
        $o = new static;
        return $o->connection;
    }

    /**
     * Get the database table name for this model.
     *
     * @return string The table name.
     */
    public static function getTableName() {
        return (new static)->getTable();
    }

    /**
     * Generate a Human-friendly Unique ID (HUID).
     *
     * Format: YYYYMMDDHHMMSS + 6 digits from microtime (20 characters total).
     * Example: 20170715081335698999
     *
     * @return string The generated HUID.
     */
    private function generateUniqueId() {
        return date('YmdHis') . substr(explode(" ", microtime())[0], 2, 6);
    }

    /**
     * Generate a UUID version 4 string.
     *
     * Format: xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx
     *
     * @return string The generated UUID v4.
     */
    function generateUuid() {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
    }
    
    /**
     * Soft-delete the model by setting the DELETED_AT column to the current timestamp.
     *
     * @return bool Whether the save was successful.
     */
    public function trash(){
        $deletedAtKey = self::DELETED_AT;
        $this->$deletedAtKey = date('Y-m-d H:i:s');
        return $this->save();
    }
    
    /**
     * Restore a soft-deleted model by clearing the DELETED_AT column.
     *
     * @return bool Whether the save was successful.
     */
    public function untrash(){
        $deletedAtKey = self::DELETED_AT;
        $this->$deletedAtKey = NULL;
        return $this->save();
    }

}
