<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('sso_id')->nullable()->unique()->after('id');
            $table->string('identifier')->nullable()->index()->after('sso_id');
            $table->string('name')->nullable()->after('identifier');
            $table->unsignedBigInteger('unit_id')->nullable()->after('email');
            $table->unsignedBigInteger('type')->nullable()->after('unit_id');
            $table->string('photo')->nullable()->after('type');

            // user SSO tidak punya password lokal, dan payload SSO bisa tanpa email
            $table->string('password')->nullable()->change();
            $table->string('email')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['sso_id']);
            $table->dropIndex(['identifier']);
            $table->dropColumn(['sso_id', 'identifier', 'name', 'unit_id', 'type', 'photo']);

            $table->string('password')->nullable(false)->change();
            $table->string('email')->nullable(false)->change();
        });
    }
};
