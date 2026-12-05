@php
    $undo = session('undo_post');
    $restoreUrl = $undo ? route($routeName, $undo['slug']) : null;
    $title = $undo['title'] ?? '';
    $remaining = $undo ? max(0, (int) ($undo['expires_at'] - now()->timestamp)) : 0;
    $position = $attributes->get('position', 'bottom-center');
@endphp

@php
    $positions = [
        'bottom-center' => 'bottom-6 left-1/2 -translate-x-1/2',
        'bottom-left'   => 'bottom-6 left-6',
        'bottom-right'  => 'bottom-6 right-6',
        'top-center'    => 'top-6 left-1/2 -translate-x-1/2',
        'top-left'      => 'top-6 left-6',
        'top-right'     => 'top-6 right-6',
    ];
    $positionClasses = $positions[$position] ?? $positions['bottom-center'];
@endphp

@if ($restoreUrl && $remaining > 0)
<div id="undoPostToast"
    data-restore-url="{{ $restoreUrl }}"
    data-seconds="{{ $remaining }}"
    class="fixed z-50 w-[min(92vw,26rem)] overflow-hidden rounded-2xl border border-border bg-card shadow-2xl {{ $positionClasses }} {{ $attributes->except('position')->get('class') }}"
    {{ $attributes->except(['position', 'class'])->merge(['id' => 'undoPostToast']) }}>
    <div class="flex items-start gap-3 p-4">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-destructive/10 text-destructive">
            <i class="fas fa-trash" aria-hidden="true"></i>
        </span>

        <div class="min-w-0 flex-1">
            <p class="text-sm font-semibold text-foreground">Post deleted</p>
            <p class="mt-0.5 truncate font-mono text-[11px] text-muted-foreground">{{ $title }}</p>
            <p class="mt-1 font-mono text-[11px] text-muted-foreground">
                Undo available for <span data-undo-countdown>{{ $remaining }}</span>s
            </p>
        </div>

        <button type="button" data-undo-button
            class="shrink-0 rounded-full bg-primary px-4 py-2 font-mono text-[11px] font-semibold text-primary-foreground transition-opacity hover:opacity-90">
            Undo
        </button>
    </div>

    <div class="h-1 w-full bg-secondary">
        <div data-undo-progress class="h-full w-full bg-primary transition-[width] duration-1000 ease-linear"></div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const toast = document.getElementById('undoPostToast');
    if (!toast) return;

    const raw = parseInt(toast.dataset.seconds, 10);
    const total = Number.isFinite(raw) && raw > 0 ? raw : 0;

    if (total <= 0) {
        toast.remove();
        return;
    }

    let remaining = total;
    const countdown  = toast.querySelector('[data-undo-countdown]');
    const progress   = toast.querySelector('[data-undo-progress]');
    const undoButton = toast.querySelector('[data-undo-button]');
    const csrf       = @json(csrf_token());

    const dismiss = () => {
        clearInterval(timer);
        toast.remove();
    };

    const timer = setInterval(() => {
        remaining -= 1;
        if (countdown) countdown.textContent = Math.max(remaining, 0);
        if (progress)  progress.style.width  = `${Math.max((remaining / total) * 100, 0)}%`;
        if (remaining <= 0) dismiss();
    }, 1000);

    undoButton?.addEventListener('click', async () => {
        clearInterval(timer);
        undoButton.disabled = true;

        try {
            const response = await fetch(toast.dataset.restoreUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                },
            });

            if (!response.ok) {
                const data = await response.json().catch(() => ({}));
                throw new Error(data.message ?? 'Undo window expired.');
            }

            dismiss();
            if (window.toastr) toastr.success('Post restored successfully');
            setTimeout(() => window.location.reload(), 500);
        } catch (error) {
            undoButton.disabled = false;
            if (window.toastr) toastr.error(error.message);
        }
    });
})();
</script>
@endpush
@endif