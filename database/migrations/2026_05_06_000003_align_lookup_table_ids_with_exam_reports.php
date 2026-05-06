<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! $this->supportsColumnAlter()) {
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        if (Schema::hasTable('users')) {
            DB::statement('ALTER TABLE users MODIFY id INT NOT NULL AUTO_INCREMENT');
        }

        if (Schema::hasTable('sessions')) {
            DB::statement('ALTER TABLE sessions MODIFY user_id INT NULL');
        }

        if (Schema::hasTable('exams')) {
            DB::statement('ALTER TABLE exams MODIFY id INT NOT NULL AUTO_INCREMENT');
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    public function down(): void
    {
        if (! $this->supportsColumnAlter()) {
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        if (Schema::hasTable('users')) {
            DB::statement('ALTER TABLE users MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        }

        if (Schema::hasTable('sessions')) {
            DB::statement('ALTER TABLE sessions MODIFY user_id BIGINT UNSIGNED NULL');
        }

        if (Schema::hasTable('exams')) {
            DB::statement('ALTER TABLE exams MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    private function supportsColumnAlter(): bool
    {
        return in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true);
    }
};
