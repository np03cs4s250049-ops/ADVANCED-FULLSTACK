<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        // Workshop 4 requires an empty courses table before adding required ownership.
        if (\Illuminate\Support\Facades\DB::table('courses')->exists()) {
            throw new \RuntimeException('Back up and remove existing unowned courses before migrating to Workshop 4.');
        }
        Schema::table('courses', fn (Blueprint $table) => $table->foreignId('user_id')->constrained()->cascadeOnDelete());
    }
    public function down(): void {
        Schema::table('courses', fn (Blueprint $table) => $table->dropConstrainedForeignId('user_id'));
    }
};
