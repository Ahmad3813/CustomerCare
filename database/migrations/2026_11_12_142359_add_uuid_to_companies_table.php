<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('companies')
            ->whereNull('uuid')
            ->orderBy('id')
            ->eachById(function (object $company): void {
                DB::table('companies')
                    ->where('id', $company->id)
                    ->update(['uuid' => (string) Str::uuid()]);
            });
    }

    public function down(): void
    {
        // The earlier companies migration owns the column. Preserve backfilled identifiers.
    }
};
