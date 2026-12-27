@php /** @var \App\Models\Report $report */ @endphp
@php
  $availableStatuses = collect(\App\Enums\ReportStatus::cases())
    ->filter(fn ($status) => $status->value !== $report->status->value);
@endphp

<div class="statusmodel absolute -top-12 right-0 z-10 w-36 bg-white border border-black rounded-lg px-2 py-4 space-y-2 hidden">
  @foreach ($availableStatuses as $status)
    <button type="button" onclick="updateStatus('{{ $report->id }}', '{{ $status->value }}')"
      @class([
        'block font-semibold w-full rounded-md pl-3 hover:text-white transition-all duration-150 cursor-pointer',
        'hover:bg-green-600'  => $status === \App\Enums\ReportStatus::Reviewed,
        'hover:bg-yellow-600' => $status === \App\Enums\ReportStatus::Pending,
        'hover:bg-red-600'    => $status === \App\Enums\ReportStatus::Rejected,
      ])>
      {{ ucfirst($status->value) }}
    </button>
    @if (!$loop->last)<hr>@endif
  @endforeach
</div>

@once
  @push('scripts')
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        document.addEventListener('click', (event) => {
          const toggle = event.target.closest('.toggle-menu');

          if (!toggle) {
            document.querySelectorAll('.statusmodel').forEach(menu => menu.classList.add('hidden'));
            return;
          }

          const wrapper = toggle.closest('.relative, .inline-block');
          const menu = wrapper?.querySelector('.statusmodel');

          document.querySelectorAll('.statusmodel').forEach(item => {
            if (item !== menu) item.classList.add('hidden');
          });

          menu?.classList.toggle('hidden');
        });
      });

      function updateStatus(reportId, newStatus) {
        if (!confirm(`Change status to ${newStatus}?`)) return;

        fetch(`/admin/reports/${reportId}/status`, {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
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
              setTimeout(() => location.reload(), 1000);
            } else {
              toastr.error(data.message);
            }
          })
          .catch(() => alert('Error updating status'));
      }
    </script>
  @endpush
@endonce
