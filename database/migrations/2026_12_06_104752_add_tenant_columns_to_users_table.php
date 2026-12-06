<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->foreignId('default_branch_id')->nullable()->after('tenant_id')->constrained('branches')->nullOnDelete();
            $table->string('phone', 20)->nullable()->unique()->after('email');
            $table->string('role', 30)->default('owner')->after('password');
            $table->string('locale', 10)->default('en')->after('role');
            $table->boolean('is_active')->default(true)->after('locale');

            $table->index(['tenant_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'role']);
            $table->dropConstrainedForeignId('default_branch_id');
            $table->dropConstrainedForeignId('tenant_id');
            $table->dropColumn(['phone', 'role', 'locale', 'is_active']);
        });
    }
};
