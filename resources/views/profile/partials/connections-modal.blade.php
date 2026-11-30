<div id="connections-modal"
    data-following-url="{{ route('profile.following', $user) }}"
    data-followers-url="{{ route('profile.followers', $user) }}"
    class="fixed inset-0 z-[80] hidden items-center justify-center bg-foreground/60 p-4 backdrop-blur-sm"
    role="dialog" aria-modal="true" aria-labelledby="connections-modal-title">
    <div class="relative flex max-h-[82vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-border bg-background shadow-2xl">
        <div class="border-b border-border p-5">
            <div class="pr-10">
                <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-muted-foreground">Network</p>
                <h2 id="connections-modal-title" class="mt-1 font-display text-xl font-semibold text-foreground">
                    {{ '@' . $user->username }} connections
                </h2>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-1 rounded-full bg-secondary p-1" role="tablist"
                aria-label="Connection lists">
                <button type="button" role="tab" data-connections-tab="following" aria-selected="false"
                    class="rounded-full px-3 py-2 font-mono text-xs font-medium text-muted-foreground transition-colors">
                    Following
                </button>
                <button type="button" role="tab" data-connections-tab="followers" aria-selected="false"
                    class="rounded-full px-3 py-2 font-mono text-xs font-medium text-muted-foreground transition-colors">
                    Followers
                </button>
            </div>

            <div class="relative mt-4">
                <i class="fas fa-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-muted-foreground"
                    aria-hidden="true"></i>
                <input id="connections-search" type="search" autocomplete="off" placeholder="Search people..."
                    aria-label="Search connections"
                    class="w-full rounded-full border border-border bg-background py-2 pl-9 pr-3 font-mono text-xs text-foreground placeholder:text-muted-foreground focus:border-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-ring" />
            </div>
        </div>

        <div id="connections-list" class="min-h-[12rem] flex-1 overflow-y-auto p-3" aria-live="polite">
            <div class="flex h-40 items-center justify-center gap-2 font-mono text-xs text-muted-foreground">
                <i class="fas fa-spinner fa-spin text-primary" aria-hidden="true"></i>
                <span>Loading&hellip;</span>
            </div>
        </div>

        <div class="border-t border-border p-3">
            <x-load-more 
                 button-id="connections-load-more" 
                 container="connections-list"
                 button-text="Load more" 
                 end-id="connections-end" 
                 :auto="false" 
                />
        </div>

        <button id="connections-close" type="button" title="Close" aria-label="Close connections"
            class="absolute right-3 top-3 inline-flex h-8 w-8 items-center justify-center rounded-full text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground">
            <i class="fas fa-times" aria-hidden="true"></i>
        </button>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('connections-modal');
            if (!modal || modal.dataset.bound === 'true') return;
            modal.dataset.bound = 'true';

            const list = document.getElementById('connections-list');
            const search = document.getElementById('connections-search');
            const tabs = Array.from(modal.querySelectorAll('[data-connections-tab]'));
            const loadMoreContainer = document.getElementById('connections-load-more-container');
            const loadMoreButton = document.getElementById('connections-load-more');
            const loadMoreSpinner = document.getElementById('connections-load-more-spinner');
            const endMessage = document.getElementById('connections-end');
            const closeButton = document.getElementById('connections-close');
            const openButtons = document.querySelectorAll('[data-open-connections]');

            const urls = {
                following: modal.dataset.followingUrl,
                followers: modal.dataset.followersUrl,
            };
            {{-- const perPage = modal.dataset.perPage; --}}
            const activeTabClasses = ['bg-background', 'text-foreground', 'shadow-sm'];
            const inactiveTabClasses = ['text-muted-foreground'];

            const state = {
                tab: 'following',
                page: 1,
                search: '',
                hasMore: false,
                nextPage: null,
            };

            let requestId = 0;
            let searchTimer = null;

            function setActiveTab(tab) {
                state.tab = tab;

                tabs.forEach((button) => {
                    const isActive = button.dataset.connectionsTab === tab;
                    button.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    activeTabClasses.forEach((className) => button.classList.toggle(className, isActive));
                    inactiveTabClasses.forEach((className) => button.classList.toggle(className, !isActive));
                });
            }

            function showLoading() {
                list.innerHTML = `
                    <div class="flex h-40 items-center justify-center gap-2 font-mono text-xs text-muted-foreground">
                        <i class="fas fa-spinner fa-spin text-primary" aria-hidden="true"></i>
                        <span>Loading&hellip;</span>
                    </div>`;
                loadMoreContainer.classList.add('hidden');
                loadMoreSpinner.classList.add('hidden');
                endMessage.classList.add('hidden');
            }

            function showError() {
                list.innerHTML = `
                    <div class="flex h-40 flex-col items-center justify-center gap-2 text-center font-mono text-xs text-muted-foreground">
                        <i class="fas fa-triangle-exclamation text-primary" aria-hidden="true"></i>
                        <span>Could not load this list. Please try again.</span>
                    </div>`;
                loadMoreContainer.classList.add('hidden');
                loadMoreSpinner.classList.add('hidden');
                endMessage.classList.add('hidden');
            }

            async function load({ reset = true } = {}) {
                const currentRequest = ++requestId;

                if (reset) {
                    state.page = 1;
                    showLoading();
                } else {
                    loadMoreContainer.classList.add('hidden');
                    loadMoreSpinner.classList.remove('hidden');
                    endMessage.classList.add('hidden');
                }

                const params = new URLSearchParams({
                    page: state.page,
                    {{-- perpage: perPage, --}}
                });

                if (state.search) {
                    params.set('search', state.search);
                }

                try {
                    const response = await fetch(`${urls[state.tab]}?${params.toString()}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                    });

                    if (!response.ok) {
                        throw new Error(`Request failed with status ${response.status}`);
                    }

                    const data = await response.json();

                    if (currentRequest !== requestId) {
                        return;
                    }

                    if (reset) {
                        list.innerHTML = data.html;
                    } else {
                        list.insertAdjacentHTML('beforeend', data.html);
                    }

                    state.hasMore = Boolean(data.hasMore);
                    state.nextPage = data.nextPage;

                    if (data.hidden) {
                        loadMoreContainer.classList.add('hidden');
                        endMessage.classList.add('hidden');
                        return;
                    }

                    if (state.hasMore) {
                        loadMoreButton.dataset.nextPage = state.nextPage;
                        loadMoreContainer.classList.remove('hidden');
                        endMessage.classList.add('hidden');
                    } else {
                        loadMoreContainer.classList.add('hidden');
                        endMessage.classList.toggle('hidden', reset);
                    }
                } catch (error) {
                    if (currentRequest !== requestId) {
                        return;
                    }

                    console.error(error);
                    showError();
                } finally {
                    if (currentRequest === requestId) {
                        loadMoreSpinner.classList.add('hidden');
                    }
                }
            }

            function open(tab) {
                setActiveTab(tab || 'following');
                search.value = '';
                state.search = '';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('no-scroll');
                load({ reset: true });
                window.setTimeout(() => search.focus(), 50);
            }

            function close() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('no-scroll');
            }

            openButtons.forEach((button) => {
                button.addEventListener('click', () => open(button.dataset.openConnections));
            });

            tabs.forEach((button) => {
                button.addEventListener('click', () => {
                    if (state.tab === button.dataset.connectionsTab) return;

                    setActiveTab(button.dataset.connectionsTab);
                    state.search = search.value.trim();
                    load({ reset: true });
                });
            });

            search.addEventListener('input', () => {
                window.clearTimeout(searchTimer);
                searchTimer = window.setTimeout(() => {
                    state.search = search.value.trim();
                    load({ reset: true });
                }, 300);
            });

            loadMoreButton.addEventListener('click', () => {
                if (!state.hasMore || !state.nextPage) return;

                state.page = state.nextPage;
                load({ reset: false });
            });

            closeButton.addEventListener('click', close);

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    close();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    close();
                }
            });
        });
    </script>
@endpush
