/**
 * MiniKos — Progressive Enhancement AJAX (Vanilla JS Modern)
 *
 * Fitur:
 * 1. Live Search Penghuni (Debounce 200ms + AbortController + tombol Reset)
 * 2. Navigasi Partial Tanpa Refresh (Filter Kamar, Pindah Bulan & Tab Pembayaran + History API)
 * 3. Tombol 1-Ketuk "Kunci Sudah Kembali" via Fetch PATCH + CSRF + Toast
 * 4. Bottom Sheet Konfirmasi Ramah Jempol (pengganti confirm() bawaan browser)
 * 5. Lightbox Pratinjau Dokumen & Bukti Transfer di Dalam Aplikasi
 * 6. Helper Format Rupiah Real-Time (Anti Salah Ketik Nol)
 * 7. Pratinjau Foto / File Sebelum Upload
 * 8. Pengunci Tombol Form (Anti Double-Click saat sinyal HP lambat)
 */

const AJAX_HEADERS = {
    'X-Requested-With': 'XMLHttpRequest',
};

let toastTimer = null;

function triggerSwapAnimation(el) {
    if (!el) return;
    el.classList.remove('mk-swap-in');
    void el.offsetWidth;
    el.classList.add('mk-swap-in');
}

function showToast(message) {
    const toast = document.getElementById('app-toast');
    if (!toast || !message) return;

    clearTimeout(toastTimer);
    toast.textContent = message;
    toast.classList.remove('hidden');

    requestAnimationFrame(() => {
        toast.classList.remove('opacity-0', 'translate-y-2');
    });

    toastTimer = setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => {
            toast.classList.add('hidden');
        }, 200);
    }, 2800);
}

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
            triggerSwapAnimation(container);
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
            triggerSwapAnimation(region);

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
                        const countBadge = document.getElementById('dashboard-alerts-count');
                        if (countBadge) {
                            if (remaining.length === 0) {
                                countBadge.classList.add('hidden');
                            } else {
                                countBadge.textContent = String(remaining.length);
                            }
                        }
                        if (remaining.length === 0 && allClear) {
                            allClear.classList.remove('hidden');
                        }
                    }, 180);
                }
                showToast('Kunci ditandai sudah dikembalikan ✓');
            } else {
                const statusBox = form.closest('[data-key-status-box]');
                if (statusBox) {
                    const doneBadge = document.createElement('div');
                    doneBadge.className = 'text-xs font-semibold text-emerald-700';
                    doneBadge.textContent = 'Kunci sudah dikembalikan ✓';
                    statusBox.replaceWith(doneBadge);
                }
                showToast('Kunci ditandai sudah dikembalikan ✓');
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
 * 4. Bottom Sheet Konfirmasi (Pengganti confirm() Bawaan Browser)
 */
function initConfirmSheet() {
    const sheet = document.getElementById('confirm-sheet');
    if (!sheet) return;

    const panel = document.getElementById('confirm-sheet-panel');
    const titleEl = document.getElementById('confirm-sheet-title');
    const messageEl = document.getElementById('confirm-sheet-message');
    const cancelBtn = document.getElementById('confirm-sheet-cancel');
    const okBtn = document.getElementById('confirm-sheet-ok');
    let pendingForm = null;
    let closeTimer = null;

    function openSheet() {
        clearTimeout(closeTimer);
        sheet.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                sheet.classList.remove('opacity-0');
                if (panel) {
                    panel.classList.remove('translate-y-full', 'sm:translate-y-4', 'sm:scale-95', 'opacity-0');
                }
            });
        });
    }

    function closeSheet(immediate = false) {
        clearTimeout(closeTimer);
        pendingForm = null;
        document.body.classList.remove('overflow-hidden');
        sheet.classList.add('opacity-0');
        if (panel) {
            panel.classList.add('translate-y-full', 'sm:translate-y-4', 'sm:scale-95', 'opacity-0');
        }

        if (immediate) {
            sheet.classList.add('hidden');
            return;
        }

        closeTimer = setTimeout(() => {
            sheet.classList.add('hidden');
        }, 220);
    }

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        const message = form.getAttribute('data-confirm-message');
        if (!message) return;

        if (form.dataset.confirmed === 'true') {
            delete form.dataset.confirmed;
            return;
        }

        event.preventDefault();
        pendingForm = form;

        if (titleEl) {
            titleEl.textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi';
        }
        if (messageEl) {
            messageEl.textContent = message;
        }
        if (okBtn) {
            okBtn.textContent = form.getAttribute('data-confirm-label') || 'Ya, Lanjutkan';
        }

        openSheet();
    });

    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => closeSheet(false));
    }

    sheet.addEventListener('click', (event) => {
        if (event.target === sheet) {
            closeSheet(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !sheet.classList.contains('hidden')) {
            closeSheet(false);
        }
    });

    if (okBtn) {
        okBtn.addEventListener('click', () => {
            if (!pendingForm) return;
            const formToSubmit = pendingForm;
            formToSubmit.dataset.confirmed = 'true';
            closeSheet(true);
            if (typeof formToSubmit.requestSubmit === 'function') {
                formToSubmit.requestSubmit();
            } else {
                formToSubmit.submit();
            }
        });
    }
}

/**
 * 5. Lightbox Pratinjau Dokumen & Bukti Transfer
 */
function initDocLightbox() {
    const lightbox = document.getElementById('doc-lightbox');
    if (!lightbox) return;

    const titleEl = document.getElementById('doc-lightbox-title');
    const stageEl = document.getElementById('doc-lightbox-stage');
    const loadingEl = document.getElementById('doc-lightbox-loading');
    const imgEl = document.getElementById('doc-lightbox-img');
    const fallbackEl = document.getElementById('doc-lightbox-fallback');
    const fallbackLinkEl = document.getElementById('doc-lightbox-fallback-link');
    const externalLinkEl = document.getElementById('doc-lightbox-external');
    const closeTopBtn = document.getElementById('doc-lightbox-close');
    const closeBottomBtn = document.getElementById('doc-lightbox-close-bottom');
    let closeTimer = null;

    function revealContent(el) {
        if (!el) return;
        el.classList.remove('hidden');
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                el.classList.remove('scale-95', 'opacity-0');
            });
        });
    }

    function resetContent(el) {
        if (!el) return;
        el.classList.add('hidden', 'scale-95', 'opacity-0');
    }

    function closeLightbox() {
        clearTimeout(closeTimer);
        document.body.classList.remove('overflow-hidden');
        lightbox.classList.add('opacity-0');
        if (imgEl) imgEl.classList.add('scale-95', 'opacity-0');
        if (fallbackEl) fallbackEl.classList.add('scale-95', 'opacity-0');

        closeTimer = setTimeout(() => {
            lightbox.classList.add('hidden');
            if (imgEl) {
                imgEl.onload = null;
                imgEl.onerror = null;
                imgEl.src = '';
            }
            resetContent(imgEl);
            resetContent(fallbackEl);
            if (loadingEl) loadingEl.classList.add('hidden');
        }, 200);
    }

    document.addEventListener('click', (event) => {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const link = event.target.closest('a[data-doc-lightbox]');
        if (!link) return;

        event.preventDefault();
        clearTimeout(closeTimer);

        const url = link.href;
        const title = link.getAttribute('data-doc-title') || 'Dokumen';
        const ext = (link.getAttribute('data-doc-ext') || '').toLowerCase();

        if (titleEl) titleEl.textContent = title;
        if (externalLinkEl) externalLinkEl.href = url;
        if (fallbackLinkEl) fallbackLinkEl.href = url;

        lightbox.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                lightbox.classList.remove('opacity-0');
            });
        });

        if (ext === 'pdf') {
            if (loadingEl) loadingEl.classList.add('hidden');
            resetContent(imgEl);
            revealContent(fallbackEl);
            return;
        }

        if (loadingEl) loadingEl.classList.remove('hidden');
        resetContent(imgEl);
        resetContent(fallbackEl);

        if (imgEl) {
            imgEl.onload = () => {
                if (loadingEl) loadingEl.classList.add('hidden');
                revealContent(imgEl);
            };
            imgEl.onerror = () => {
                if (loadingEl) loadingEl.classList.add('hidden');
                resetContent(imgEl);
                revealContent(fallbackEl);
            };
            imgEl.src = url;
        }
    });

    if (closeTopBtn) closeTopBtn.addEventListener('click', closeLightbox);
    if (closeBottomBtn) closeBottomBtn.addEventListener('click', closeLightbox);

    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox || event.target === stageEl) {
            closeLightbox();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !lightbox.classList.contains('hidden')) {
            closeLightbox();
        }
    });
}

/**
 * 6. Helper Format Rupiah Real-Time (Anti Salah Ketik Nol)
 */
function initRupiahPreview() {
    const inputs = document.querySelectorAll('input[data-rupiah-preview]');
    if (inputs.length === 0) return;

    const formatter = new Intl.NumberFormat('id-ID');

    inputs.forEach((input) => {
        const selector = input.getAttribute('data-rupiah-preview');
        const target = selector ? document.querySelector(selector) : null;
        if (!target) return;

        function updateReadout() {
            const digits = input.value.replace(/\D/g, '');
            const numeric = digits === '' ? 0 : Number(digits);
            if (!digits || Number.isNaN(numeric) || numeric <= 0) {
                target.textContent = '';
                target.classList.add('hidden');
                return;
            }
            target.textContent = `Terbaca: Rp ${formatter.format(numeric)}`;
            target.classList.remove('hidden');
        }

        input.addEventListener('input', updateReadout);
        input.addEventListener('change', updateReadout);
        updateReadout();
    });
}

/**
 * 7. Pratinjau Foto / File Sebelum Upload
 */
function initFilePreview() {
    const inputs = document.querySelectorAll('input[type="file"][data-file-preview]');
    if (inputs.length === 0) return;

    const objectUrls = new WeakMap();

    function formatSize(bytes) {
        if (bytes < 1024 * 1024) {
            return `${Math.max(1, Math.round(bytes / 1024))} KB`;
        }
        return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
    }

    inputs.forEach((input) => {
        const selector = input.getAttribute('data-file-preview');
        const target = selector ? document.querySelector(selector) : null;
        if (!target) return;

        input.addEventListener('change', () => {
            const prevUrl = objectUrls.get(input);
            if (prevUrl) {
                URL.revokeObjectURL(prevUrl);
                objectUrls.delete(input);
            }

            target.innerHTML = '';
            const file = input.files && input.files[0];
            if (!file) {
                target.classList.add('hidden');
                return;
            }

            const wrapper = document.createElement('div');
            wrapper.className = 'p-2.5 rounded-xl bg-white border border-slate-200 space-y-2';

            if (file.type && file.type.startsWith('image/')) {
                const url = URL.createObjectURL(file);
                objectUrls.set(input, url);

                const img = document.createElement('img');
                img.src = url;
                img.alt = 'Pratinjau file yang dipilih';
                img.className = 'max-h-48 w-full rounded-lg object-contain bg-slate-50 border border-slate-100';
                wrapper.appendChild(img);
            } else {
                const badge = document.createElement('div');
                badge.className = 'inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-900 text-xs font-extrabold';
                badge.textContent = 'Dokumen Terpilih';
                wrapper.appendChild(badge);
            }

            const caption = document.createElement('div');
            caption.className = 'text-xs font-semibold text-slate-600 truncate';
            caption.textContent = `${file.name} (${formatSize(file.size)})`;
            wrapper.appendChild(caption);

            target.appendChild(wrapper);
            target.classList.remove('hidden');
        });
    });
}

/**
 * 8. Pengunci Tombol Simpan (Mencegah Klik Ganda di HP)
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
    initConfirmSheet();
    initDocLightbox();
    initRupiahPreview();
    initFilePreview();
    initSubmitOnceGuard();
});
