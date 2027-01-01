@extends('layouts.admin')
@section('title', 'Users Table | Dashboard')
@section('content')

<div class="pb-8">
  <x-admin-header linktext="Manage Users" route="admin.users.page" :value="request('search')" subtitle="Browse, verify and manage platform members">
    <x-slot:card>
      <x-stat-cards :cards="$stats ?? []" />
    </x-slot:card>
    <x-slot:filters>
      <div class="flex flex-wrap items-center justify-between gap-3">
        @include('admin.users.partials.filter')
        @can('user.create')
          <button id="openUserModel"
            class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold capitalize text-white transition hover:bg-slate-700">
            <i class="fas fa-plus mr-1"></i> Create User
          </button>
        @endcan
      </div>
    </x-slot:filters>
  </x-admin-header>

  <div class="mx-4 mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <x-tables.table type="detailed" id="tableusers"
      :headers="['User', 'Username', 'Email & Status', 'Role', 'Creator Stats', 'Account Created', 'Actions']"
      title="Users">
      @forelse ($users as $user)
        @php
          $latestSession = $user->latestActiveSession;
          $profilePublic = $user->profile?->is_public;
        @endphp
        <tr class="align-top hover:bg-slate-50/70">
          <td class="px-3 py-4">
            <div class="flex items-center gap-3">
              <button type="button" data-detail-toggle="user-detail-{{ $user->id }}"
                aria-expanded="false" aria-controls="user-detail-{{ $user->id }}"
                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                <i class="fas fa-chevron-right text-[10px] transition-transform duration-200"></i>
              </button>
              <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                class="h-10 w-10 shrink-0 rounded-full object-cover">
              <div class="min-w-0">
                <p class="truncate text-sm font-bold text-slate-800">{{ $user->name }}</p>
                <p class="text-[11px] text-slate-400">ID #{{ $user->id }}</p>
              </div>
            </div>
          </td>
          <td class="px-3 py-4 text-sm font-semibold text-blue-500">@ {{ $user->username }}</td>
          <td class="px-3 py-4">
            <p class="text-sm text-slate-600">{{ $user->email }}</p>
            <span @class([
              'mt-1 inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold',
              'bg-green-50 text-green-700' => $user->email_verified_at,
              'bg-amber-50 text-amber-700' => ! $user->email_verified_at,
            ])>
              {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
            </span>
          </td>
          <td class="px-3 py-4">
            @can('role', $user)
              @include('admin.users.partials.change-role')
            @else
              <span class="inline-flex rounded-md bg-slate-600 px-2.5 py-1 text-xs font-bold text-white">
                {{ $user->roles->pluck('name')->implode(',') ?: 'No role' }}
              </span>
            @endcan
          </td>
          <td class="px-3 py-4">
            <div class="flex flex-wrap gap-1.5">
              <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2 py-0.5 text-[11px] font-semibold text-rose-700" title="Posts">
                <i class="fas fa-image"></i> {{ $user->posts_count }}
              </span>
              <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700" title="Followers">
                <i class="fas fa-users"></i> {{ $user->followers_count }}
              </span>
              <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600" title="Following">
                <i class="fas fa-user-plus"></i> {{ $user->followings_count }}
              </span>
            </div>
          </td>
          <td class="px-3 py-4">
            <p class="text-sm font-semibold text-slate-700">{{ $user->created_at->format('M j, Y') }}</p>
            <p class="text-[11px] text-slate-400">Active {{ $user->updated_at->diffForHumans() }}</p>
            @if ($latestSession?->ip_address)
              <p class="text-[11px] text-slate-400">IP: {{ $latestSession->ip_address }}</p>
            @endif
          </td>
          <td class="px-3 py-4 text-right">
            @include('admin.users.partials.actions', ['user' => $user])
          </td>
        </tr>

        <tr id="user-detail-{{ $user->id }}" class="hidden bg-slate-50/80">
          <td colspan="7" class="px-5 py-5">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
              @foreach ([
                ['icon' => 'fas fa-image', 'label' => 'Posts', 'value' => $user->posts_count],
                ['icon' => 'fas fa-users', 'label' => 'Followers', 'value' => $user->followers_count],
                ['icon' => 'fas fa-user-plus', 'label' => 'Following', 'value' => $user->followings_count],
                ['icon' => 'fas fa-comment', 'label' => 'Comments', 'value' => $user->comments_count],
                ['icon' => 'fas fa-heart', 'label' => 'Likes', 'value' => $user->likes_count],
                ['icon' => 'fas fa-bookmark', 'label' => 'Bookmark Lists', 'value' => $user->bookmark_lists_count],
                ['icon' => 'fas fa-flag', 'label' => 'Reports Received', 'value' => $user->reports_received_count],
                ['icon' => 'fas fa-flag', 'label' => 'Reports Submitted', 'value' => $user->reports_submitted_count],
                ['icon' => 'fas fa-desktop', 'label' => 'Active Sessions', 'value' => $user->active_sessions_count],
              ] as $metric)
                <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5">
                  <span class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wide text-slate-400">
                    <i class="{{ $metric['icon'] }} text-slate-400"></i> {{ $metric['label'] }}
                  </span>
                  <span class="text-sm font-bold text-slate-700">{{ $metric['value'] }}</span>
                </div>
              @endforeach
            </div>

            <div class="mt-4 grid grid-cols-2 gap-x-6 gap-y-4 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-4">
              <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Account Created</p>
                <p class="mt-1 text-xs font-semibold text-slate-700">{{ $user->created_at->format('M j, Y, g:i A') }}</p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Last Active</p>
                <p class="mt-1 text-xs font-semibold text-slate-700">
                  {{ $latestSession?->last_active_at?->diffForHumans() ?? 'Never' }}
                </p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Email Verification</p>
                <p class="mt-1 text-xs font-semibold {{ $user->email_verified_at ? 'text-emerald-600' : 'text-amber-600' }}">
                  {{ $user->email_verified_at ? 'Verified ('.$user->email_verified_at->format('M j, Y').')' : 'Unverified' }}
                </p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Two-Factor (2FA)</p>
                <p class="mt-1 text-xs font-semibold {{ $user->has_two_factor_enabled ? 'text-emerald-600' : 'text-slate-600' }}">
                  {{ $user->has_two_factor_enabled ? 'Enabled' : 'Disabled' }}
                </p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Last IP Address</p>
                <p class="mt-1 text-xs font-semibold text-slate-700">{{ $latestSession?->ip_address ?? 'Not Set' }}</p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Phone</p>
                <p class="mt-1 text-xs font-semibold text-slate-700">{{ $user->phone ?: 'Not Set' }}</p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Profile Visibility</p>
                <p class="mt-1 text-xs font-semibold text-slate-700">
                  {{ $profilePublic === null ? 'Not Set' : ($profilePublic ? 'Public Profile' : 'Private Profile') }}
                </p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Account Type</p>
                <p class="mt-1 text-xs font-semibold text-slate-700">
                  {{ $user->is_blocked ? 'Blocked' : 'Personal' }}
                </p>
              </div>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="p-8 text-center text-sm font-semibold text-slate-400">No users found.</td>
        </tr>
      @endforelse
    </x-tables.table>

    <div class="relative p-4">
      {!! $users->links() !!}
    </div>
  </div>
</div>

@include('admin.users.partials.create-user-model', ['permissions' => $permissions, 'roles' => $roles])
@include('admin.users.partials.edit-user-model', ['permissions' => $permissions, 'roles' => $roles])
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    document.addEventListener('click', (event) => {
      const toggle = event.target.closest('[data-detail-toggle]');
      if (!toggle) return;

      const row = document.getElementById(toggle.dataset.detailToggle);
      if (!row) return;

      const expanded = !row.classList.contains('hidden');
      row.classList.toggle('hidden', expanded);
      toggle.setAttribute('aria-expanded', String(!expanded));
      toggle.querySelector('i')?.classList.toggle('rotate-90', !expanded);
    });

    const showmenu = document.getElementById('openUserModel');
    const closemenu = document.getElementById('closeModel');
    const menu = document.getElementById('Model');

    if (showmenu && closemenu && menu) {
      showmenu.addEventListener('click', () => {
        menu.classList.remove('hidden');
      });

      closemenu.addEventListener('click', () => {
        menu.classList.add('hidden');
      });
    }
  });
</script>
@endpush

