(function () {
    'use strict';

    const root = document.querySelector('.js-promo-list');
    if (!root) return;

    const paginationWrap = document.querySelector('.js-promo-pagination');
    const btnMore = document.querySelector('.js-promo-loadmore');

    const ajaxUrl = (window.PROMO_AJAX && window.PROMO_AJAX.url) ? window.PROMO_AJAX.url : '';
    const nonce = (window.PROMO_AJAX && window.PROMO_AJAX.nonce) ? window.PROMO_AJAX.nonce : '';

    function getPageFromUrl() {
        const url = new URL(window.location.href);

        let p = parseInt(url.searchParams.get('paged') || '0', 10);
        if (p > 0) return p;

        p = parseInt(url.searchParams.get('page') || '0', 10);
        if (p > 0) return p;

        const m = url.pathname.match(/\/page\/(\d+)\/?$/);
        if (m) {
            p = parseInt(m[1], 10);
            if (p > 0) return p;
        }

        return 0;
    }

    function getInitialPage() {
        const pUrl = getPageFromUrl();
        if (pUrl > 0) return pUrl;

        const pData = parseInt(root.dataset.page || '0', 10);
        if (pData > 0) return pData;

        return 1;
    }

    const state = {
        postType: root.dataset.postType || 'promo',
        ppp: parseInt(root.dataset.ppp || '6', 10),
        page: getInitialPage(),
        max: parseInt(root.dataset.max || '1', 10),
        base: root.dataset.base || window.location.href,
        loading: false,
    };

    root.dataset.page = String(state.page);

    function updateMoreButton() {
        if (!btnMore) return;
        btnMore.style.display = (state.page >= state.max) ? 'none' : '';
    }

    function setLoading(isLoading) {
        state.loading = isLoading;
        if (btnMore) {
            btnMore.classList.toggle('is-loading', isLoading);
            btnMore.setAttribute('aria-busy', isLoading ? 'true' : 'false');
        }
        if (paginationWrap) {
            paginationWrap.classList.toggle('is-loading', isLoading);
        }
    }

    function normalizeBase(base) {
        try {
            const u = new URL(base, window.location.origin);
            u.searchParams.delete('paged');
            u.searchParams.delete('page');
            u.pathname = u.pathname.replace(/\/page\/\d+\/?$/, '/');
            return u.toString();
        } catch (e) {
            return base;
        }
    }

    function buildFormData(page) {
        const fd = new FormData();
        fd.append('action', 'promo_load');
        fd.append('nonce', nonce);
        fd.append('post_type', state.postType);
        fd.append('ppp', String(state.ppp));
        fd.append('page', String(page));
        fd.append('base', normalizeBase(state.base));
        return fd;
    }

    async function requestPage(page) {
        if (!ajaxUrl) throw new Error('PROMO_AJAX.url is empty');

        const res = await fetch(ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: buildFormData(page),
        });

        const json = await res.json();
        if (!json || json.success !== true) {
            throw new Error((json && json.data && json.data.message) ? json.data.message : 'AJAX error');
        }
        return json.data;
    }

    function appendHTML(container, html) {
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        while (tmp.firstChild) container.appendChild(tmp.firstChild);
    }

    function replaceHTML(container, html) {
        container.innerHTML = html;
    }

    function pushUrl(page) {
        const u = new URL(normalizeBase(window.location.href));
        if (page <= 1) {
            u.searchParams.delete('paged');
        } else {
            u.searchParams.set('paged', String(page));
        }
        window.history.pushState({ promoPage: page }, '', u.toString());
    }

    async function goToPage(page, mode) {
        if (state.loading) return;

        page = parseInt(page, 10);
        if (!page || page < 1) page = 1;

        setLoading(true);

        try {
            const data = await requestPage(page);

            state.page = parseInt(data.page, 10) || page;
            state.max = parseInt(data.max, 10) || state.max;

            root.dataset.page = String(state.page);
            root.dataset.max = String(state.max);

            if (mode === 'append') {
                appendHTML(root, data.items_html);
            } else {
                replaceHTML(root, data.items_html);
                pushUrl(state.page);
            }

            if (paginationWrap && data.pagination_inner_html) {
                // ВАЖНО: вставляем только внутренности пагинации, без обёртки .js-promo-pagination
                paginationWrap.innerHTML = data.pagination_inner_html;
            }

            updateMoreButton();
        } catch (e) {
            console.error(e);
        } finally {
            setLoading(false);
        }
    }

    // Load more
    if (btnMore) {
        btnMore.addEventListener('click', function (e) {
            e.preventDefault();
            if (state.page >= state.max) return;
            goToPage(state.page + 1, 'append');
        });
    }

    // Pagination (делегирование)
    if (paginationWrap) {
        paginationWrap.addEventListener('click', function (e) {
            const a = e.target.closest('a');
            if (!a) return;

            if (a.getAttribute('aria-disabled') === 'true') {
                e.preventDefault();
                return;
            }

            const href = a.getAttribute('href') || '';
            if (!href || href === '#') {
                e.preventDefault();
                return;
            }

            e.preventDefault();

            let page = 0;

            try {
                const u = new URL(href, window.location.origin);
                page = parseInt(u.searchParams.get('paged') || '0', 10);
                if (!page) page = parseInt(u.searchParams.get('page') || '0', 10);

                if (!page) {
                    const m = u.pathname.match(/\/page\/(\d+)\/?$/);
                    if (m) page = parseInt(m[1], 10);
                }
            } catch (err) {
                const m = href.match(/\/page\/(\d+)\//);
                if (m) page = parseInt(m[1], 10);
            }

            if (!page) page = 1;

            goToPage(page, 'replace');
        });
    }

    window.addEventListener('popstate', function (evt) {
        const page = (evt.state && evt.state.promoPage)
            ? parseInt(evt.state.promoPage, 10)
            : getInitialPage();

        goToPage(page, 'replace');
    });

    updateMoreButton();
})();
