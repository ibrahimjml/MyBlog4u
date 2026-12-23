@extends('layouts.dashboard')
@use(\App\Enums\Dashboard\StatsPeriod)

@push('vite')
  @vite('resources/js/dashboard/stats.js')
@endpush

@section('content')
@php
  $cards = [
    ['label' => 'Post views ' . $period->rangeLabel(), 'value' => $stats['summary']['views'] ?? 0],
    ['label' => 'Post likes ' . $period->rangeLabel(), 'value' => $stats['summary']['likes'] ?? 0],
    ['label' => 'Post comments ' . $period->rangeLabel(), 'value' => $stats['summary']['comments'] ?? 0],
  ];
@endphp

<div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
  <div class="min-w-0">
    <a href="{{ route('dashboard.index') }}"
      class="inline-flex items-center gap-1.5 font-mono text-[11px] uppercase tracking-[0.14em] text-muted-foreground transition-colors hover:text-primary">
      <i class="fas fa-arrow-left text-[10px]" aria-hidden="true"></i>
      Back to overview
    </a>
    <h1 class="mt-2 truncate font-display text-2xl font-bold text-foreground">{{ $post->title }}</h1>
    <p class="mt-1 font-mono text-[11px] uppercase tracking-[0.16em] text-muted-foreground">Post stats</p>
  </div>

  <nav class="inline-flex items-center gap-1 rounded-xl border border-border bg-background p-1" aria-label="Stats period">
    @foreach(StatsPeriod::cases() as $periodOption)
      <a href="{{ route('dashboard.post.stats', ['post' => $post->slug, ...$filter->query(['period' => $periodOption === StatsPeriod::WEEK ? null : $periodOption->value])]) }}"
        @class([
          'rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors',
          'bg-primary text-primary-foreground' => $period === $periodOption,
          'text-muted-foreground hover:bg-secondary hover:text-foreground' => $period !== $periodOption,
        ])>
        {{ $periodOption->label() }}
      </a>
    @endforeach
  </nav>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-3">
  @foreach($cards as $card)
    <div class="rounded-2xl border border-border bg-card p-5">
      <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-muted-foreground">{{ $card['label'] }}</p>
      <p class="mt-3 font-display text-3xl font-bold tracking-tight text-foreground">
        {{ number_format((int) $card['value']) }}
      </p>
    </div>
  @endforeach
</div>

<div class="mt-6 space-y-6">
  <x-dashboard.chart-card
    title="Post views"
    description="Views recorded on this post. All-time uses the total post view counter."
    :chart="$stats['charts']['views']" />

  <x-dashboard.chart-card
    title="Post likes"
    description="Likes received on this post."
    :chart="$stats['charts']['likes']" />

  <x-dashboard.chart-card
    title="Post comments"
    description="Comments and replies left on this post."
    :chart="$stats['charts']['comments']" />
</div>

<div class="mt-6 flex flex-wrap items-center gap-3">
  <a href="{{ route('single.post', $post->slug) }}"
    class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-xs font-bold uppercase tracking-wide text-primary-foreground transition-opacity hover:opacity-90">
    <i class="far fa-eye" aria-hidden="true"></i>
    View post
  </a>
  <a href="{{ route('edit.post', $post->slug) }}"
    class="inline-flex items-center gap-2 rounded-xl border border-border px-4 py-2.5 text-xs font-bold uppercase tracking-wide text-foreground transition-colors hover:border-primary hover:text-primary">
    <i class="fas fa-pen" aria-hidden="true"></i>
    Edit post
  </a>
</div>
@endsection
