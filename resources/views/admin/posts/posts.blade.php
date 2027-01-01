@extends('layouts.admin')
@section('title', 'Posts Table | Dashboard')

@push('vite')
  @vite('resources/js/timezone/timezone.js')
@endpush

@section('content')
<div class="pb-8">
  <x-admin-header 
        linktext="Manage Posts" 
        route="admin.posts.page" 
        :value="request('search')" 
        subtitle="Review, moderate and schedule blog posts">
    <x-slot:card>
      <x-stat-cards :cards="$stats ?? []" />
    </x-slot:card>
    <x-slot:filters>
      @include('admin.posts.partials.filters')
    </x-slot:filters>
  </x-admin-header>

  <div class="mx-4 mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <x-tables.table type="stack" title="Posts">
      @forelse ($posts as $post)
        <article class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition-shadow hover:border-slate-300 hover:shadow-md">
          <div class="flex items-start gap-3">
            <img class="h-16 w-16 shrink-0 rounded-xl object-cover" src="{{ $post->image_url }}" alt="{{ $post->title }}">
            <div class="min-w-0 flex-1">
              <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                  <h4 class="truncate text-sm font-bold text-slate-800">{{ Str::limit($post->title, 45) }}</h4>
                  <p class="mt-0.5 text-[11px] font-medium text-slate-400">
                    #{{ $post->id }} | {{ $post->created_at->format('M j, Y') }}
                  </p>
                </div>
                <div class="shrink-0">
                  @include('admin.posts.partials.actions', ['post' => $post])
                </div>
              </div>
              <div class="mt-2 flex flex-wrap items-center gap-1.5">
                <span @class([
                  'rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset',
                  'bg-green-50 text-green-700 ring-green-200' => $post->status === \App\Enums\PostStatus::PUBLISHED,
                  'bg-amber-50 text-amber-700 ring-amber-200' => $post->status === \App\Enums\PostStatus::PENDING,
                  'bg-blue-50 text-blue-700 ring-blue-200' => $post->status === \App\Enums\PostStatus::DRAFT,
                  'bg-violet-50 text-violet-700 ring-violet-200' => $post->status === \App\Enums\PostStatus::SCHEDULED,
                  'bg-red-50 text-red-700 ring-red-200' => $post->status === \App\Enums\PostStatus::BANNED,
                ])>
                  {{ $post->status->label() }}
                </span>
                @foreach ($post->categories->take(1) as $category)
                  <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">
                    {{ $category->name }}
                  </span>
                @endforeach
                @foreach ($post->allHashtags->take(1) as $hashtag)
                  <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-500">
                    #{{ $hashtag->name }}
                  </span>
                @endforeach
              </div>
            </div>
          </div>

          <div class="flex items-center justify-between gap-2 border-t border-slate-100 pt-3">
            <div class="flex min-w-0 items-center gap-2">
              <img src="{{$post->user->avatar_url}}" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[11px] font-bold uppercase text-white"/>

              <span class="truncate text-xs font-medium text-slate-600">{{ $post->user->name ?? 'Unknown' }}</span>
            </div>
            <div class="flex shrink-0 items-center gap-3 text-[11px] font-semibold text-slate-500">
              <span class="inline-flex items-center gap-1" title="Views"><i class="fas fa-eye"></i> {{ $post->views }}</span>
              <span class="inline-flex items-center gap-1" title="Comments"><i class="fas fa-comment"></i> {{ $post->totalcomments_count }}</span>
              <span class="inline-flex items-center gap-1" title="Likes"><i class="fas fa-heart"></i> {{ $post->likes_count }}</span>
              @if ($post->report_count > 0)
                <span class="inline-flex items-center gap-1 text-red-500" title="Reports"><i class="fas fa-flag"></i> {{ $post->report_count }}</span>
              @endif
            </div>
          </div>
        </article>
      @empty
        <div class="col-span-full rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm font-semibold text-slate-400">
          No posts found.
        </div>
      @endforelse
    </x-tables.table>

    <div class="w-full overflow-auto p-4">
      {!! $posts->links() !!}
    </div>
  </div>
</div>

@include('admin.posts.partials.edit-model')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const open = document.getElementById('openModel');
  const route = "{{ route('admin.posts.status', ':id') }}";
  const buttons = document.querySelectorAll('.edit-btn');
  const postTitle = document.getElementById('title');
  const form = document.getElementById('editpost');
  const close = document.getElementById('closeModel');

  if (open && buttons && form && close) {
    const statusInput = form.querySelector('[name="status"]');
    const scheduledInput = form.querySelector('[name="scheduled_at"]');
    const scheduledWrap = document.getElementById('scheduledAtWrap');
    const token = form.querySelector('input[name="_token"]').value;

    const toggleScheduled = () => {
      scheduledWrap.classList.toggle('hidden', statusInput.value !== 'scheduled');
    };

    statusInput.addEventListener('change', toggleScheduled);

    buttons.forEach(button => {
      button.addEventListener('click', () => {
        const postId = button.dataset.id;
        const postStatus = button.dataset.status;
        const postSlug = button.dataset.slug;

        form.action = route.replace(':id', postId);
        statusInput.value = postStatus;
        window.AppTimezone.setInputFromUtc(
          scheduledInput,
          button.dataset.scheduledUtc || button.dataset.scheduledAt || ''
        );
        toggleScheduled();
        postTitle.textContent = postSlug;

        open.classList.remove('hidden');
      });
    });

    form.addEventListener('submit', (e) => {
      e.preventDefault();

      const options = {
        method: 'PUT',
        headers: {
          'X-CSRF-TOKEN': token,
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: JSON.stringify({
          status: statusInput.value,
          timezone: window.AppTimezone.timezone,
          scheduled_at: statusInput.value === 'scheduled' ? scheduledInput.value : null,
        }),
      };

      fetch(form.action, options)
        .then(response => response.json())
        .then(data => {
          if (data.updated) {
            toastr.success(data.message);
            location.reload();
          } else {
            alert('An error occurred while updating the post status.');
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('An error occurred while updating the post status.');
        });
    });

    close.addEventListener('click', () => {
      open.classList.add('hidden');
    });
  }
});
</script>
@endpush

