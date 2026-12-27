@props([
  'id',
  'action',
  'title',
  'reasons',
  'eyebrow' => 'Report',
  'submitLabel' => 'Submit report',
])

<div id="{{ $id }}" data-report-modal
  class="fixed inset-0 z-[80] hidden items-center justify-center bg-foreground/60 p-4 backdrop-blur-sm">
  <div class="relative w-full max-w-md rounded-2xl border border-border bg-background p-5 shadow-2xl">
    <div class="pr-10">
      <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-muted-foreground">{{ $eyebrow }}</p>
      <h2 class="mt-1 font-display text-lg font-semibold text-foreground">{{ $title }}</h2>
    </div>

    <form action="{{ $action }}" method="POST" class="report-form mt-4">
      @csrf

      <div class="space-y-1">
        @foreach ($reasons as $reason)
          <label class="flex cursor-pointer items-center gap-3 rounded-lg px-2 py-2 text-sm text-foreground transition-colors hover:bg-secondary">
            <input type="radio" name="report_reason" value="{{ $reason->value }}" class="reason h-4 w-4 accent-primary">
            <span>{{ $reason->label() }}</span>
          </label>
        @endforeach
      </div>

      <textarea disabled name="other"
        class="other mt-3 w-full resize-y rounded-xl border border-border bg-secondary px-3 py-2 text-sm text-foreground placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:text-muted-foreground"
        rows="4" placeholder="Describe your reason if other"></textarea>

      @error('report_reason')
        <p class="mt-2 text-xs font-medium text-destructive">{{ $message }}</p>
      @enderror

      @error('other')
        <p class="mt-2 text-xs font-medium text-destructive">{{ $message }}</p>
      @enderror

      <button disabled type="submit"
        class="submit mt-4 inline-flex items-center justify-center rounded-full bg-primary px-4 py-2 font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-primary-foreground transition-opacity hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50">
        {{ $submitLabel }}
      </button>
    </form>

    <button type="button" data-report-close title="Close"
      class="absolute right-3 top-3 inline-flex h-8 w-8 items-center justify-center rounded-full text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">
      <i class="fas fa-times"></i>
    </button>
  </div>
</div>

@once
  @push('scripts')
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-report-modal]').forEach(modal => {
          const textarea = modal.querySelector('.other');
          const submit = modal.querySelector('.submit');

          modal.querySelectorAll('.reason').forEach(radio => {
            radio.addEventListener('change', () => {
              submit.disabled = false;

              if (radio.value.toLowerCase() === 'other') {
                textarea.disabled = false;
                textarea.focus();
              } else {
                textarea.disabled = true;
                textarea.value = '';
              }
            });
          });
        });
      });

      function openReportModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;

        const more = document.getElementById('moremodel');
        if (more && !more.classList.contains('hidden')) {
          more.classList.add('hidden');
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        const close = () => {
          modal.classList.add('hidden');
          modal.classList.remove('flex');
        };

        const closeBtn = modal.querySelector('[data-report-close]');
        if (closeBtn) {
          closeBtn.onclick = close;
        }

        modal.onclick = event => {
          if (event.target === modal) close();
        };
      }
    </script>
  @endpush
@endonce
