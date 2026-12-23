@props([
  'title',
  'chart',
  'description' => null,
])

<div class="rounded-2xl border border-border bg-card p-5">
  <div>
    <h2 class="font-display text-lg font-bold text-foreground">{{ $title }}</h2>
    @if($description)
      <p class="mt-1 text-sm text-muted-foreground">{{ $description }}</p>
    @endif
  </div>
  <div class="mt-5 h-72 w-full"
    data-dashboard-chart
    data-chart="{{ json_encode($chart) }}"
    role="img"
    aria-label="{{ $title }} chart">
  </div>
</div>
