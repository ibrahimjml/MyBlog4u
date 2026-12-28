@props(['action' => 'Sign in'])

@php
  $socialProviders = \App\Services\SocialService::getEnabledProviders();
  $socialStyle = \App\Services\SocialService::getStyle();
@endphp

@if($socialProviders !== [])
  <div class="px-6 pt-6 sm:px-8 mb-4" data-social-login>
    <div class="mb-4 flex items-center gap-3">
      <span class="h-px flex-1 bg-border"></span>
      <span class="font-mono text-[10px] uppercase tracking-[0.2em] text-muted-foreground">or continue with</span>
      <span class="h-px flex-1 bg-border"></span>
    </div>

    @if($socialStyle === \App\Enums\Socials\SocialLoginStyle::CLEAR)
      <div class="flex flex-wrap items-center justify-center gap-2">
        @foreach($socialProviders as $provider => $meta)
          @php $socialUrl = \Illuminate\Support\Facades\Route::has('auth.social') ? route('auth.social', $provider) : url('auth/' . $provider); @endphp
          <a href="{{ $socialUrl }}" data-social-login-link
            title="{{ $action }} with {{ $meta['label'] }}"
            aria-label="{{ $action }} with {{ $meta['label'] }}"
            class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-border bg-background transition hover:border-primary hover:bg-secondary/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
            style="color: {{ $meta['color'] }}">
            <i class="fab fa-{{ $meta['icon'] }} text-lg"></i>
          </a>
        @endforeach
      </div>
    @elseif($socialStyle === \App\Enums\Socials\SocialLoginStyle::STANDARD)
      <div class="grid gap-2.5">
        @foreach($socialProviders as $provider => $meta)
          @php $socialUrl = \Illuminate\Support\Facades\Route::has('auth.social') ? route('auth.social', $provider) : url('auth/' . $provider); @endphp
          <a href="{{ $socialUrl }}" data-social-login-link
            class="inline-flex w-full items-center justify-center gap-2.5 rounded-xl border border-border bg-background px-4 py-3 text-sm font-medium text-foreground transition hover:border-primary hover:bg-secondary/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
            <i class="fab fa-{{ $meta['icon'] }} text-base" style="color: {{ $meta['color'] }}"></i>
            <span>{{ $action }} with {{ $meta['label'] }}</span>
          </a>
        @endforeach
      </div>
    @else
      <div class="grid gap-2.5">
        @foreach($socialProviders as $provider => $meta)
          @php $socialUrl = \Illuminate\Support\Facades\Route::has('auth.social') ? route('auth.social', $provider) : url('auth/' . $provider); @endphp
          <a href="{{ $socialUrl }}" data-social-login-link
            class="inline-flex w-full items-center justify-center gap-2.5 rounded-xl px-4 py-3 text-sm font-semibold text-white transition hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
            style="background-color: {{ $meta['color'] }}">
            <i class="fab fa-{{ $meta['icon'] }} text-base"></i>
            <span>{{ $action }} with {{ $meta['label'] }}</span>
          </a>
        @endforeach
      </div>
    @endif
  </div>
@endif

@once
  @push('scripts')
    <script>
      (function () {
        if (window.__socialLoginHandlerBound) {
          return;
        }

        window.__socialLoginHandlerBound = true;

        document.addEventListener('click', async function (event) {
          const link = event.target.closest?.('[data-social-login-link]');

          if (!link) {
            return;
          }

          event.preventDefault();

          if (link.dataset.loading === '1') {
            return;
          }

          link.dataset.loading = '1';

          try {
            const response = await fetch(link.href, {
              headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
              },
              credentials: 'same-origin',
            });

            const data = await response.json().catch(function () {
              return null;
            });

            if (response.ok && data?.redirect) {
              window.location.assign(data.redirect);
              return;
            }

            throw new Error(data?.message || 'Unable to start social login.');
          } catch (error) {
            link.dataset.loading = '0';

            if (window.toastr && typeof window.toastr.error === 'function') {
              window.toastr.error(error.message || 'Unable to start social login.', '', { timeOut: 3200 });
            } else {
              window.location.assign(link.href);
            }
          }
        });
      })();
    </script>
  @endpush
@endonce
