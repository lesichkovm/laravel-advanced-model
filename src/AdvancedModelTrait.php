<?php

/**
 * Trait providing advanced model functionality including automatic primary key
 * generation (UUID or HUID), chunk counting, soft-delete helpers, and metadata accessors.
 *
 * Used by AdvancedCamelCaseModel and AdvancedSnakeCaseModel.
 */
trait AdvancedModelTrait{

    /**
     * Boot the trait and register the creating event hook for automatic ID generation.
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
        $deletedAtKey = static::DELETED_AT;
        $this->$deletedAtKey = date('Y-m-d H:i:s');
        return $this->save();
    }
    
    /**
     * Restore a soft-deleted model by clearing the DELETED_AT column.
     *
     * @return bool Whether the save was successful.
     */
    public function untrash(){
        $deletedAtKey = static::DELETED_AT;
        $this->$deletedAtKey = NULL;
        return $this->save();
    }
}