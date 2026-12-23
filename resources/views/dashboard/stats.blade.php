@extends('layouts.dashboard')
@use(\App\Enums\Dashboard\StatsPeriod)

@push('vite')
  @vite('resources/js/dashboard/stats.js')
@endpush

@section('content')
@php
  $cards = [
    ['label' => 'Profile views ' . $period->rangeLabel(), 'value' => $stats['summary']['profile_views'] ?? 0],
    ['label' => 'Reactions ' . $period->rangeLabel(), 'value' => $stats['summary']['likes'] ?? 0],
    ['label' => 'Comments ' . $period->rangeLabel(), 'value' => $stats['summary']['comments'] ?? 0],
    ['label' => 'Bookmarks ' . $period->rangeLabel(), 'value' => $stats['summary']['bookmarks'] ?? 0],
    ['label' => 'New followers ' . $period->rangeLabel(), 'value' => $stats['summary']['followers'] ?? 0],
  ];
@endphp

<div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
  <div>
    <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-muted-foreground">Creator dashboard</p>
    <h1 class="mt-1 font-display text-2xl font-bold text-foreground">Your Audience<span class="text-primary">.</span></h1>
  </div>

  <nav class="inline-flex items-center gap-1 rounded-xl border border-border bg-background p-1" aria-label="Stats period">
    @foreach(StatsPeriod::cases() as $periodOption)
      <a href="{{ route('dashboard.stats', $filter->query(['period' => $periodOption === StatsPeriod::WEEK ? null : $periodOption->value])) }}"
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

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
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
    title="Profile views"
    description="Profile views across your public profile."
    :chart="$stats['charts']['profile_views']" />

  <x-dashboard.chart-card
    title="Reactions"
    description="Total likes on your posts."
    :chart="$stats['charts']['reactions']" />

  <div class="grid gap-6 lg:grid-cols-2">
    <x-dashboard.chart-card
      title="Comments"
      description="Comments across your posts."
      :chart="$stats['charts']['comments']" />

    <x-dashboard.chart-card
      title="New Followers"
      description="Accepted followers gained over time."
      :chart="$stats['charts']['followers']" />
  </div>
</div>
@endsection
