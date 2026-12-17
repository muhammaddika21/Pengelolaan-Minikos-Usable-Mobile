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
                target.classList.remove('inline-flex');
                return;
            }
            target.textContent = `Terbaca: Rp ${formatter.format(numeric)}`;
            target.classList.remove('hidden');
            target.classList.add('inline-flex');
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
        const labelSelector = input.getAttribute('data-file-label');
        const labelTarget = labelSelector ? document.querySelector(labelSelector) : null;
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
                if (labelTarget) {
                    labelTarget.textContent = 'Belum ada file dipilih';
                    labelTarget.classList.remove('text-slate-800', 'font-semibold');
                    labelTarget.classList.add('text-slate-500');
                }
                return;
            }

            if (labelTarget) {
                labelTarget.textContent = file.name;
                labelTarget.classList.remove('text-slate-500');
                labelTarget.classList.add('text-slate-800', 'font-semibold');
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

/**
 * 9. Custom Dropdown (Pengganti <select> Bawaan Browser yang Seragam di Semua Halaman)
 */
const openPopovers = new Set();

function closeAllPopovers(except = null) {
    openPopovers.forEach((entry) => {
        if (entry !== except) {
            entry.close();
        }
    });
}

function positionPopover(trigger, popover) {
    popover.classList.remove('is-above');
    const rect = trigger.getBoundingClientRect();
    const spaceBelow = window.innerHeight - rect.bottom;
    const popoverHeight = popover.offsetHeight || 280;
    if (spaceBelow < popoverHeight + 24 && rect.top > popoverHeight + 24) {
        popover.classList.add('is-above');
    }
}

function initCustomSelects() {
    const selects = document.querySelectorAll('select:not([data-native-select])');
    if (selects.length === 0) return;

    selects.forEach((select) => {
        if (select.dataset.mkSelectReady === 'true') return;
        select.dataset.mkSelectReady = 'true';

        const wrap = document.createElement('div');
        wrap.className = 'mk-field-wrap';
        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(select);
        select.classList.add('mk-native-hidden');
        select.tabIndex = -1;

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'mk-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const labelSpan = document.createElement('span');
        labelSpan.className = 'mk-trigger-text';

        const chevron = document.createElement('span');
        chevron.setAttribute('aria-hidden', 'true');
        chevron.innerHTML =
            '<svg class="mk-trigger-icon mk-trigger-chevron" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>';

        trigger.appendChild(labelSpan);
        trigger.appendChild(chevron);

        const popover = document.createElement('div');
        popover.className = 'mk-popover hidden';
        popover.setAttribute('role', 'listbox');

        const list = document.createElement('div');
        list.className = 'mk-select-list';
        popover.appendChild(list);

        wrap.appendChild(trigger);
        wrap.appendChild(popover);

        let isOpen = false;
        const entry = {
            close: () => {
                if (!isOpen) return;
                isOpen = false;
                trigger.setAttribute('aria-expanded', 'false');
                popover.classList.add('hidden');
                openPopovers.delete(entry);
            },
        };

        function syncTrigger() {
            const selected = select.options[select.selectedIndex];
            const text = selected ? selected.textContent.trim() : '';
            const isEmpty = !selected || selected.value === '';
            labelSpan.textContent = text || 'Pilih...';
            labelSpan.classList.toggle('is-placeholder', isEmpty);
        }

        function renderOptions() {
            list.innerHTML = '';
            Array.from(select.options).forEach((opt, idx) => {
                const isSelected = idx === select.selectedIndex;
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.setAttribute('role', 'option');
                btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                btn.className = 'mk-select-option';
                if (isSelected) btn.classList.add('is-selected');
                if (opt.value === '') btn.classList.add('is-placeholder');
                if (opt.disabled) btn.disabled = true;

                const textEl = document.createElement('span');
                textEl.className = 'truncate';
                textEl.textContent = opt.textContent.trim();
                btn.appendChild(textEl);

                if (isSelected) {
                    const check = document.createElement('span');
                    check.setAttribute('aria-hidden', 'true');
                    check.innerHTML =
                        '<svg class="mk-select-check" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>';
                    btn.appendChild(check);
                }

                btn.addEventListener('click', () => {
                    if (select.selectedIndex !== idx) {
                        select.selectedIndex = idx;
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    syncTrigger();
                    entry.close();
                    trigger.focus();
                });

                list.appendChild(btn);
            });
        }

        function open() {
            closeAllPopovers(entry);
            renderOptions();
            isOpen = true;
            trigger.setAttribute('aria-expanded', 'true');
            popover.classList.remove('hidden');
            positionPopover(trigger, popover);
            openPopovers.add(entry);

            const activeBtn = list.querySelector('.is-selected');
            if (activeBtn) {
                activeBtn.scrollIntoView({ block: 'nearest' });
            }
        }

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            if (isOpen) {
                entry.close();
            } else {
                open();
            }
        });

        trigger.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
                if (!isOpen) {
                    event.preventDefault();
                    open();
                }
            } else if (event.key === 'Escape') {
                entry.close();
            }
        });

        popover.addEventListener('click', (event) => event.stopPropagation());
        select.addEventListener('change', syncTrigger);

        if (select.id) {
            document.querySelectorAll(`label[for="${CSS.escape(select.id)}"]`).forEach((lbl) => {
                lbl.addEventListener('click', (event) => {
                    event.preventDefault();
                    trigger.focus();
                    open();
                });
            });
        }

        syncTrigger();
    });
}

/**
 * 10. Custom Date Picker Berbahasa Indonesia (Pengganti <input type="date"> Bawaan Browser)
 */
const ID_MONTHS = [
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember',
];
const ID_WEEKDAYS = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

function parseIsoDate(str) {
    if (!str || !/^\d{4}-\d{2}-\d{2}$/.test(str)) return null;
    const [y, m, d] = str.split('-').map(Number);
    return new Date(y, m - 1, d);
}

function toIsoDate(date) {
    const y = date.getFullYear();
    const m = String(date.getMonth() + 1).padStart(2, '0');
    const d = String(date.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
}

function formatIndonesianDate(date) {
    if (!date) return '';
    return `${date.getDate()} ${ID_MONTHS[date.getMonth()]} ${date.getFullYear()}`;
}

function initCustomDatePickers() {
    const inputs = document.querySelectorAll('input[type="date"]:not([data-native-date])');
    if (inputs.length === 0) return;

    inputs.forEach((input) => {
        if (input.dataset.mkDateReady === 'true') return;
        input.dataset.mkDateReady = 'true';

        const wrap = document.createElement('div');
        wrap.className = 'mk-field-wrap';
        input.parentNode.insertBefore(wrap, input);
        wrap.appendChild(input);
        input.classList.add('mk-native-hidden');
        input.tabIndex = -1;

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'mk-trigger';
        trigger.setAttribute('aria-haspopup', 'dialog');
        trigger.setAttribute('aria-expanded', 'false');

        const labelSpan = document.createElement('span');
        labelSpan.className = 'mk-trigger-text';

        const calIcon = document.createElement('span');
        calIcon.setAttribute('aria-hidden', 'true');
        calIcon.innerHTML =
            '<svg class="mk-trigger-icon mk-trigger-cal" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>';

        trigger.appendChild(labelSpan);
        trigger.appendChild(calIcon);

        const popover = document.createElement('div');
        popover.className = 'mk-popover mk-date-popover hidden';
        popover.setAttribute('role', 'dialog');
        popover.setAttribute('aria-label', 'Pilih Tanggal');

        wrap.appendChild(trigger);
        wrap.appendChild(popover);

        let isOpen = false;
        let viewYear = new Date().getFullYear();
        let viewMonth = new Date().getMonth();

        const entry = {
            close: () => {
                if (!isOpen) return;
                isOpen = false;
                trigger.setAttribute('aria-expanded', 'false');
                popover.classList.add('hidden');
                openPopovers.delete(entry);
            },
        };

        function getBounds() {
            return {
                min: parseIsoDate(input.min),
                max: parseIsoDate(input.max),
            };
        }

        function isOutOfBounds(date) {
            const { min, max } = getBounds();
            if (min && date < min) return true;
            if (max && date > max) return true;
            return false;
        }

        function syncTrigger() {
            const parsed = parseIsoDate(input.value);
            if (parsed) {
                labelSpan.textContent = formatIndonesianDate(parsed);
                labelSpan.classList.remove('is-placeholder');
            } else {
                labelSpan.textContent = 'Pilih tanggal...';
                labelSpan.classList.add('is-placeholder');
            }
        }

        function selectDate(date) {
            if (isOutOfBounds(date)) return;
            input.value = toIsoDate(date);
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
            syncTrigger();
            entry.close();
            trigger.focus();
        }

        function renderCalendar() {
            const selected = parseIsoDate(input.value);
            const selectedIso = selected ? toIsoDate(selected) : '';
            const today = new Date();
            const todayIso = toIsoDate(today);

            popover.innerHTML = '';

            // Header
            const header = document.createElement('div');
            header.className = 'mk-date-header';

            const prevBtn = document.createElement('button');
            prevBtn.type = 'button';
            prevBtn.className = 'mk-date-nav-btn';
            prevBtn.setAttribute('aria-label', 'Bulan sebelumnya');
            prevBtn.innerHTML =
                '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>';
            prevBtn.addEventListener('click', () => {
                viewMonth -= 1;
                if (viewMonth < 0) {
                    viewMonth = 11;
                    viewYear -= 1;
                }
                renderCalendar();
            });

            const title = document.createElement('div');
            title.className = 'mk-date-title';
            title.textContent = `${ID_MONTHS[viewMonth]} ${viewYear}`;

            const nextBtn = document.createElement('button');
            nextBtn.type = 'button';
            nextBtn.className = 'mk-date-nav-btn';
            nextBtn.setAttribute('aria-label', 'Bulan berikutnya');
            nextBtn.innerHTML =
                '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>';
            nextBtn.addEventListener('click', () => {
                viewMonth += 1;
                if (viewMonth > 11) {
                    viewMonth = 0;
                    viewYear += 1;
                }
                renderCalendar();
            });

            header.appendChild(prevBtn);
            header.appendChild(title);
            header.appendChild(nextBtn);
            popover.appendChild(header);

            // Weekdays
            const weekdaysRow = document.createElement('div');
            weekdaysRow.className = 'mk-date-weekdays';
            ID_WEEKDAYS.forEach((dayName) => {
                const cell = document.createElement('div');
                cell.className = 'mk-date-weekday';
                cell.textContent = dayName;
                weekdaysRow.appendChild(cell);
            });
            popover.appendChild(weekdaysRow);

            // Days grid
            const grid = document.createElement('div');
            grid.className = 'mk-date-grid';

            const firstOfMonth = new Date(viewYear, viewMonth, 1);
            const startWeekday = firstOfMonth.getDay();
            const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
            const daysInPrevMonth = new Date(viewYear, viewMonth, 0).getDate();

            const totalCells = Math.ceil((startWeekday + daysInMonth) / 7) * 7;

            for (let i = 0; i < totalCells; i += 1) {
                let cellDate;
                let isOutside = false;

                if (i < startWeekday) {
                    const d = daysInPrevMonth - startWeekday + i + 1;
                    cellDate = new Date(viewYear, viewMonth - 1, d);
                    isOutside = true;
                } else if (i >= startWeekday + daysInMonth) {
                    const d = i - (startWeekday + daysInMonth) + 1;
                    cellDate = new Date(viewYear, viewMonth + 1, d);
                    isOutside = true;
                } else {
                    const d = i - startWeekday + 1;
                    cellDate = new Date(viewYear, viewMonth, d);
                }

                const iso = toIsoDate(cellDate);
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'mk-date-day';
                btn.textContent = String(cellDate.getDate());
                if (isOutside) btn.classList.add('is-outside');
                if (iso === todayIso) btn.classList.add('is-today');
                if (iso === selectedIso) btn.classList.add('is-selected');
                if (isOutOfBounds(cellDate)) btn.disabled = true;

                btn.addEventListener('click', () => selectDate(cellDate));
                grid.appendChild(btn);
            }
            popover.appendChild(grid);

            // Footer
            const footer = document.createElement('div');
            footer.className = 'mk-date-footer';

            const todayBtn = document.createElement('button');
            todayBtn.type = 'button';
            todayBtn.className = 'mk-date-today-btn';
            todayBtn.textContent = 'Hari Ini';
            const todayClean = new Date(today.getFullYear(), today.getMonth(), today.getDate());
            if (isOutOfBounds(todayClean)) {
                todayBtn.disabled = true;
                todayBtn.style.opacity = '0.45';
            }
            todayBtn.addEventListener('click', () => selectDate(todayClean));

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'mk-date-close-btn';
            closeBtn.textContent = 'Tutup';
            closeBtn.addEventListener('click', () => entry.close());

            footer.appendChild(todayBtn);
            footer.appendChild(closeBtn);
            popover.appendChild(footer);
        }

        function open() {
            closeAllPopovers(entry);
            const current = parseIsoDate(input.value) || new Date();
            viewYear = current.getFullYear();
            viewMonth = current.getMonth();
            renderCalendar();
            isOpen = true;
            trigger.setAttribute('aria-expanded', 'true');
            popover.classList.remove('hidden');
            positionPopover(trigger, popover);
            openPopovers.add(entry);
        }

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            if (isOpen) {
                entry.close();
            } else {
                open();
            }
        });

        popover.addEventListener('click', (event) => event.stopPropagation());
        input.addEventListener('change', syncTrigger);

        if (input.id) {
            document.querySelectorAll(`label[for="${CSS.escape(input.id)}"]`).forEach((lbl) => {
                lbl.addEventListener('click', (event) => {
                    event.preventDefault();
                    trigger.focus();
                    open();
                });
            });
        }

        syncTrigger();
    });
}

document.addEventListener('click', () => closeAllPopovers());
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeAllPopovers();
    }
});

document.addEventListener('DOMContentLoaded', () => {
    initAjaxSearch();
    initAjaxRegions();
    initAjaxKeyReturn();
    initConfirmSheet();
    initDocLightbox();
    initRupiahPreview();
    initFilePreview();
    initSubmitOnceGuard();
    initCustomSelects();
    initCustomDatePickers();
});
