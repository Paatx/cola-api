<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('negocio_id')->nullable()->after('id')->constrained('negocios')->onDelete('cascade');
            $table->enum('rol', ['admin', 'staff'])->default('staff')->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['negocio_id']);
            $table->dropColumn(['negocio_id', 'rol']);
        });
    }
};