(function initPhoneMask() {
    const MASK_PREFIX = '+7';

    const getDigits = (value) => (value || '').replace(/\D/g, '');

    // Форматирует введённые цифры под +7 (999) 999-99-99
    const formatRuPhone = (rawDigits) => {
        if (!rawDigits) return '';

        // Разрешаем ввод начиная с 7/8/9 — всё приводим к 7XXXXXXXXXX
        let d = rawDigits;

        // если начинается с 8 -> заменить на 7
        if (d[0] === '8') d = '7' + d.slice(1);

        // если начинается с 9 -> считаем, что это мобильный без кода страны
        if (d[0] === '9') d = '7' + d;

        // если не начинается с 7, всё равно принудительно ставим 7
        if (d[0] !== '7') d = '7' + d;

        // максимум 11 цифр: 7 + 10
        d = d.slice(0, 11);

        // d: 7XXXXXXXXXX
        const p1 = d.slice(1, 4);  // XXX
        const p2 = d.slice(4, 7);  // XXX
        const p3 = d.slice(7, 9);  // XX
        const p4 = d.slice(9, 11); // XX

        let out = '+7';

        if (p1) out += ` (${p1}`;
        if (p1.length === 3) out += ')';
        if (p2) out += ` ${p2}`;
        if (p3) out += `-${p3}`;
        if (p4) out += `-${p4}`;

        return out;
    };

    const setCaretToEnd = (input) => {
        const len = input.value.length;
        try {
            input.setSelectionRange(len, len);
        } catch (_) {}
    };

    const applyMask = (input) => {
        const digits = getDigits(input.value);
        input.value = formatRuPhone(digits);
        setCaretToEnd(input);
    };

    const bind = (input) => {
        if (!input || input.dataset.maskBound === '1') return;
        input.dataset.maskBound = '1';

        input.addEventListener('input', () => applyMask(input));

        input.addEventListener('focus', () => {
            // если пусто — подставим +7
            if (!input.value) {
                input.value = MASK_PREFIX;
                setCaretToEnd(input);
            } else {
                applyMask(input);
            }
        });

        input.addEventListener('blur', () => {
            // если оставили только "+7" или "+7 (" и т.п. — чистим
            const digits = getDigits(input.value);
            if (!digits || digits === '7') input.value = '';
        });

        input.addEventListener('keydown', (e) => {
            // Блокируем удаление префикса +7
            if (e.key === 'Backspace') {
                const digits = getDigits(input.value);
                if (digits === '7') {
                    e.preventDefault();
                    input.value = '';
                }
            }
        });
    };

    // Вешаем маску на уже существующие поля
    const attachToAll = () => {
        document.querySelectorAll('input[name="phone"]').forEach(bind);
    };

    attachToAll();

    // И на те, что появятся динамически
    const mo = new MutationObserver(() => attachToAll());
    mo.observe(document.documentElement, { childList: true, subtree: true });
})();

document.addEventListener('submit', async (e) => {
    const form = e.target;
    if (!form.classList.contains('js-pop-form')) return;

    e.preventDefault();

    const url = form.getAttribute('action') || window.location.href;

    const status = document.getElementById('global-form-status');
    const statusInner = status ? status.querySelector('span') : null;

    const pop = form.closest('.pop');              // .pop[data-popup="..."]
    const popCont = form.closest('.pop-cont');     // контейнер формы (скрываем при успехе)

    const setStatusText = (text) => {
        if (!status) return;
        if (statusInner) statusInner.textContent = text;
        else status.textContent = text;
    };

    const openStatus = (text, mode = 'info') => {
        if (!status) return;

        setStatusText(text);

        // Сброс состояний
        status.classList.remove('is-info', 'is-success', 'is-error');
        status.classList.add('form-status_show');

        // Состояние
        if (mode === 'success') status.classList.add('is-success');
        else if (mode === 'error') status.classList.add('is-error');
        else status.classList.add('is-info');

        // Флаг "открыто" (для обработчика кликов)
        status.dataset.open = '1';
    };

    const closeStatus = () => {
        if (!status) return;

        status.classList.remove('form-status_show', 'is-info', 'is-success', 'is-error');
        setStatusText('');
        delete status.dataset.open;

        // Если попап ещё открыт — возвращаем форму
        if (popCont && pop && pop.getAttribute('aria-hidden') !== 'true') {
            popCont.style.display = '';
        }
    };

    // Навешиваем глобальные обработчики закрытия один раз
    if (!window.__globalFormStatusHandlersAdded) {
        window.__globalFormStatusHandlersAdded = true;

        // Закрытие по клику ВНЕ span (т.е. по оверлею/фону)
        document.addEventListener('pointerdown', (ev) => {
            const st = document.getElementById('global-form-status');
            if (!st || !st.dataset.open) return;

            const inner = st.querySelector('span');
            const clickedInsideInner = inner ? inner.contains(ev.target) : st.contains(ev.target);

            // Если клик НЕ внутри span — закрываем
            if (!clickedInsideInner) {
                st.classList.remove('form-status_show', 'is-info', 'is-success', 'is-error');
                const inr = st.querySelector('span');
                if (inr) inr.textContent = '';
                else st.textContent = '';
                delete st.dataset.open;

                // Вернуть форму (если попап открыт и форма скрыта)
                const openedPop = document.querySelector('.pop[aria-hidden="false"]');
                if (openedPop) {
                    const openedPopCont = openedPop.querySelector('.pop-cont');
                    if (openedPopCont) openedPopCont.style.display = '';
                }
            }
        });

        // Закрытие по Escape
        document.addEventListener('keydown', (ev) => {
            if (ev.key !== 'Escape') return;

            const st = document.getElementById('global-form-status');
            if (!st || !st.dataset.open) return;

            st.classList.remove('form-status_show', 'is-info', 'is-success', 'is-error');
            const inr = st.querySelector('span');
            if (inr) inr.textContent = '';
            else st.textContent = '';
            delete st.dataset.open;

            const openedPop = document.querySelector('.pop[aria-hidden="false"]');
            if (openedPop) {
                const openedPopCont = openedPop.querySelector('.pop-cont');
                if (openedPopCont) openedPopCont.style.display = '';
            }
        });
    }

    // Если у попапа есть [data-popup-close], то при закрытии попапа — закрываем и статус
    if (pop && !pop.dataset.statusCloseBound) {
        pop.dataset.statusCloseBound = '1';
        pop.addEventListener('click', (ev) => {
            const closeBtn = ev.target.closest('[data-popup-close]');
            if (!closeBtn) return;

            // закрыли попап — закрыли и статус, и вернули форму
            closeStatus();
        });
    }

    const btn = form.querySelector('[type="submit"]');
    if (btn) btn.disabled = true;

    // Проверка согласия
    const agree = form.querySelector('input[name="agree"]');
    if (agree && !agree.checked) {
        openStatus('Нужно согласие на обработку данных', 'error');
        if (btn) btn.disabled = false;
        return;
    }

    openStatus('Отправка...', 'info');

    try {
        const res = await fetch(url, {
            method: 'POST',
            body: new FormData(form),
            credentials: 'same-origin',
        });

        const data = await res.json();

        if (!data || !data.success) {
            const msg = (data && data.data && data.data.message) ? data.data.message : 'Ошибка отправки';
            openStatus(msg, 'error');
            if (btn) btn.disabled = false;
            return;
        }

        // Успех: скрываем форму попапа и показываем плашку
        // if (popCont) popCont.style.display = 'none';
        openStatus('Готово! Мы скоро свяжемся.', 'success');

        form.reset();
        if (btn) btn.disabled = false;

    } catch (err) {
        openStatus('Сеть/сервер недоступен', 'error');
        if (btn) btn.disabled = false;
    }
});


(function () {
    // Сохраняем дефолтные опции (все услуги) один раз
    function ensureDefaultVisitOptionsSaved() {
        const popup = document.querySelector('.pop[data-popup="visit"]');
        if (!popup) return;

        const listEl = popup.querySelector('[data-select-list]');
        if (!listEl) return;

        // сохраняем только один раз
        if (!listEl.dataset.defaultHtml) {
            listEl.dataset.defaultHtml = listEl.innerHTML;
        }
    }

    // Восстановить дефолтный список
    function restoreDefaultVisitOptions(popup) {
        const listEl = popup.querySelector('[data-select-list]');
        if (!listEl) return;

        const def = listEl.dataset.defaultHtml ?? '';
        listEl.innerHTML = def;
    }

    // Сбросить выбранное значение в селекте
    function resetCselect(popup) {
        const hiddenInput = popup.querySelector('.cselect input[name="service"]');
        const valueEl = popup.querySelector('.cselect [data-select-value]');

        if (hiddenInput) hiddenInput.value = '';
        if (valueEl) valueEl.textContent = 'Выберите услугу';
    }

    document.addEventListener('DOMContentLoaded', ensureDefaultVisitOptionsSaved);

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.js-visit-open');
        if (!btn) return;

        e.preventDefault();

        const popup = document.querySelector('.pop[data-popup="visit"]');
        if (!popup) return;

        ensureDefaultVisitOptionsSaved();

        // 1) Всегда проставляем врача в hidden поля
        const doctorId = btn.dataset.doctorId || '';
        const doctorName = btn.dataset.doctorName || '';

        const idInput = popup.querySelector('input[name="doctor_id"]');
        const nameInput = popup.querySelector('input[name="doctor_name"]');

        if (idInput) idInput.value = doctorId;
        if (nameInput) nameInput.value = doctorName;

        // 2) Разбираем услуги врача
        let services = [];
        try {
            services = JSON.parse(btn.dataset.services || '[]');
            if (!Array.isArray(services)) services = [];
        } catch (err) {
            services = [];
        }

        // 3) Если у врача НЕТ услуг — показываем дефолтные (как у всех)
        if (!services.length) {
            restoreDefaultVisitOptions(popup);
            resetCselect(popup);
            return;
        }

        // 4) Иначе подменяем список на услуги этого врача
        const listEl = popup.querySelector('[data-select-list]');
        if (!listEl) return;

        listEl.innerHTML = '';
        services.forEach(function (title) {
            const t = (title || '').toString().trim();
            if (!t) return;

            const li = document.createElement('li');
            li.className = 'cselect__option';
            li.setAttribute('data-select-option', '');
            li.setAttribute('data-value', t); // отправим текст услуги врача
            li.textContent = t;
            listEl.appendChild(li);
        });

        resetCselect(popup);
    });

    // Выбор опции (делегирование, работает и для дефолтных, и для динамических li)
    document.addEventListener('click', function (e) {
        const opt = e.target.closest('.cselect__option[data-select-option]');
        if (!opt) return;

        const selectWrap = opt.closest('.cselect[data-select]');
        if (!selectWrap) return;

        const hiddenInput = selectWrap.querySelector('input[name="service"]');
        const valueEl = selectWrap.querySelector('[data-select-value]');

        const val = opt.getAttribute('data-value') || '';
        if (!val) return;

        if (hiddenInput) hiddenInput.value = val;
        if (valueEl) valueEl.textContent = opt.textContent.trim();
    });
})();

document.addEventListener('click', function (e) {
    const btn = e.target.closest('.js-visit-open-service');
    if (!btn) return;

    e.preventDefault();

    const popup = document.querySelector('.pop[data-popup="visit"]');
    if (!popup) return;

    // (если у тебя попапы открываются отдельным скриптом по data-popup-open — можно не трогать)
    popup.classList.add('active');
    popup.setAttribute('aria-hidden', 'false');

    const serviceId = btn.dataset.serviceId || '';
    const serviceTitle = btn.dataset.serviceTitle || '';

    const selectWrap = popup.querySelector('.cselect[data-select]');
    if (!selectWrap) return;

    const hiddenInput = selectWrap.querySelector('input[name="service"]');
    const valueEl = selectWrap.querySelector('[data-select-value]');
    if (!hiddenInput || !valueEl) return;

    // ставим выбранную услугу (ID)
    hiddenInput.value = serviceId;
    valueEl.textContent = serviceTitle || 'Выберите услугу';

    // если у тебя есть "открытое состояние" списка — на всякий случай закрываем
    const listEl = selectWrap.querySelector('[data-select-list]');
    if (listEl) {
        listEl.style.display = ''; // если у тебя управление стилями через классы — можно убрать строку
    }
});

document.addEventListener('click', function (e) {
    const btn = e.target.closest('.js-visit-open-subservice');
    if (!btn) return;

    e.preventDefault();

    const popup = document.querySelector('.pop[data-popup="visit"]');
    if (!popup) return;

    // если у тебя попап открывается другим скриптом по data-popup-open — можно это удалить
    popup.classList.add('active');
    popup.setAttribute('aria-hidden', 'false');

    const subservice = (btn.dataset.subservice || '').toString().trim();
    if (!subservice) return;

    const selectWrap = popup.querySelector('.cselect[data-select]');
    if (!selectWrap) return;

    const hiddenInput = selectWrap.querySelector('input[name="service"]');
    const valueEl = selectWrap.querySelector('[data-select-value]');
    if (!hiddenInput || !valueEl) return;

    // ставим выбранное значение (текст)
    hiddenInput.value = subservice;
    valueEl.textContent = subservice;
});

document.addEventListener('click', function (e) {
    const btn = e.target.closest('.js-visit-open-price');
    if (!btn) return;

    e.preventDefault();

    const popup = document.querySelector('.pop[data-popup="visit"]');
    if (!popup) return;

    const label = (btn.dataset.serviceLabel || '').toString().trim();
    if (!label) return;

    const selectWrap = popup.querySelector('.cselect[data-select]');
    if (!selectWrap) return;

    const hiddenInput = selectWrap.querySelector('input[name="service"]');
    const valueEl = selectWrap.querySelector('[data-select-value]');
    if (!hiddenInput || !valueEl) return;

    hiddenInput.value = label;
    valueEl.textContent = label;
});

document.addEventListener('click', function (e) {
    const btn = e.target.closest('.js-vac-open');
    if (!btn) return;

    e.preventDefault();

    const popup = document.querySelector('.pop[data-popup="vac"]');
    if (!popup) return;

    const vacancy = (btn.dataset.vacancy || '').toString().trim();
    if (!vacancy) return;

    // если у тебя есть общий механизм открытия по data-popup-open — можно убрать ручное открытие
    popup.classList.add('active');
    popup.setAttribute('aria-hidden', 'false');

    // подставляем вакансию в поле формы
    const form = popup.querySelector('form');
    if (!form) return;

    const input = form.querySelector('input[name="vacancy"]');
    if (input) input.value = vacancy;

    // на всякий случай вернуть форму, если она была скрыта после успеха
    const cont = popup.querySelector('.pop-cont');
    if (cont) cont.style.display = '';
});
