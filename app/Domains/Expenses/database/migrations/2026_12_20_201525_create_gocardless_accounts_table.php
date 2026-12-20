<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gocardless_accounts', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('user_id');
            $table->foreignId('institution_id');
            $table->string('external_id', 50);
            $table->string('name', 128)->nullable();
            $table->string('owner_name', 256)->nullable();
            $table->string('iban', 34)->nullable();
            $table->string('status', 10);
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('institution_id')
                ->references('id')
                ->on('gocardless_institutions')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }
};
