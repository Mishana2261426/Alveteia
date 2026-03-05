document.addEventListener('DOMContentLoaded', function () {
    const wrap = document.getElementById('searchRes');
    if (!wrap) return;

    if (typeof WP_SEARCH_AJAX === 'undefined') return;

    const ajaxUrl = WP_SEARCH_AJAX.ajax_url;
    const nonce   = WP_SEARCH_AJAX.nonce;

    const q    = wrap.dataset.s || '';
    let type   = wrap.dataset.type || 'all';

    const tabs       = document.getElementById('searchTabs');
    const list       = document.getElementById('searchList');
    const bottom     = document.getElementById('searchBottom');
    const pagination = document.getElementById('searchPagination');
    const moreBtn    = document.getElementById('searchMore');

    let page = 1;
    let maxPages = 1;
    let loading = false;

    function setActiveTab(t) {
        if (!tabs) return;
        tabs.querySelectorAll('button[data-filter]').forEach(btn => {
            btn.classList.remove('active');
        });
        const active = tabs.querySelector(`button[data-filter="${t}"]`);
        if (active) active.classList.add('active');
    }

    function buildFormData(obj) {
        const fd = new FormData();
        Object.keys(obj).forEach(k => fd.append(k, obj[k]));
        return fd;
    }

    function updateBottom() {
        if (!bottom) return;

        if (list.children.length > 0) {
            bottom.style.display = '';
        } else {
            bottom.style.display = 'none';
        }

        if (moreBtn) {
            moreBtn.style.display = (page < maxPages) ? '' : 'none';
        }
    }

    // --- СКРЫТИЕ ПУСТЫХ ТАБОВ ---
    function applyTabVisibility(counts) {
        if (!tabs || !counts) return;

        tabs.querySelectorAll('button[data-filter]').forEach(btn => {
            const key = btn.dataset.filter;

            // "all" показываем если есть хоть что-то
            if (key === 'all') {
                btn.style.display = (counts.all > 0) ? '' : 'none';
                return;
            }

            const n = counts[key] ? parseInt(counts[key], 10) : 0;
            btn.style.display = (n > 0) ? '' : 'none';
        });

        // если активный таб скрыли — переключаемся на первый видимый
        const activeBtn = tabs.querySelector('button.active');
        if (activeBtn && activeBtn.style.display === 'none') {
            activeBtn.classList.remove('active');

            const firstVisible = Array.from(
                tabs.querySelectorAll('button[data-filter]')
            ).find(b => b.style.display !== 'none');

            if (firstVisible) {
                type = firstVisible.dataset.filter;
                firstVisible.classList.add('active');
            }
        }
    }

    async function load(p, mode) {
        if (loading) return;
        loading = true;

        const fd = buildFormData({
            action: 'wp_search_load',
            nonce: nonce,
            s: q,
            paged: p,
            type: type,
        });

        try {
            const res  = await fetch(ajaxUrl, { method: 'POST', body: fd });
            const json = await res.json();

            if (!json || !json.success) {
                loading = false;
                return;
            }

            // применяем скрытие табов
            applyTabVisibility(json.data.counts);

            maxPages = json.data.max_pages || 1;

            if (mode === 'replace') {
                list.innerHTML = json.data.html || '';
                page = p;
            } else {
                const tmp = document.createElement('div');
                tmp.innerHTML = json.data.html || '';
                while (tmp.firstChild) list.appendChild(tmp.firstChild);
                page = p;
            }

            pagination.innerHTML = json.data.pagination || '';
            updateBottom();

        } catch (e) {
            console.error(e);
        } finally {
            loading = false;
        }
    }

    // Первая загрузка
    setActiveTab(type);
    load(1, 'replace');

    // Табы
    if (tabs) {
        tabs.addEventListener('click', function (e) {
            const btn = e.target.closest('button[data-filter]');
            if (!btn) return;

            if (btn.style.display === 'none') return;

            type = btn.dataset.filter;
            setActiveTab(type);

            load(1, 'replace');
        });
    }

    // Показать еще
    if (moreBtn) {
        moreBtn.addEventListener('click', function (e) {
            e.preventDefault();
            if (page >= maxPages) return;
            load(page + 1, 'append');
        });
    }

    // Пагинация
    if (pagination) {
        pagination.addEventListener('click', function (e) {
            const a = e.target.closest('a');
            if (!a) return;

            if (a.textContent.trim() === '...') return;

            const targetPage = a.dataset.page
                ? parseInt(a.dataset.page, 10)
                : NaN;

            if (!Number.isFinite(targetPage)) return;

            e.preventDefault();

            load(targetPage, 'replace');
            window.scrollTo({
                top: wrap.offsetTop - 20,
                behavior: 'smooth'
            });
        });
    }
});
