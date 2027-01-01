@php /** @var \App\Models\Report $report */ @endphp

<x-dropdown-actions>
  <x-slot name="content">
    @if ($report->reportable_url)
      <x-dropdown-item :href="$report->reportable_url" icon="fa-eye">
        View content
      </x-dropdown-item>
    @endif

    @can('report.status')
      @foreach (\App\Enums\ReportStatus::cases() as $status)
        @continue($status === $report->status)
        <x-dropdown-item
          type="button"
          onclick="updateReportStatus('{{ $report->id }}', '{{ $status->value }}')"
          :icon="match ($status) {
            \App\Enums\ReportStatus::Reviewed => 'fa-check',
            \App\Enums\ReportStatus::Rejected => 'fa-ban',
            default => 'fa-clock',
          }"
          :variant="match ($status) {
            \App\Enums\ReportStatus::Reviewed => 'success',
            \App\Enums\ReportStatus::Rejected => 'danger',
            default => 'warning',
          }">
          Mark {{ strtolower($status->label()) }}
        </x-dropdown-item>
      @endforeach
    @endcan

    @can('report.delete')
      <x-dropdown-item
        :action="route('admin.reports.delete', $report->id)"
        method="DELETE"
        confirm="Are you sure you want to delete this report?"
        icon="fa-trash"
        variant="danger">
        Delete report
      </x-dropdown-item>
    @endcan
  </x-slot>
</x-dropdown-actions>

@once
  @push('scripts')
    <script>
      function updateReportStatus(reportId, newStatus) {
        if (!confirm(`Change status to ${newStatus}?`)) return;

        fetch(`/admin/reports/${reportId}/status`, {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          },
          body: JSON.stringify({ status: newStatus }),
        })
          .then(res => {
            if (!res.ok) throw new Error('Failed to update');
            return res.json();
          })
          .then(data => {
            if (data.updated) {
              toastr.success(data.message);
              setTimeout(() => location.reload(), 800);
            } else {
              toastr.error(data.message);
            }
          })
          .catch(() => toastr.error('Error updating status'));
      }
    </script>
  @endpush
@endonce
