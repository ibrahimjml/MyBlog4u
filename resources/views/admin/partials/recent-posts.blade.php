 <div class="rounded-xl border border-gray-200 bg-white p-4 sm:p-6">
        <div class="mb-4 flex items-center justify-between gap-3">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">Recent Posts</h3>
            <p class="text-xs text-gray-500">Latest posts created on the platform</p>
          </div>
          <a href="{{ route('admin.posts.page') }}"
            class="rounded-lg bg-blueGray-100 px-3 py-1.5 text-xs font-semibold text-blueGray-600 transition hover:bg-blueGray-200">
            View all
          </a>
        </div>

        <div class="divide-y divide-gray-100">
          @forelse($recentPosts ?? [] as $post)
            @php
              $postTone = match ($post->status) {
                  \App\Enums\PostStatus::PUBLISHED => 'bg-green-100 text-green-700',
                  \App\Enums\PostStatus::PENDING => 'bg-amber-100 text-amber-700',
                  \App\Enums\PostStatus::DRAFT => 'bg-blue-100 text-blue-700',
                  \App\Enums\PostStatus::SCHEDULED => 'bg-violet-100 text-violet-700',
                  \App\Enums\PostStatus::BANNED => 'bg-red-100 text-red-700',
                  default => 'bg-gray-100 text-gray-700',
              };
            @endphp
            <div class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
              <img src="{{ $post->image_url }}" alt="{{ $post->title }}"
                class="h-11 w-11 shrink-0 rounded-lg border border-gray-100 object-cover" />
              <div class="min-w-0 flex-1">
                <a href="{{ route('admin.posts.page', ['search' => $post->title]) }}"
                  class="line-clamp-1 text-sm font-semibold text-gray-800 hover:text-blue-600">
                  {{ $post->title }}
                </a>
                <p class="mt-0.5 flex items-center gap-2 text-xs text-gray-500">
                  <span class="truncate">{{ $post->user?->name ?? 'Unknown author' }}</span>
                  <span>·</span>
                  <span class="whitespace-nowrap">{{ $post->created_at->diffForHumans() }}</span>
                </p>
              </div>
              <span
                class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $postTone }}">
                {{ $post->status->label() }}
              </span>
            </div>
          @empty
            <div class="py-8 text-center text-sm text-gray-400">
              <i class="fas fa-image mb-2 block text-2xl opacity-40"></i>
              No posts yet.
            </div>
          @endforelse
        </div>
      </div>