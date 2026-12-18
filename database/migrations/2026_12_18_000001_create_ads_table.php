<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration {
    /**
     * Run this single-table migration outside a wrapping transaction.
     * This lets PostgreSQL report the original statement error directly
     * instead of masking it with SQLSTATE 25P02.
     */
    public $withinTransaction = false;

    public function up(): void
    {
        if (Schema::hasTable('ads')) {
            return;
        }

        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->decimal('price', 12, 2)->nullable();
            $table->string('category')->nullable();
            $table->string('seller_name')->nullable();
            $table->string('seller_phone', 40)->nullable();
            $table->string('source')->default('Saisie manuelle');
            $table->string('status')->default('pending');
            $table->text('admin_note')->nullable();
            $table->string('facebook_post_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
