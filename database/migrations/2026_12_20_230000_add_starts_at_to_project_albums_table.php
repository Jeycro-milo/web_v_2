<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_albums', function (Blueprint $table) {
            $table->dateTime('starts_at')->nullable()->after('year');
            $table->index('starts_at', 'project_albums_starts_at_index');
        });

        $now = now();
        DB::table('project_albums')
            ->where('is_current', true)
            ->where('year', '<=', $now->year)
            ->update([
                'starts_at' => $now,
                'updated_at' => $now,
            ]);

        DB::table('project_albums')
            ->whereNull('starts_at')
            ->where('year', '>', $now->year)
            ->get(['id', 'year'])
            ->each(function (object $album) {
                $startsAt = Carbon::create($album->year, 1, 1, 0, 0, 0, 'America/Bogota')->utc();

                DB::table('project_albums')
                    ->where('id', $album->id)
                    ->update([
                        'starts_at' => $startsAt,
                        'updated_at' => now(),
                    ]);
            });
    }

    public function down(): void
    {
        Schema::table('project_albums', function (Blueprint $table) {
            $table->dropIndex('project_albums_starts_at_index');
            $table->dropColumn('starts_at');
        });
    }
};
