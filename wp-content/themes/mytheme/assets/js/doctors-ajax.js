document.addEventListener('click', async (e) => {
    const pageBtn = e.target.closest('.js-doctor-page');
    const loadMoreBtn = e.target.closest('#doctor-load-more');

    if (!pageBtn && !loadMoreBtn) return;

    e.preventDefault();

    const list = document.querySelector('#doctor-list');
    const pagWrap = document.querySelector('#doctor-pagination');

    if (!list || !pagWrap || !window.DoctorAjax) return;

    const ppp = parseInt(list.dataset.ppp || '6', 10);
    const current = parseInt(pagWrap.dataset.current || '1', 10);
    const max = parseInt(pagWrap.dataset.max || '1', 10);

    const isLoadMore = Boolean(loadMoreBtn);
    const targetPage = isLoadMore
        ? Math.min(max, current + 1)
        : parseInt(pageBtn.dataset.page || '1', 10);

    if (!targetPage || targetPage < 1 || targetPage > max) return;

    const form = new FormData();
    form.append('action', 'load_doctors');
    form.append('nonce', DoctorAjax.nonce);
    form.append('page', String(targetPage));
    form.append('ppp', String(ppp));
    form.append('mode', isLoadMore ? 'append' : 'replace');

    // optional: можно добавить спиннер/класс loading
    list.classList.add('is-loading');

    try {
        const res = await fetch(DoctorAjax.ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: form
        });

        const data = await res.json();
        if (!data || !data.success) return;

        if (isLoadMore) {
            list.insertAdjacentHTML('beforeend', data.data.items_html);
        } else {
            list.innerHTML = data.data.items_html;
            window.scrollTo({ top: list.getBoundingClientRect().top + window.scrollY - 120, behavior: 'smooth' });
        }

        pagWrap.outerHTML = data.data.pagination_html;

        const newPagWrap = document.querySelector('#doctor-pagination');
        const newCurrent = parseInt(newPagWrap?.dataset.current || String(targetPage), 10);

        // обновляем URL (чтобы при перезагрузке осталась страница)
        const url = new URL(window.location.href);
        if (newCurrent > 1) url.searchParams.set('paged', String(newCurrent));
        else url.searchParams.delete('paged');
        window.history.pushState({}, '', url.toString());

    } finally {
        list.classList.remove('is-loading');
    }
});
