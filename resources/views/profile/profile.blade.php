<x-layout>
  @push('vite')
     @vite('resources/js/follow.js')
  @endpush
  
    <x-profile.header
        :user="$user"
        :section="$section"
        :postcount="$postcount"
        :likescount="$likescount"
        :followerscount="$user->followers_count"
        :followingscount="$user->followings_count"
        :status="$authFollowings[$user->id] ?? null"
    />

    <div class="mx-auto w-full max-w-6xl px-4 pb-16 sm:px-6">
        <x-private-profile :user="$user" :status="$authFollowings[$user->id] ?? null">
            @switch($section)
                @case('home')
                    @include('profile.home', 
                        [
                            'articles' => $articles,
                            'tags' => $tags,
                            'pinned' => $pinned,
                            'pinnedTag' => $pinnedTag,
                            'userSocials' => $userSocials
                        ])
                @break

                @case('activity')
                    @include('profile.activity', [ 'activities' => $activities, 'userSocials' => $userSocials, 'publishedCount' => $postcount])
                @break

                @case('lists')
                    @include('profile.lists', ['lists' => $lists, 'isOwner' => $isOwner ?? null])
                @break

                @case('about')
                    @include('profile.aboutme', [ 'userSocials' => $userSocials])
                @break
            @endswitch
        </x-private-profile>
    </div>

    @include('profile.partials.connections-modal', ['user' => $user])

    @include('profile.partials.who-viewd-profile-model', ['profileviews' => $profileviews])

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const openButton = document.getElementById('open-viewed');
                const modal = document.getElementById('view-profile');
                const closeButton = document.getElementById('close-modal');

                if (!openButton || !modal) {
                    return;
                }

                openButton.addEventListener('click', () => {
                    modal.classList.remove('hidden');
                    document.body.classList.add('no-scroll');
                });

                closeButton?.addEventListener('click', () => {
                    modal.classList.add('hidden');
                    document.body.classList.remove('no-scroll');
                });
            });
        </script>
    @endpush

</x-layout>
