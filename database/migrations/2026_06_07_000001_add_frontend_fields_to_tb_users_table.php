<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_users', function (Blueprint $table): void {
            if (! Schema::hasColumn('tb_users', 'phone')) {
                $table->string('phone', 30)->nullable()->after('name');
            }
            if (! Schema::hasColumn('tb_users', 'facebook')) {
                $table->string('facebook', 200)->nullable()->after('phone');
            }
            if (! Schema::hasColumn('tb_users', 'twitter')) {
                $table->string('twitter', 200)->nullable()->after('facebook');
            }
            if (! Schema::hasColumn('tb_users', 'instagram')) {
                $table->string('instagram', 200)->nullable()->after('twitter');
            }
            if (! Schema::hasColumn('tb_users', 'youtube')) {
                $table->string('youtube', 200)->nullable()->after('instagram');
            }
            if (! Schema::hasColumn('tb_users', 'image')) {
                $table->string('image', 500)->nullable()->after('youtube');
            }
        });
    }

    public function down(): void
    {
        foreach (['phone', 'facebook', 'twitter', 'instagram', 'youtube', 'image'] as $column) {
            if (Schema::hasColumn('tb_users', $column)) {
                Schema::table('tb_users', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
