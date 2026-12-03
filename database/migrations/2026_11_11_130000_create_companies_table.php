<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('companies')) {
            Schema::table('companies', function (Blueprint $table): void {
                if (! Schema::hasColumn('companies', 'uuid')) {
                    $table->uuid('uuid')->nullable()->unique();
                }
                if (! Schema::hasColumn('companies', 'location')) {
                    $table->string('location')->nullable();
                }
                if (! Schema::hasColumn('companies', 'phone')) {
                    $table->string('phone', 30)->nullable();
                }
            });

            return;
        }

        Schema::create('companies', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name')->unique();
            $table->string('location')->nullable();
            $table->string('phone', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
