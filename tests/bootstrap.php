<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;

$capsule = new Capsule;
$capsule->addConnection([
    'driver'    => 'sqlite',
    'database'  => ':memory:',
    'prefix'    => '',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

// Set up event dispatcher for model events
$events = new \Illuminate\Events\Dispatcher($capsule->getContainer());
\Illuminate\Database\Eloquent\Model::setEventDispatcher($events);

// Create snake_case test table
Capsule::schema()->create('snake_models', function (Blueprint $table) {
    $table->string('id')->primary();
    $table->string('name')->nullable();
    $table->timestamp('created_at')->nullable();
    $table->timestamp('updated_at')->nullable();
    $table->timestamp('deleted_at')->nullable();
});

// Create camel_case test table
Capsule::schema()->create('camel_models', function (Blueprint $table) {
    $table->string('Id')->primary();
    $table->string('Name')->nullable();
    $table->timestamp('CreatedAt')->nullable();
    $table->timestamp('UpdatedAt')->nullable();
    $table->timestamp('DeletedAt')->nullable();
});

// Create incrementing test table
Capsule::schema()->create('incrementing_models', function (Blueprint $table) {
    $table->increments('id');
    $table->string('name')->nullable();
    $table->timestamp('created_at')->nullable();
    $table->timestamp('updated_at')->nullable();
    $table->timestamp('deleted_at')->nullable();
});
