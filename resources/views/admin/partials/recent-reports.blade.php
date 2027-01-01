<div class="rounded-xl border border-gray-200 bg-white p-4 sm:p-6">
        <div class="mb-4 flex items-center justify-between gap-3">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">Recent Reports</h3>
            <p class="text-xs text-gray-500">Latest content reports submitted by users</p>
          </div>
          <a href="{{ route('admin.reports.index') }}"
            class="rounded-lg bg-blueGray-100 px-3 py-1.5 text-xs font-semibold text-blueGray-600 transition hover:bg-blueGray-200">
            View all
          </a>
        </div>

        <div class="divide-y divide-gray-100">
          @forelse($recentReports ?? [] as $report)
            @php
              $reportTone = match ($report->status) {
                  \App\Enums\ReportStatus::Pending => 'bg-amber-100 text-amber-700',
                  \App\Enums\ReportStatus::Reviewed => 'bg-green-100 text-green-700',
                  \App\Enums\ReportStatus::Rejected => 'bg-red-100 text-red-700',
                  default => 'bg-gray-100 text-gray-700',
              };
            @endphp
            <div class="flex items-start gap-3 py-3 first:pt-0 last:pb-0">
              <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-red-50 text-red-500">
                <i class="fas fa-flag text-sm"></i>
              </span>
              <div class="min-w-0 flex-1">
                <p class="line-clamp-1 text-sm font-semibold text-gray-800">
                  {{ $report->type_label }}: {{ $report->reportable_title }}
                </p>
                <p class="mt-0.5 line-clamp-1 text-xs text-gray-500">
                  {{ $report->reason_label }}
                  <span>·</span>
                  by {{ $report->reporter?->name ?? 'Unknown user' }}
                </p>
              </div>
              <div class="shrink-0 text-right">
                <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $reportTone }}">
                  {{ $report->status->label() }}
                </span>
                <p class="mt-1 text-[10px] text-gray-400">{{ $report->created_at->diffForHumans() }}</p>
              </div>
            </div>
          @empty
            <div class="py-8 text-center text-sm text-gray-400">
              <i class="fas fa-flag mb-2 block text-2xl opacity-40"></i>
              No reports yet.
            </div>
          @endforelse
        </div>
      </div>