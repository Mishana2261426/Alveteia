document.addEventListener('DOMContentLoaded', function () {

    const tabsContainer = document.querySelector('.service-our-top');
    const cardsContainer = document.querySelector('.service-our-row');

    const tabs = Array.from(document.querySelectorAll('.service-our-top button'));
    const cards = Array.from(document.querySelectorAll('.service-our-card'));

    if (!tabs.length || !cardsContainer) return;

    let activeIndex = tabs.findIndex(btn => btn.classList.contains('active'));
    if (activeIndex === -1) activeIndex = 0;

    function activateTab(index) {
        if (index < 0 || index >= tabs.length) return;

        tabs.forEach(btn => btn.classList.remove('active'));
        tabs[index].classList.add('active');

        const filter = tabs[index].dataset.filter;

        cards.forEach(card => {
            const categories = (card.dataset.category || '').split(/\s+/).filter(Boolean);
            card.style.display = categories.includes(filter) ? '' : 'none';
        });

        updateCardStyles();

        activeIndex = index;

        // чтобы активная кнопка была видна (если табы горизонтально скроллятся)
        // if (tabsContainer) {
        //     tabs[index].scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        // }

    }

    // Инициализация фильтра по стартовому active
    activateTab(activeIndex);

    // Клик по кнопкам
    tabs.forEach((btn, index) => {
        btn.addEventListener('click', () => activateTab(index));
    });

    // ===== SWIPE (универсальная функция) =====
    function attachSwipe(el) {
        if (!el) return;

        let startX = 0;
        let startY = 0;
        let endX = 0;
        let endY = 0;

        const thresholdX = 60;  // сколько px нужно по X для свайпа
        const thresholdY = 60;  // если по Y больше — считаем вертикальным скроллом

        el.addEventListener('touchstart', (e) => {
            const t = e.changedTouches[0];
            startX = t.clientX;
            startY = t.clientY;
            endX = startX;
            endY = startY;
        }, { passive: true });

        el.addEventListener('touchmove', (e) => {
            const t = e.changedTouches[0];
            endX = t.clientX;
            endY = t.clientY;
        }, { passive: true });

        el.addEventListener('touchend', () => {
            const dx = endX - startX;
            const dy = endY - startY;

            // если жест больше вертикальный — не трогаем (пусть скроллит страницу)
            if (Math.abs(dy) > Math.abs(dx) && Math.abs(dy) > thresholdY) return;

            // если по X мало — это не свайп
            if (Math.abs(dx) < thresholdX) return;

            if (dx < 0) {
                // влево → следующий таб
                activateTab(activeIndex + 1);
            } else {
                // вправо → предыдущий таб
                activateTab(activeIndex - 1);
            }
        }, { passive: true });
    }

    // Свайп по карточкам (то, что тебе нужно)
    attachSwipe(cardsContainer);

    // (опционально) свайп по табам тоже
    attachSwipe(tabsContainer);

    function updateCardStyles() {

        const isTablet = window.matchMedia('(max-width: 1279px)').matches;

        let visibleIndex = 0;

        cards.forEach(card => {

            // всегда сначала чистим
            card.classList.remove('alt-style');

            // скрытые не участвуют
            if (card.style.display === 'none') return;

            visibleIndex++;

            if (isTablet) {
                // <=1279: 1-1 (синий на 2,4,6...)
                if (visibleIndex % 2 === 1) {
                    card.classList.add('alt-style');
                }
            } else {
                // >1279: ваша логика 4n+1 и 4n+4
                if (visibleIndex % 4 === 1 || visibleIndex % 4 === 0) {
                    card.classList.add('alt-style');
                }
            }
        });
    }

});
