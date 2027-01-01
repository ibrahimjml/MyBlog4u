@extends('layouts.admin')
@section('title', 'Reports | Dashboard')
@section('content')

<div class="pb-8">
  <x-admin-header linktext="Manage Reports" route="admin.reports.index" :value="request('search')" subtitle="Review reported posts, profiles, comments and lists">
    <x-slot:filters>
      @include('admin.reports.partials.filter')
    </x-slot:filters>
  </x-admin-header>

  <div class="mx-4 mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <x-tables.table type="stack" title="Reports">
      @forelse ($reports as $report)
        <article class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition-shadow hover:border-slate-300 hover:shadow-md">
          <div class="flex items-start gap-3">
            @if ($report->reportable_image)
              <img class="h-16 w-16 shrink-0 rounded-xl object-cover" src="{{ $report->reportable_image }}" alt="{{ $report->reportable_title }}">
            @else
              <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                <i class="fas fa-file-alt"></i>
              </span>
            @endif
            <div class="min-w-0 flex-1">
              <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                  <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                    {{ $report->type_label }}
                  </span>
                  <h4 class="mt-1 truncate text-sm font-bold text-slate-800">{{ $report->reportable_title }}</h4>
                  @if ($report->reportable_context)
                    <p class="truncate text-[11px] text-slate-400">{{ $report->reportable_context }}</p>
                  @endif
                </div>
                <div class="shrink-0">
                  @include('admin.reports.partials.actions', ['report' => $report])
                </div>
              </div>
              <div class="mt-2 flex flex-wrap items-center gap-1.5">
                <span @class([
                  'rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset',
                  'bg-amber-50 text-amber-700 ring-amber-200' => $report->status === \App\Enums\ReportStatus::Pending,
                  'bg-green-50 text-green-700 ring-green-200' => $report->status === \App\Enums\ReportStatus::Reviewed,
                  'bg-red-50 text-red-700 ring-red-200' => $report->status === \App\Enums\ReportStatus::Rejected,
                ])>
                  {{ $report->status->label() }}
                </span>
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                  {{ $report->reason_label }}
                </span>
              </div>
            </div>
          </div>

          @if (filled($report->other))
            <p class="rounded-xl bg-slate-50 px-3 py-2 text-xs text-slate-600">{{ $report->other }}</p>
          @endif

          <div class="flex items-center justify-between gap-2 border-t border-slate-100 pt-3 text-[11px] text-slate-500">
            <div class="min-w-0">
              <span class="font-semibold text-slate-600">Owner:</span>
              {{ $report->reportable_owner?->name ?? '--' }}
              <span class="mx-2 text-slate-300">|</span>
              <span class="font-semibold text-slate-600">Reporter:</span>
              {{ $report->reporter?->name ?? '--' }}
            </div>
            <span class="shrink-0 tabular-nums">{{ $report->created_at->format('y/m/j') }}</span>
          </div>
        </article>
      @empty
        <div class="col-span-full rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm font-semibold text-slate-400">
          No reports yet.
        </div>
      @endforelse
    </x-tables.table>

    <div class="relative p-4">
      {!! $reports->links() !!}
    </div>
  </div>
</div>
@endsection

