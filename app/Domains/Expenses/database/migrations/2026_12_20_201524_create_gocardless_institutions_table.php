<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gocardless_institutions', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->string('external_id', 50);
            $table->string('name', 128);
            $table->string('bic', 11);
            $table->boolean('has_logo');
            $table->unsignedInteger('transaction_days');
            $table->unsignedInteger('expiration_days');
            $table->timestamps();
        });
    }
};
