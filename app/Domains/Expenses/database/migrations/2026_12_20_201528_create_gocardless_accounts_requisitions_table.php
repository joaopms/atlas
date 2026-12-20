<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gocardless_accounts_requisitions', function (Blueprint $table) {
            $table->foreignId('account_id');
            $table->foreignId('requisition_id');

            $table->foreign('account_id')
                ->references('id')
                ->on('gocardless_accounts')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreign('requisition_id')
                ->references('id')
                ->on('gocardless_requisitions')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
        });
    }
};
