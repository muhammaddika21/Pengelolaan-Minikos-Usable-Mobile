/**
 * MiniKos — Progressive Enhancement AJAX (Vanilla JS Modern)
 *
 * Fitur:
 * 1. Live Search Penghuni (Debounce 200ms + AbortController + tombol Reset)
 * 2. Navigasi Partial Tanpa Refresh (Filter Kamar, Pindah Bulan & Tab Pembayaran + History API)
 * 3. Tombol 1-Ketuk "Kunci Sudah Kembali" via Fetch PATCH + CSRF
 * 4. Pengunci Tombol Form (Anti Double-Click saat sinyal HP lambat)
 */

const AJAX_HEADERS = {
    'X-Requested-With': 'XMLHttpRequest',
};

/**
 * 1. Live Search Penghuni
 */
function initAjaxSearch() {
    const form = document.querySelector('[data-ajax-search-form]');
    if (!form) return;

    const input = form.querySelector('[data-ajax-search-input]');
    const clearBtn = form.querySelector('[data-ajax-search-clear]');
    const targetSelector = form.getAttribute('data-ajax-target');
    const container = targetSelector ? document.querySelector(targetSelector) : null;

    if (!input || !container) return;

    let debounceTimer = null;
    let activeController = null;

    function syncClearButton() {
        if (!clearBtn) return;
        clearBtn.classList.toggle('hidden', input.value.trim() === '');
    }

    async function performSearch(queryText) {
        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();

        const url = new URL(form.action, window.location.origin);
        const trimmed = queryText.trim();
        if (trimmed !== '') {
            url.searchParams.set('cari', trimmed);
        }

        container.classList.add('opacity-60');

        try {
            const response = await fetch(url.toString(), {
                headers: AJAX_HEADERS,
                signal: activeController.signal,
            });

            if (response.redirected || !response.ok) {
                window.location.href = response.url || url.toString();
                return;
            }

            const html = await response.text();
            container.innerHTML = html;
            window.history.replaceState({}, '', url.toString());
        } catch (error) {
            if (error.name !== 'AbortError') {
                form.submit();
            }
        } finally {
            container.classList.remove('opacity-60');
        }
    }

    input.addEventListener('input', () => {
        syncClearButton();
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            performSearch(input.value);
        }, 200);
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        clearTimeout(debounceTimer);
        performSearch(input.value);
    });

    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            input.value = '';
            syncClearButton();
            clearTimeout(debounceTimer);
            performSearch('');
            input.focus();
        });
    }

    container.addEventListener('click', (event) => {
        const resetLink = event.target.closest('[data-ajax-reset-search]');
        if (!resetLink) return;

        event.preventDefault();
        input.value = '';
        syncClearButton();
        clearTimeout(debounceTimer);
        performSearch('');
    });
}

/**
 * 2. Filter Kamar & Tab/Bulan Pembayaran Tanpa Refresh
 */
function initAjaxRegions() {
    const regions = document.querySelectorAll('[data-ajax-region]');
    if (regions.length === 0) return;

    const controllers = new Map();

    async function loadIntoRegion(region, targetUrl, pushHistory = true) {
        const prevController = controllers.get(region);
        if (prevController) {
            prevController.abort();
        }

        const controller = new AbortController();
        controllers.set(region, controller);

        region.classList.add('opacity-60', 'pointer-events-none');

        try {
            const response = await fetch(targetUrl, {
                headers: AJAX_HEADERS,
                signal: controller.signal,
            });

            if (response.redirected || !response.ok) {
                window.location.href = response.url || targetUrl;
                return;
            }

            const html = await response.text();
            region.innerHTML = html;

            if (pushHistory) {
                window.history.pushState({ ajaxRegionId: region.id }, '', targetUrl);
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                window.location.href = targetUrl;
            }
        } finally {
            region.classList.remove('opacity-60', 'pointer-events-none');
        }
    }

    regions.forEach((region) => {
        region.addEventListener('click', (event) => {
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            const link = event.target.closest('a[data-ajax-nav]');
            if (!link) return;

            event.preventDefault();
            loadIntoRegion(region, link.href, true);
        });
    });

    window.addEventListener('popstate', () => {
        const primaryRegion = document.querySelector('[data-ajax-region]');
        if (primaryRegion) {
            loadIntoRegion(primaryRegion, window.location.href, false);
        }
    });
}

/**
 * 3. Tombol 1-Ketuk "Kunci Sudah Kembali" Tanpa Refresh
 */
function initAjaxKeyReturn() {
    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('form[data-ajax-key-form]');
        if (!form) return;

        event.preventDefault();

        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn ? submitBtn.textContent : '';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan...';
        }

        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const headers = {
            ...AJAX_HEADERS,
            Accept: 'application/json',
        };
        if (csrfMeta) {
            headers['X-CSRF-TOKEN'] = csrfMeta.content;
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers,
                body: new FormData(form),
            });

            if (response.redirected || !response.ok) {
                form.removeAttribute('data-ajax-key-form');
                form.submit();
                return;
            }

            const result = await response.json();
            if (!result.ok) {
                form.removeAttribute('data-ajax-key-form');
                form.submit();
                return;
            }

            const mode = form.getAttribute('data-ajax-key-form');

            if (mode === 'dashboard') {
                const card = form.closest('[data-alert-card]');
                if (card) {
                    card.classList.add('opacity-0', 'scale-95', 'transition', 'duration-200');
                    setTimeout(() => {
                        card.remove();
                        const remaining = document.querySelectorAll('#dashboard-alerts-section [data-alert-card]');
                        const allClear = document.getElementById('dashboard-all-clear');
                        if (remaining.length === 0 && allClear) {
                            allClear.classList.remove('hidden');
                        }
                    }, 180);
                }
            } else {
                const statusBox = form.closest('[data-key-status-box]');
                if (statusBox) {
                    const doneBadge = document.createElement('div');
                    doneBadge.className = 'text-xs font-semibold text-success-700';
                    doneBadge.textContent = 'Kunci sudah dikembalikan ✓';
                    statusBox.replaceWith(doneBadge);
                }
            }
        } catch {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
            form.removeAttribute('data-ajax-key-form');
            form.submit();
        }
    });
}

/**
 * 4. Pengunci Tombol Simpan (Mencegah Klik Ganda di HP)
 */
function initSubmitOnceGuard() {
    document.addEventListener('submit', (event) => {
        if (event.defaultPrevented) return;

        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.method.toLowerCase() !== 'post') return;
        if (form.hasAttribute('data-ajax-key-form') || form.hasAttribute('data-ajax-search-form')) return;

        const submitBtn = form.querySelector('button[type="submit"]');
        if (!submitBtn || submitBtn.disabled) return;

        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-75', 'cursor-not-allowed');

        const currentLabel = submitBtn.textContent.trim();
        if (currentLabel.length > 10) {
            submitBtn.textContent = 'Menyimpan...';
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initAjaxSearch();
    initAjaxRegions();
    initAjaxKeyReturn();
    initSubmitOnceGuard();
});
