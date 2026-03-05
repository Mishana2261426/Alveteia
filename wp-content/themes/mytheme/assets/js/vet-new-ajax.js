jQuery(function ($) {
    const $root = $('.vet-new');
    if (!$root.length) return;

    const $list = $('#vet-new-list');
    const $pagWrap = $('#vet-new-pagination');

    let isLoading = false;

    function getPageFromHref(href) {
        if (!href) return 1;

        let m = href.match(/\/page\/(\d+)\/?/i);
        if (m && m[1]) return parseInt(m[1], 10);

        m = href.match(/[?&](paged|page)=(\d+)/i);
        if (m && m[2]) return parseInt(m[2], 10);

        return 1;
    }

    function getBaseUrl() {
        const u = new URL(window.location.href);
        u.searchParams.delete('paged');
        u.searchParams.delete('page');
        u.pathname = u.pathname.replace(/\/page\/\d+\/?/i, '/');
        return u;
    }

    function buildUrlForPage(page) {
        const u = getBaseUrl();
        if (page > 1) u.pathname = u.pathname.replace(/\/$/, '') + '/page/' + page + '/';
        else u.pathname = u.pathname.replace(/\/$/, '') + '/';
        return u.toString();
    }

    // ✅ Берём текущую страницу из DOM (active), если нет — из data-current, если нет — 1
    function getCurrentFromDom() {
        const $active = $pagWrap.find('.article-cont-pag-row a.active').first();
        const n = parseInt($active.text().trim(), 10);
        if (Number.isFinite(n) && n > 0) return n;

        const dc = parseInt($root.attr('data-current'), 10);
        if (Number.isFinite(dc) && dc > 0) return dc;

        return 1;
    }

    // ✅ Берём max из DOM: последняя числовая ссылка в пагинации, иначе data-max, иначе 1
    function getMaxFromDom() {
        let max = 1;

        $pagWrap.find('.article-cont-pag-row a').each(function () {
            const t = $(this).text().trim();
            const n = parseInt(t, 10);
            if (Number.isFinite(n) && n > max) max = n;
        });

        if (max > 1) return max;

        const dm = parseInt($root.attr('data-max'), 10);
        if (Number.isFinite(dm) && dm > 0) return dm;

        return 1;
    }

    function setState(page, max) {
        $root.attr('data-current', page);
        $root.attr('data-max', max);

        const $more = $pagWrap.find('.main-services-more');
        if ($more.length) {
            if (page >= max) $more.hide();
            else $more.show();
        }
    }

    function loadPage(page, { append = false, pushUrl = true } = {}) {
        if (isLoading) return;
        isLoading = true;

        const ppp = parseInt($root.data('ppp'), 10) || 2;

        $.ajax({
            url: VET_NEW_AJAX.url,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'vet_new_load',
                nonce: VET_NEW_AJAX.nonce,
                paged: page,
                ppp: ppp
            }
        }).done(function (res) {
            if (!res || !res.success) return;

            if (append) $list.append(res.data.items_html);
            else $list.html(res.data.items_html);

            $pagWrap.html(res.data.pagination_html);

            const newCurrent = parseInt(res.data.paged, 10) || page;
            const newMax = parseInt(res.data.total_pages, 10) || getMaxFromDom();
            setState(newCurrent, newMax);

            if (pushUrl) {
                window.history.pushState({ paged: page }, '', buildUrlForPage(page));
            }
        }).always(function () {
            isLoading = false;
        });
    }

    // ===== Клик по цифрам/стрелкам =====
    $(document).on('click', '#vet-new-pagination a', function (e) {
        const $a = $(this);

        // не даём браузеру перейти по ссылке
        e.preventDefault();
        e.stopImmediatePropagation();

        if ($a.hasClass('disabled') || $a.hasClass('active') || $a.attr('aria-disabled') === 'true') return false;
        if ($a.text().trim() === '...') return false;

        const href = $a.attr('href') || '';
        const page = getPageFromHref(href);

        loadPage(page, { append: false, pushUrl: true });
        return false;
    });

    // ===== Показать ещё (append следующей страницы) =====
    $(document).on('click', '#vet-new-pagination .main-services-more', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        const current = getCurrentFromDom();
        const max = getMaxFromDom();
        const next = current + 1;

        if (next > max) {
            // на всякий случай спрячем
            $(this).hide();
            return false;
        }

        loadPage(next, { append: true, pushUrl: true });
        return false;
    });

    // Back/Forward
    window.addEventListener('popstate', function () {
        const page = getPageFromHref(window.location.href);
        loadPage(page, { append: false, pushUrl: false });
    });

    // init state
    setState(getCurrentFromDom(), getMaxFromDom());
});
