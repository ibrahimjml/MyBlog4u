@extends('layouts.admin')
@section('title', 'Comments | Dashboard')
@section('content')

<div class="pb-8">
  <x-admin-header linktext="Manage Comments" route="admin.comments.index" :value="request('search')" subtitle="Moderate discussions across posts">
    <x-slot:filters>
      <div class="flex flex-wrap justify-between gap-3">
        <form action="{{ route('admin.comments.index') }}" method="GET" class="flex w-full max-w-md items-center gap-2">
          <div class="relative flex-1">
            <i class="fas fa-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search comments, authors or posts..."
              class="h-10 w-full rounded-xl border border-slate-200 bg-white pl-9 pr-3 text-sm text-slate-700 outline-none focus:border-slate-400">
          </div>
          <button type="submit" class="h-10 rounded-xl bg-slate-900 px-4 text-sm font-bold text-white">Search</button>
        </form>
      </div>
    </x-slot:filters>
  </x-admin-header>

  <div class="mx-4 mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <x-tables.table id="tablecomments" :headers="['#', 'Comment', 'Author', 'Post', 'Replies', 'Created', 'Actions']" title="Comments Table">
      @forelse ($comments as $comment)
        <tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50/70">
          <td class="px-3 py-4 text-sm font-semibold text-slate-500">
            {{ ($comments->currentPage() - 1) * $comments->perPage() + $loop->iteration }}
          </td>
          <td class="max-w-[360px] px-3 py-4">
            @if ($comment->parent)
              <span class="mb-1 inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-500">
                Reply
              </span>
            @endif
            <p class="text-sm text-slate-700">{{ Str::limit($comment->content, 110) }}</p>
          </td>
          <td class="px-3 py-4">
            <div class="flex items-center gap-2">
              <img src="{{ $comment->user?->avatar_url }}" alt="{{ $comment->user?->name }}"
                class="h-8 w-8 shrink-0 rounded-full object-cover">
              <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-slate-700">{{ $comment->user?->name ?? 'Unknown' }}</p>
                <p class="text-[11px] text-slate-400">@ {{ $comment->user?->username ?? 'unknown' }}</p>
              </div>
            </div>
          </td>
          <td class="max-w-[260px] px-3 py-4">
            @if ($comment->post)
              <a href="{{ route('single.post', $comment->post->slug) }}" class="block truncate text-sm font-semibold text-blue-500 hover:text-blue-700">
                {{ $comment->post->title }}
              </a>
            @else
              <span class="text-sm text-slate-400">Deleted post</span>
            @endif
          </td>
          <td class="px-3 py-4">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
              <i class="fas fa-comment"></i> {{ $comment->replies_count }}
            </span>
          </td>
          <td class="px-3 py-4 text-sm text-slate-500">{{ $comment->created_at->diffForHumans() }}</td>
          <td class="px-3 py-4">
            @include('admin.comments.partials.actions', ['comment' => $comment])
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="p-8 text-center text-sm font-semibold text-slate-400">No comments found.</td>
        </tr>
      @endforelse
    </x-tables.table>

    <div class="p-4">
      {!! $comments->links() !!}
    </div>
  </div>
</div>
@endsection

