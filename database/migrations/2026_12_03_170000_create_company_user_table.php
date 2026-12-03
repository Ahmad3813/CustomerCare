<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_user', function (Blueprint $table): void {
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['company_id', 'user_id']);
        });

        DB::table('company_user')->insertUsing(
            ['company_id', 'user_id'],
            DB::table('project_user')
                ->join('projects', 'projects.id', '=', 'project_user.project_id')
                ->join('companies', 'companies.id', '=', 'projects.company_id')
                ->whereNull('projects.deleted_at')
                ->distinct()
                ->select('projects.company_id', 'project_user.user_id'),
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('company_user');
    }
};
