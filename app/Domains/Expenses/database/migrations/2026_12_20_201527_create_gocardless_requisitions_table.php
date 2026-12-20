<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gocardless_requisitions', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('user_id');
            $table->foreignId('agreement_id');
            $table->string('external_id', 50);
            $table->string('status', 10);
            $table->string('link', 255);

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('agreement_id')
                ->references('id')
                ->on('gocardless_agreements')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }
};
