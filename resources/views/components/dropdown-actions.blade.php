@props(['label' => 'More actions', 'width' => 'w-44'])

<div data-dropdown {{ $attributes->class('inline-block') }}>
    <div data-dropdown-trigger class="inline-block">
        @isset($button)
            {{ $button }}
        @else
            <button type="button" aria-label="{{ $label }}" aria-haspopup="menu" aria-expanded="false"
                class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-border bg-background text-muted-foreground transition-colors hover:border-primary hover:text-primary">
                <i class="fas fa-ellipsis-h text-xs" aria-hidden="true"></i>
            </button>
        @endisset
    </div>

    <div data-dropdown-menu role="menu"
        class="fixed z-50 hidden {{ $width }} rounded-xl border border-border bg-card py-1 text-sm shadow-lg">
        {{ $content }}
    </div>
</div>

@once
    @push('scripts')
        <script>
            (() => {
                let current = null; // the open dropdown

                const menuOf = (dropdown) => dropdown.querySelector('[data-dropdown-menu]');
                const buttonOf = (dropdown) => dropdown.querySelector('[data-dropdown-trigger] button');

                function position(dropdown) {
                    const rect = dropdown.querySelector('[data-dropdown-trigger]').getBoundingClientRect();
                    const menu = menuOf(dropdown);
                    const gap = 4;
                    const padding = 8;

                    // Align the menu's right edge with the button, kept inside the screen
                    const maxLeft = document.documentElement.clientWidth - menu.offsetWidth - padding;
                    const left = Math.max(padding, Math.min(rect.right - menu.offsetWidth, maxLeft));

                    // Open below, or above when there is no room below
                    let top = rect.bottom + gap;
                    if (top + menu.offsetHeight > window.innerHeight - padding) {
                        top = Math.max(padding, rect.top - menu.offsetHeight - gap);
                    }

                    menu.style.left = `${left}px`;
                    menu.style.top = `${top}px`;
                }

                function close() {
                    if (!current) return;

                    menuOf(current).classList.add('hidden');
                    buttonOf(current)?.setAttribute('aria-expanded', 'false');
                    current = null;
                }

                function open(dropdown) {
                    close();
                    current = dropdown;

                    menuOf(dropdown).classList.remove('hidden'); // show first so it can be measured
                    buttonOf(dropdown)?.setAttribute('aria-expanded', 'true');
                    position(dropdown);
                }

                document.addEventListener('click', (event) => {
                    const dropdown = event.target.closest('[data-dropdown]');

                    if (event.target.closest('[data-dropdown-trigger]')) {
                        dropdown === current ? close() : open(dropdown);
                    } else if (dropdown !== current) {
                        close();
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key !== 'Escape' || !current) return;

                    const button = buttonOf(current);
                    close();
                    button?.focus();
                });

                // A fixed menu doesn't move with the page, so reposition it
                const reposition = () => current && position(current);
                window.addEventListener('scroll', reposition, true);
                window.addEventListener('resize', reposition);

                document.addEventListener('submit', async (event) => {
                    const form = event.target.closest('form[data-dropdown-form]');
                    if (!form) return;

                    event.preventDefault();

                    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) return;

                    const button = form.querySelector('button[type="submit"]');
                    if (button) button.disabled = true;

                    try {
                        const response = await fetch(form.action, {
                            method: form.method || 'POST',
                            body: new FormData(form),
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });

                        const contentType = response.headers.get('content-type') || '';
                        const data = contentType.includes('application/json') ? await response.json() : null;

                        if (!response.ok) {
                            throw new Error(data?.message || 'Action failed');
                        }

                        if (data?.message && window.toastr) {
                            toastr.success(data.message);
                        }

                        window.location.reload();
                    } catch (error) {
                        if (window.toastr) toastr.error(error.message || 'Action failed');
                        else alert(error.message || 'Action failed');

                        if (button) button.disabled = false;
                    }
                });
            })();
        </script>
    @endpush
@endonce