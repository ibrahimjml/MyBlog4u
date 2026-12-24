const onReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback);
    } else {
        callback();
    }
};

const applyMenuFilter = (button) => {
    const menu = button.closest('.notification-menu');
    if (!menu) return;

    const filter = button.dataset.type;

    menu.querySelectorAll('.filter-btn').forEach((filterButton) => {
        const isActive = filterButton === button;
            filterButton.classList.toggle('border-primary', isActive);
            filterButton.classList.toggle('bg-primary', isActive);
            filterButton.classList.toggle('text-primary-foreground', isActive);
            filterButton.classList.toggle('border-border', !isActive);
            filterButton.classList.toggle('bg-card', !isActive);
            filterButton.classList.toggle('text-muted-foreground', !isActive);
            filterButton.setAttribute('aria-pressed', isActive ? 'true' : 'false');

    });

    menu.querySelectorAll('.notification-item').forEach((item) => {
        item.style.display = filter === 'all' || item.dataset.type === filter ? 'flex' : 'none';
    });
};

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) return;

    const button = event.target.closest('.filter-btn');
    if (!button) return;

    applyMenuFilter(button);
});

const initNotificationPage = () => {
    const filters = document.getElementById('notifications-page-filters');
    const container = document.getElementById('notifications-list');

    if (!filters || !container) return;

    const route = filters.dataset.route;
    const buttons = filters.querySelectorAll('.notification-filter-btn');
    const loadMoreButton = document.getElementById('load-more-notifications');
    const loadMoreWrapper = document.getElementById('load-more-notifications-container');
    const spinner = document.getElementById('load-more-notifications-spinner');
    const reachEnd = document.getElementById('notifications-reach-end');

    let activeRequest = null;

    const setActive = (active) => {
        buttons.forEach((button) => {
            const isActive = button === active;

            button.classList.toggle('border-primary', isActive);
            button.classList.toggle('bg-primary', isActive);
            button.classList.toggle('text-primary-foreground', isActive);
            button.classList.toggle('border-border', !isActive);
            button.classList.toggle('bg-card', !isActive);
            button.classList.toggle('text-muted-foreground', !isActive);
            button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
    };

    const buttonFor = (type) => filters.querySelector(`.notification-filter-btn[data-filter="${type}"]`);

    const updatePagination = (data) => {
        if (!loadMoreButton) return;

        const hasItems = container.querySelector('.notification-item') !== null;

        if (data.hasMore) {
            loadMoreButton.dataset.nextPage = data.nextPage;
            loadMoreWrapper?.classList.remove('hidden');
            reachEnd?.classList.add('hidden');
        } else {
            loadMoreButton.dataset.nextPage = '';
            loadMoreWrapper?.classList.add('hidden');
            reachEnd?.classList.toggle('hidden', !hasItems);
        }
    };

    const load = async (type, { push = true } = {}) => {
        const url = new URL(route, window.location.origin);

        if (type && type !== 'all') {
            url.searchParams.set('type', type);
        }

        url.searchParams.set('notifications_page', '1');

        activeRequest?.abort();
        const controller = new AbortController();
        activeRequest = controller;

        buttons.forEach((button) => { button.disabled = true; });
        container.classList.add('opacity-50');

        try {
            const response = await fetch(url.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error('Network response was not ok');
            }

            const data = await response.json();

            container.innerHTML = data.html;
            updatePagination(data);

            const active = buttonFor(type);
            if (active) setActive(active);

            if (push) {
                const browserUrl = new URL(window.location.href);

                if (type && type !== 'all') {
                    browserUrl.searchParams.set('type', type);
                } else {
                    browserUrl.searchParams.delete('type');
                }

                browserUrl.searchParams.delete('notifications_page');
                history.pushState({ type }, '', browserUrl.toString());
            }
        } catch (error) {
            if (error.name === 'AbortError') return;

            console.error(error);
        } finally {
            if (activeRequest === controller) {
                buttons.forEach((button) => { button.disabled = false; });
                container.classList.remove('opacity-50');
                spinner?.classList.add('hidden');
            }
        }
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            if (button.classList.contains('bg-primary')) return;

            load(button.dataset.filter);
        });
    });

    window.addEventListener('popstate', (event) => {
        const type = event.state?.type
            ?? new URL(window.location.href).searchParams.get('type')
            ?? 'all';

        load(type, { push: false });
    });

    const initialType = new URL(window.location.href).searchParams.get('type');
    const initiallyActive = initialType ? buttonFor(initialType) : null;

    if (initiallyActive) {
        setActive(initiallyActive);
    }
};

onReady(initNotificationPage);
