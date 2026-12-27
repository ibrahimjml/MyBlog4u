@extends('admin.partials.layout')
@section('title', 'Reports | Dashboard')
@section('content')

<div class="md:ml-64">
  @include('admin.partials.header', [
    'linktext'        => 'manage Reports',
    'route'           => 'admin.reports.index',
    'value'           => request('search'),
    'searchColor'     => 'bg-blueGray-200',
    'borderColor'     => 'border-blueGray-200',
    'backgroundColor' => 'bg-gray-400',
  ])

  <div class="w-fit transform -translate-y-48 ml-4">
    @include('admin.reports.partials.filter')
  </div>

  <div class="bg-white shadow rounded-xl overflow-hidden max-w-7xl mx-4 transform -translate-y-40">
    <x-tables.table id="tablereports" :headers="['#', 'Type', 'Reportable', 'Owner', 'Reporter', 'Reason', 'Other', 'Status', 'CreatedAt', 'Actions']" title="Reports Table">
      @forelse ($reports as $report)
        <tr>
          <td>{{ ($reports->currentPage() - 1) * $reports->perPage() + $loop->iteration }}</td>
          <td>
            <span class="rounded-full bg-blueGray-100 px-2 py-1 text-xs font-semibold text-blueGray-600">
              {{ $report->type_label }}
            </span>
          </td>
          <td>
            @if ($report->reportable)
              <div class="flex items-center gap-2">
                @if ($report->reportable_image)
                  <img class="object-cover rounded" src="{{ $report->reportable_image }}" width="40" height="40" alt="{{ $report->reportable_title }}">
                @else
                  <span class="inline-flex h-10 w-10 items-center justify-center rounded bg-blueGray-100 text-blueGray-500">
                    <i class="fas fa-file-alt"></i>
                  </span>
                @endif
                <div>
                  <span class="font-semibold">{{ $report->reportable_title }}</span>
                  @if ($report->reportable_context)
                    <p class="text-xs text-blueGray-400">{{ $report->reportable_context }}</p>
                  @endif
                </div>
              </div>
            @else
              <span class="text-blueGray-400">{{ $report->reportable_title }}</span>
            @endif
          </td>
          <td>
            @if ($report->reportable_owner)
              <span>{{ $report->reportable_owner->name }}</span>
              <b class="text-blue-400">@ {{ $report->reportable_owner->username }}</b>
            @else
              <b>--</b>
            @endif
          </td>
          <td>
            @if ($report->reporter)
              <span>{{ $report->reporter->name }}</span>
              <b class="text-blue-400">@ {{ $report->reporter->username }}</b>
            @else
              <b>--</b>
            @endif
          </td>
          <td>{{ $report->reason_label }}</td>
          <td>
            @if (filled($report->other))
              {{ $report->other }}
            @else
              <b>--</b>
            @endif
          </td>
          <td>
            <i @class([
              'fas fa-circle mr-2 text-xs',
              'text-orange-400' => $report->status === \App\Enums\ReportStatus::Pending,
              'text-green-600' => $report->status === \App\Enums\ReportStatus::Reviewed,
              'text-red-600' => $report->status === \App\Enums\ReportStatus::Rejected,
            ])></i>{{ $report->status->label() }}
          </td>
          <td>{{ $report->created_at->format('y/m/j') }}</td>
          <td>
            <div class="flex items-center justify-center gap-2">
              @can('report.delete')
                <form action="{{ route('admin.reports.delete', $report->id) }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to delete this report?');">
                  @csrf
                  @method('delete')
                  <button type="submit" class="rounded-lg text-red-600 p-2 hover:text-red-300 transition-colors duration-100">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              @endcan

              @if ($report->reportable_url)
                <a href="{{ $report->reportable_url }}"><i class="fas fa-eye"></i></a>
              @endif

              @can('report.status')
                <div class="relative inline-block">
                  <button type="button" class="toggle-menu w-6 h-6 rounded-[50%] bg-slate-50 hover:bg-opacity-65 transition-bg-opacity duration-100">
                    <i class="fas fa-ellipsis-v"></i>
                  </button>
                  @include('admin.reports.partials.action-report-status-menu', ['report' => $report])
                </div>
              @endcan
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="10" class="p-4 text-center font-bold">No Reports yet</td>
        </tr>
      @endforelse
    </x-tables.table>

    <div class="relative md:ml-64 md:w-[80%] md:left-4">
      {!! $reports->links() !!}
    </div>
  </div>
</div>
@endsection
