<?php

use App\Enums\ReportStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reports')) {
            Schema::create('reports', function (Blueprint $table) {
                $table->id();
                $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
                $table->morphs('reportable');
                $table->string('reason');
                $table->string('status')->default(ReportStatus::Pending->value);
                $table->text('other')->nullable();
                $table->timestamps();

                $table->unique(
                    ['reporter_id', 'reportable_type', 'reportable_id'],
                    'reports_reporter_reportable_unique'
                );
            });
        }

        $this->migrateLegacyReports();
        $this->dropLegacyTables();
        $this->migrateReportPermissions();
    }

    public function down(): void
    {
        $this->deleteReportPermissions();
        Schema::dropIfExists('reports');

        if (! Schema::hasTable('post_reports')) {
            Schema::create('post_reports', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('post_id')->constrained()->onDelete('cascade');
                $table->string('reason');
                $table->string('status')->default(ReportStatus::Pending->value);
                $table->text('other')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('profile_reports')) {
            Schema::create('profile_reports', function (Blueprint $table) {
                $table->id();
                $table->foreignId('reporter_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('profile_id')->constrained('users')->onDelete('cascade');
                $table->string('reason');
                $table->string('status')->default(ReportStatus::Pending->value);
                $table->text('other')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('comment_reports')) {
            Schema::create('comment_reports', function (Blueprint $table) {
                $table->id();
                $table->foreignId('reporter_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('comment_id')->constrained('comments')->onDelete('cascade');
                $table->string('reason');
                $table->string('status')->default(ReportStatus::Pending->value);
                $table->text('other')->nullable();
                $table->timestamps();
            });
        }
    }

    private function migrateLegacyReports(): void
    {
        $now = now();

        if (Schema::hasTable('post_reports')) {
            DB::table('post_reports')
                ->orderBy('id')
                ->chunk(500, function ($reports) use ($now): void {
                    $rows = $reports->map(fn ($report): array => [
                        'reporter_id' => $report->user_id,
                        'reportable_type' => 'posts',
                        'reportable_id' => $report->post_id,
                        'reason' => $report->reason,
                        'status' => $report->status ?: ReportStatus::Pending->value,
                        'other' => $report->other,
                        'created_at' => $report->created_at,
                        'updated_at' => $report->updated_at ?? $report->created_at ?? $now,
                    ])->all();

                    if ($rows !== []) {
                        DB::table('reports')->insertOrIgnore($rows);
                    }
                });
        }

        if (Schema::hasTable('profile_reports') && Schema::hasTable('profiles')) {
            DB::table('profile_reports as pr')
                ->join('profiles as p', 'p.user_id', '=', 'pr.profile_id')
                ->select([
                    'pr.id',
                    'pr.reporter_id',
                    'pr.reason',
                    'pr.status',
                    'pr.other',
                    'pr.created_at',
                    'pr.updated_at',
                    'p.id as profile_record_id',
                ])
                ->chunkById(500, function ($reports) use ($now): void {
                    $rows = $reports->map(fn ($report): array => [
                        'reporter_id' => $report->reporter_id,
                        'reportable_type' => 'profiles',
                        'reportable_id' => $report->profile_record_id,
                        'reason' => $report->reason,
                        'status' => $report->status ?: ReportStatus::Pending->value,
                        'other' => $report->other,
                        'created_at' => $report->created_at,
                        'updated_at' => $report->updated_at ?? $report->created_at ?? $now,
                    ])->all();

                    if ($rows !== []) {
                        DB::table('reports')->insertOrIgnore($rows);
                    }
                }, 'pr.id', 'id');
        }

        if (Schema::hasTable('comment_reports')) {
            DB::table('comment_reports')
                ->orderBy('id')
                ->chunk(500, function ($reports) use ($now): void {
                    $rows = $reports->map(fn ($report): array => [
                        'reporter_id' => $report->reporter_id,
                        'reportable_type' => 'comments',
                        'reportable_id' => $report->comment_id,
                        'reason' => $report->reason,
                        'status' => $report->status ?: ReportStatus::Pending->value,
                        'other' => $report->other,
                        'created_at' => $report->created_at,
                        'updated_at' => $report->updated_at ?? $report->created_at ?? $now,
                    ])->all();

                    if ($rows !== []) {
                        DB::table('reports')->insertOrIgnore($rows);
                    }
                });
        }
    }

    private function dropLegacyTables(): void
    {
        foreach (['post_reports', 'profile_reports', 'comment_reports'] as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function migrateReportPermissions(): void
    {
        if (! Schema::hasTable('permissions')) {
            return;
        }

        $now = now();

        foreach (['report.view', 'report.delete', 'report.status'] as $permission) {
            DB::table('permissions')->insertOrIgnore([
                'name' => $permission,
                'slug' => Str::slug($permission),
                'module' => 'Reports',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $groups = [
            'report.view' => ['postreport.view', 'profilereport.view', 'commentreport.view'],
            'report.delete' => ['postreport.delete', 'profilereport.delete', 'commentreport.delete'],
            'report.status' => ['postreport.status', 'profilereport.status', 'commentreport.status', 'commentreport.update'],
        ];

        foreach ($groups as $newPermission => $oldPermissions) {
            $newPermissionId = DB::table('permissions')->where('name', $newPermission)->value('id');
            $oldPermissionIds = DB::table('permissions')->whereIn('name', $oldPermissions)->pluck('id');

            if (! $newPermissionId || $oldPermissionIds->isEmpty()) {
                continue;
            }

            if (Schema::hasTable('permission_role')) {
                $roleIds = DB::table('permission_role')
                    ->whereIn('permission_id', $oldPermissionIds)
                    ->pluck('role_id')
                    ->unique();

                foreach ($roleIds as $roleId) {
                    DB::table('permission_role')->insertOrIgnore([
                        'permission_id' => $newPermissionId,
                        'role_id' => $roleId,
                    ]);
                }
            }

            if (Schema::hasTable('permission_user')) {
                $userIds = DB::table('permission_user')
                    ->whereIn('permission_id', $oldPermissionIds)
                    ->pluck('user_id')
                    ->unique();

                foreach ($userIds as $userId) {
                    DB::table('permission_user')->insertOrIgnore([
                        'permission_id' => $newPermissionId,
                        'user_id' => $userId,
                    ]);
                }
            }
        }
    }

    private function deleteReportPermissions(): void
    {
        if (! Schema::hasTable('permissions')) {
            return;
        }

        DB::table('permissions')
            ->whereIn('name', ['report.view', 'report.delete', 'report.status'])
            ->delete();
    }
};
