<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class SyncExamReportLookups extends Command
{
    protected $signature = 'reports:sync-lookups';

    protected $description = 'Create placeholder users and exams for imported exam attempt data.';

    public function handle(): int
    {
        foreach (['exam_attempt', 'users', 'exams'] as $table) {
            if (! Schema::hasTable($table)) {
                $this->error("Missing table: {$table}");

                return self::FAILURE;
            }
        }

        $now = now();

        $examIds = DB::table('exam_attempt')
            ->whereNotNull('exam_id')
            ->distinct()
            ->pluck('exam_id');

        $examRows = $examIds->map(fn ($examId) => [
            'id' => $examId,
            'title' => 'Exam #'.$examId,
            'description' => 'Imported exam from test.sql',
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        foreach (array_chunk($examRows, 500) as $chunk) {
            DB::table('exams')->insertOrIgnore($chunk);
        }

        foreach ($examIds as $examId) {
            DB::table('exams')
                ->where('id', $examId)
                ->where(fn ($query) => $query->whereNull('title')->orWhere('title', ''))
                ->update([
                    'title' => 'Exam #'.$examId,
                    'updated_at' => $now,
                ]);
        }

        $password = Hash::make('password');

        $userRows = DB::table('exam_attempt')
            ->whereNotNull('user_id')
            ->distinct()
            ->pluck('user_id')
            ->map(fn ($userId) => [
                'id' => $userId,
                'name' => 'Student #'.$userId,
                'email' => 'student'.$userId.'@example.test',
                'password' => $password,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->all();

        foreach (array_chunk($userRows, 500) as $chunk) {
            DB::table('users')->insertOrIgnore($chunk);
        }

        $this->info('Synced '.$examIds->count().' exams and '.count($userRows).' students.');

        return self::SUCCESS;
    }
}
