@props([
  'route',
  'name' => 'search',
  'value' => null,
  'placeholder' => 'Search here...',
  'linktext' => 'Back',
  'searchColor' => 'bg-blue-600',
  'borderColor' => 'border-slate-200',
  'backgroundColor' => 'bg-gradient-to-br from-slate-900 via-slate-800 to-blue-900',
  'subtitle' => null,
])

<div class="px-4 pt-6">
  <section class="{{ $backgroundColor }} w-full rounded-2xl px-5 py-6 shadow-xl sm:px-8 sm:py-7">
    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
      <div class="min-w-0">
        <a href="{{ route($route) }}"
          class="group inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-white/60 transition-colors hover:text-white">
          <i class="fas fa-arrow-left text-[10px] transition-transform group-hover:-translate-x-0.5"></i>
          {{ $linktext }}
        </a>
        <h1 class="mt-2 truncate text-2xl font-bold tracking-tight text-white sm:text-3xl">
          {{ $slot->isEmpty() ? $linktext : $slot }}
        </h1>
        @if ($subtitle)
          <p class="mt-1 text-sm text-white/60">{{ $subtitle }}</p>
        @endif
      </div>

      <x-forms.filter-form exclude="search" :action="route($route)" class="relative w-full md:w-80">
        <input
          type="search"
          name="{{ $name }}"
          id="{{ $name }}"
          value="{{ old($name, $value) }}"
          placeholder="{{ $placeholder }}"
          class="w-full rounded-xl border-2 {{ $borderColor }} bg-white/95 px-4 py-2.5 pr-12 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:border-blue-400 focus:outline-none"
        />
        <button type="submit"
          class="absolute right-0 top-0 h-full rounded-r-xl px-4 {{ $searchColor }} text-white transition-colors hover:brightness-110">
          <i class="fas fa-search"></i>
        </button>
      </x-forms.filter-form>
    </div>
  </section>

  @if (isset($card) && $card->isNotEmpty())
    <div class="mt-5">{{ $card }}</div>
  @endif

  @if (isset($filters) && $filters->isNotEmpty())
    <div class="mt-4 rounded-2xl border border-slate-200 bg-white px-4 py-4 shadow-sm">
      {{ $filters }}
    </div>
  @endif
</div>
