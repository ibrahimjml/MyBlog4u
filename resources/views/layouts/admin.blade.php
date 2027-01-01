<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="theme-color" content="#000000" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{$favicon_url}}" />
  <link rel="apple-touch-icon" sizes="76x76" href="{{url('/img/apple-touch-icon.png')}}" />
  <link rel="stylesheet" href="{{asset('assets/vendor/@fortawesome/fontawesome-free/css/all.min.css')}}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
  {!! $header_scripts ?? '' !!} <!-- custom header scripts -->
  @vite(['resources/css/app.css', 'resources/js/admin.js'])
  @stack('vite') <!-- for additional vite scripts -->
  <title>@yield('title', 'Dashboard | Admin')</title>
  @stack('admin-styles')
  <style>
    .iti {
      width: 100% !important;
    }

    .search-list-item {
      display: flex;
      cursor: pointer;
      align-items: center;
      gap: 0.5rem;
      border-radius: 0.375rem;
      padding: 0.375rem 0.5rem;
      font-size: 0.875rem;
      color: #334155;
    }

    .search-list-item:hover {
      background: #f1f5f9;
    }

    .search-list-item i {
      width: 1rem;
      color: #64748b;
      text-align: center;
    }

    .search-result-row {
      display: flex;
      align-items: center;
      gap: .75rem;
      border-radius: .75rem;
      padding: .625rem .75rem;
      transition: background-color .15s ease;
    }

    .search-result-row:hover {
      background: #f8fafc;
    }

    .search-result-icon {
      display: flex;
      height: 2.5rem;
      width: 2.5rem;
      flex: none;
      align-items: center;
      justify-content: center;
      border-radius: .5rem;
      background: #f1f5f9;
      color: #475569;
    }
  </style>
</head>

<body class="text-blueGray-700 antialiased overflow-x-hidden">

  <div id="root">
    @if(config('demo.enabled'))
      <div class="sticky top-0 z-[60] w-full bg-orange-400 p-4 text-center font-bold uppercase text-white">
        Demo mode is enabled. All actions are disabled for security.
      </div>
    @endif

    {{-- Desktop sidebar --}}
    <aside
      class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col overflow-y-auto bg-white shadow-xl md:flex">
      <div class="flex items-center border-b border-blueGray-100 px-6 py-5">
        @role(\App\Enums\UserRole::ADMIN->value)
          <a class="inline-block whitespace-nowrap text-sm font-bold uppercase text-blueGray-600"
            href="{{route('admin.panel')}}">
            Admin Dashboard
          </a>
        @endrole
        @role(\App\Enums\UserRole::USER->value)
          <a class="inline-block whitespace-nowrap text-sm font-bold uppercase text-blueGray-600"
            href="{{route('admin.panel')}}">
            Admin Dashboard
          </a>
          <small class="ml-2 rounded-md bg-orange-400 p-1 font-bold text-white">Demo</small>
        @endrole
      </div>
      <div class="px-4 pt-4">
        <button type="button"
          class="search-button flex w-full items-center justify-between gap-2 rounded-lg border border-blueGray-200 bg-blueGray-50 px-3 py-2 text-left text-xs text-blueGray-500 transition-colors hover:bg-blueGray-100">
          <span class="flex items-center gap-2">
            <i class="fas fa-search" aria-hidden="true"></i>
            Search actions...
          </span>
          <kbd class="rounded border border-blueGray-200 bg-white px-1.5 py-0.5 text-[10px]">Ctrl K</kbd>
        </button>
      </div>
      <div class="flex-1 px-3 py-4">
        @include('admin.partials.admin-sidebar')
      </div>
    </aside>

    {{-- Mobile top bar --}}
    <header
      class="sticky top-0 z-40 flex items-center justify-between gap-3 border-b border-blueGray-100 bg-white px-4 py-3 shadow-sm md:hidden">
      <div class="flex min-w-0 items-center gap-3">
        <button id="admin-mobile-toggle" type="button" aria-label="Open admin menu" aria-controls="admin-mobile-menu"
          aria-expanded="false"
          class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-blueGray-200 text-lg text-blueGray-600 transition-colors hover:bg-blueGray-50">
          <i class="fas fa-bars"></i>
        </button>
        <a class="truncate whitespace-nowrap text-sm font-bold uppercase text-blueGray-600" href="{{route('admin.panel')}}">
          Admin Dashboard
        </a>
      </div>
      <div class="flex items-center gap-2">
        <button type="button" aria-label="Search admin actions"
          class="search-button flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-blueGray-200 text-blueGray-600 transition-colors hover:bg-blueGray-50">
          <i class="fas fa-search"></i>
        </button>
        <a class="block h-10 w-10 shrink-0 overflow-hidden rounded-full" href="{{ route('profile.home', auth()->user()->username) }}">
          <img alt="{{ auth()->user()->name }}" class="h-full w-full object-cover" src="{{ auth()->user()->avatar_url }}" />
        </a>
      </div>
    </header>

    {{-- Mobile slide-down menu --}}
    <div id="admin-mobile-overlay" class="fixed inset-0 z-40 hidden bg-slate-900/50 md:hidden"></div>
    <div id="admin-mobile-menu"
      class="fixed inset-x-0 top-0 z-50 max-h-[100dvh] -translate-y-full overflow-y-auto bg-white shadow-2xl transition-transform duration-300 ease-out md:hidden"
      aria-hidden="true">
      <div class="sticky top-0 z-10 flex items-center justify-between border-b border-blueGray-100 bg-white px-4 py-3">
        <a class="whitespace-nowrap text-sm font-bold uppercase text-blueGray-600" href="{{route('admin.panel')}}">
          Admin Dashboard
        </a>
        <button id="admin-mobile-close" type="button" aria-label="Close admin menu"
          class="flex h-10 w-10 items-center justify-center rounded-lg border border-blueGray-200 text-lg text-blueGray-600 transition-colors hover:bg-blueGray-50">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="px-3 py-4">
        @include('admin.partials.admin-sidebar')
      </div>
    </div>

    <main class="min-h-screen bg-blueGray-50 md:ml-64">
      @yield('content')
    </main>

    <x-admin-search-list />
  </div>

  {!! $footer_scripts ?? '' !!} <!-- custom footer scripts -->
  <script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

  <script>
    (() => {
      const menu = document.getElementById('admin-mobile-menu');
      const overlay = document.getElementById('admin-mobile-overlay');
      const openButton = document.getElementById('admin-mobile-toggle');
      const closeButton = document.getElementById('admin-mobile-close');

      if (!menu || !overlay || !openButton) return;

      const openMobileMenu = () => {
        overlay.classList.remove('hidden');
        menu.classList.remove('-translate-y-full');
        menu.classList.add('translate-y-0');
        menu.setAttribute('aria-hidden', 'false');
        openButton.setAttribute('aria-expanded', 'true');
        document.documentElement.classList.add('overflow-hidden');
      };

      const closeMobileMenu = () => {
        overlay.classList.add('hidden');
        menu.classList.add('-translate-y-full');
        menu.classList.remove('translate-y-0');
        menu.setAttribute('aria-hidden', 'true');
        openButton.setAttribute('aria-expanded', 'false');
        document.documentElement.classList.remove('overflow-hidden');
      };

      openButton.addEventListener('click', openMobileMenu);
      closeButton?.addEventListener('click', closeMobileMenu);
      overlay.addEventListener('click', closeMobileMenu);

      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !overlay.classList.contains('hidden')) {
          closeMobileMenu();
        }
      });
    })();

    document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
      button.addEventListener('click', () => {
        const group = button.closest('[data-sidebar-group]');
        const submenu = group?.querySelector('[data-sidebar-submenu]');
        const chevron = group?.querySelector('[data-sidebar-chevron]');
        const expanded = button.getAttribute('aria-expanded') === 'true';

        button.setAttribute('aria-expanded', String(!expanded));
        submenu?.classList.toggle('hidden', expanded);
        chevron?.classList.toggle('rotate-180', !expanded);
      });
    });
  </script>
  @stack('scripts')
</body>

</html>
