
const lightbox=GLightbox({
	selector:".glightbox",
	// touchNavigation:true,
});

document.addEventListener('DOMContentLoaded', () => {
    const headerDrops = document.querySelectorAll('.header-drop');

    const updateMenuSize = (dropMenu) => {
        const activeSubMenus = dropMenu.querySelectorAll('.header-drop-menu-drop.active');
        let maxDepth = 0;
        
        const checkDepth = (el, currentDepth) => {
            maxDepth = Math.max(maxDepth, currentDepth);
            const activeChild = el.querySelector(':scope > ul > .header-drop-menu-drop.active');
            if (activeChild) checkDepth(activeChild, currentDepth + 1);
        };

        const firstLevelActive = dropMenu.querySelector(':scope > ul > .header-drop-menu-drop.active');
        if (firstLevelActive) checkDepth(firstLevelActive, 1);

        const newWidth = 260 + (maxDepth * 244);
        dropMenu.style.width = `${newWidth}px`;

        const allVisibleUls = dropMenu.querySelectorAll('ul');
        let maxHeight = 0;

        allVisibleUls.forEach(ul => {
            if (ul.offsetWidth > 0 || ul.offsetHeight > 0) {
                const currentHeight = ul.scrollHeight + 60; 
                if (currentHeight > maxHeight) maxHeight = currentHeight;
            }
        });

        dropMenu.style.height = `${Math.max(maxHeight, 150)}px`;
    };

    headerDrops.forEach(drop => {
        const dropBtn = drop.querySelector('.header-drop-btn');
        const dropMenu = drop.querySelector('.header-drop-menu');

        if (!dropBtn || !dropMenu) return;

        dropBtn.addEventListener('click', (e) => {
            const isActive = drop.classList.contains('active');
            
            if (isActive) {
                // Если меню уже открыто, второе нажатие отправит по ссылке (если она есть)
                return; 
            }

            e.preventDefault();
            e.stopPropagation();
            
            headerDrops.forEach(d => {
                d.classList.remove('active');
                d.querySelectorAll('.header-drop-menu-drop.active').forEach(a => a.classList.remove('active'));
            });
            
            drop.classList.add('active');
            dropMenu.style.width = '260px';
            dropMenu.style.height = 'auto'; 
            setTimeout(() => updateMenuSize(dropMenu), 10);
        });

        dropMenu.addEventListener('click', (e) => {
            const btn = e.target.closest('.header-drop-menu-drop > button, .header-drop-menu-drop > a'); // Добавили поддержку ссылок
            if (!btn) return;

            const currentLi = btn.parentElement;
            const parentUl = currentLi.parentElement;
            const isAlreadyActive = currentLi.classList.contains('active');

            // ЕСЛИ ПУНКТ УЖЕ ОТКРЫТ — позволяем перейти по ссылке
            if (isAlreadyActive) {
                // Если это кнопка с атрибутом onclick или ссылка, она сработает штатно
                // Если внутри кнопки есть ссылка <a>, можно сделать переход программно:
                const link = currentLi.querySelector('a');
                if (link) {
                    window.location.href = link.href;
                }
                return; // Выходим из функции, не вызывая preventDefault
            }

            // ЕСЛИ ПУНКТ ЗАКРЫТ — открываем и блокируем переход
            e.preventDefault();
            e.stopPropagation();

            // Закрываем соседей и их вложенности
            parentUl.querySelectorAll(':scope > .active').forEach(sib => {
                if (sib !== currentLi) {
                    sib.classList.remove('active');
                    sib.querySelectorAll('.header-drop-menu-drop.active').forEach(a => a.classList.remove('active'));
                }
            });

            currentLi.classList.add('active');
            updateMenuSize(dropMenu);
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.header-drop')) {
            document.querySelectorAll('.header-drop, .header-drop-menu-drop').forEach(el => {
                el.classList.remove('active');
            });
            document.querySelectorAll('.header-drop-menu').forEach(m => {
                m.style.width = '260px';
                m.style.height = 'auto';
            });
        }
    });
});

const header_menu_btn = document.querySelector('.header-top-btn');
const header_menu_a = document.querySelector('.header-bot');

if (header_menu_btn && header_menu_a) {
    header_menu_btn.addEventListener('click', function() {
        header_menu_btn.classList.toggle('header-top-btn_close');
        header_menu_a.classList.toggle('header-bot_active');
        document.body.classList.toggle('body-lock');
    });
}


(function ($) {
	'use strict';

	$('.main-clinic-slider').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: true,
        dots: true,
    });

    $('.doctor-why-row').slick({
        slidesToShow:1,
        slidesToScroll:1,
        arrows:false,
        dots:false,
        responsive:[
            {
                breakpoint:99999,
                settings:"unslick"
            },
            {
                breakpoint: 1279,
                settings:{
                    slidesToShow:1,
                    slidesToScroll:1,
                    variableWidth: true,
                    centerMode: true,
                    // arrows:false,
                    dots:true,
                    // fade: true,          // важно
                }
            }
        ]
    });

    $('.doctor-slider-cont').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: true,
        dots: true,
        responsive: [
            {
                breakpoint: 1279,
                settings: {
                    arrows: false,
                }
            },
        ]
    });

    $('.doctor-sert-slider').slick({
        slidesToShow: 3,
        slidesToScroll: 1,
        arrows: true,
        dots: true,
        responsive: [
            {
                breakpoint: 1279,
                settings: {
                    slidesToShow: 2,
                    arrows: false,
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1,
                    arrows: false,
                }
            }
        ]
    });

    $('.main-action-slider').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        arrows: false,
        dots: true,
        // infinite: true,
        responsive: [
            {
                breakpoint: 1899,
                settings: {
                    slidesToShow: 3,
                    arrows: false,
                    // variableWidth: true
                }
            },
            {
                breakpoint: 1279,
                settings: {
                    slidesToShow: 1,
                    arrows: false,
                    centerMode: true,
                    variableWidth: true
                }
            }
        ]
    });

    $('.contact-how-slider').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        arrows: true,
        dots: true,
        responsive: [
            {
                breakpoint: 1279,
                settings: {
                    slidesToShow: 1,
                    arrows: false,
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1,
                    arrows: false,
                }
            }
        ]
    });

    $('.main-review-slider').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        arrows: true,
        dots: true,
        // infinite: true,
        responsive: [
            {
                breakpoint: 1899,
                settings: {
                    slidesToShow: 3,
                    // arrows: false,
                    // variableWidth: true
                }
            },
            {
                breakpoint: 1279,
                settings: {
                    slidesToShow: 2,
                    arrows: false,
                    variableWidth: false
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1,
                    arrows: false,
                    variableWidth: false
                }
            }
        ]
    });

    $('.main-doctor-slider').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        arrows: true,
        dots: true,
        // infinite: true,
        responsive: [
            {
                breakpoint: 1899,
                settings: {
                    slidesToShow: 3,
                    // arrows: false,
                    // variableWidth: true
                }
            },
            {
                breakpoint: 1279,
                settings: {
                    slidesToShow: 2,
                    arrows: false,
                    variableWidth: false
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 1,
                    arrows: false,
                    variableWidth: false
                }
            }
        ]
    });

    $('.clinic-princ-row').slick({
        slidesToShow:1,
        slidesToScroll:1,
        arrows:false,
        dots:false,
        infinite: false,
        responsive:[
            {
                breakpoint:99999,
                settings:"unslick"
            },
            {
                breakpoint: 1279,
                settings:{
                    slidesToShow:2.05,
                    slidesToScroll:1,
                    // variableWidth: true,
                    // centerMode: true,
                    // arrows:false,
                    dots:true
                }
            }
        ]
    });

})(jQuery);





const buttons = document.querySelectorAll(".service-our-top button[data-filter]");
const cards = document.querySelectorAll(".service-our-row .service-our-card[data-category]");

if (buttons.length !== 0 && cards.length !== 0) {

    function setActive(category) {
        for (let i = 0; i < buttons.length; i++) {
            if (buttons[i].dataset.filter === category) buttons[i].classList.add("active");
            else buttons[i].classList.remove("active");
        }

        for (let i = 0; i < cards.length; i++) {
            const cats = (cards[i].dataset.category || "").split(" ").filter(Boolean);
            if (cats.includes(category)) cards[i].style.display = "";
            else cards[i].style.display = "none";
        }
    }

    let initialBtn = document.querySelector(".service-our-top button.active[data-filter]");
    if (initialBtn) setActive(initialBtn.dataset.filter);
    else setActive(buttons[0].dataset.filter);

    for (let i = 0; i < buttons.length; i++) {
        buttons[i].addEventListener("click", function () {
            setActive(this.dataset.filter);
        });
    }
}


service_price=document.querySelectorAll('.service-price-item')
if (service_price.length != 0) {
    service_price.forEach(service_price_single=>{
        service_price_top=service_price_single.querySelector('.service-price-top')
        service_price_top.addEventListener('click',function(){
            if(service_price_single.classList.contains('active')){
                service_price_single.classList.remove('active')
            }else{
                service_price.forEach(element=>{
                    element.classList.remove('active')
                })
                service_price_single.classList.add('active')
            }
        })
    })
}

function setServiceTitleOffset() {
    const cont = document.querySelector(".service-cont");
    if (!cont) return;

    const h1 = cont.querySelector("h1");
    if (!h1) return;

    let totalHeight = h1.offsetHeight;

    if (cont.classList.contains("service-cont_promo")) {
        const sub = cont.querySelector(".service-cont-text");
        if (sub) {
            totalHeight += sub.offsetHeight;
        }
    }

    // сохраняем переменную если нужно
    cont.style.setProperty("--service-title-h", totalHeight + "px");

    // поднимаем блок вверх
    // cont.style.transform = `translateY(-${totalHeight}px)`;
}

setServiceTitleOffset();
window.addEventListener("resize",setServiceTitleOffset);


// $('.doctor-slider-cont').slick({
//     slidesToShow: 1,
//     slidesToScroll: 1,
//     arrows: true,
//     dots: true,
//     responsive: [
//         {
//             breakpoint: 1279,
//             settings: {
//                 arrows: false,
//             }
//         },
//     ]
// });

doctor_price=document.querySelectorAll('.doctor-exp-item')
if (doctor_price.length != 0) {
    doctor_price.forEach(doctor_price_single=>{
        doctor_price_top=doctor_price_single.querySelector('.doctor-exp-item-top')
        doctor_price_top.addEventListener('click',function(){
            if(doctor_price_single.classList.contains('active')){
                doctor_price_single.classList.remove('active')
            }else{
                doctor_price.forEach(element=>{
                    element.classList.remove('active')
                })
                doctor_price_single.classList.add('active')
            }
        })
    })
}







// const search_buttons = document.querySelectorAll('.search-res-nav button');
// const items = document.querySelectorAll('.search-res-item');

// search_buttons.forEach(button => {
//     button.addEventListener('click', function () {
//         const filter = this.dataset.filter;

//         // Активная кнопка
//         search_buttons.forEach(btn => btn.classList.remove('active'));
//         this.classList.add('active');

//         // Фильтрация элементов
//         items.forEach(item => {
//             if (filter === 'all' || item.dataset.category === filter) {
//                 item.style.display = '';
//             } else {
//                 item.style.display = 'none';
//             }
//         });
//     });
// });

document.querySelectorAll('.page_a a[href]').forEach(link => {
    const href = link.getAttribute('href');
    if (!href) return;

    // убираем GET-параметры и якоря
    const cleanHref = href.split('?')[0].split('#')[0];

    // проверяем расширение файла
    const match = cleanHref.match(/\.([a-z0-9]+)$/i);
    if (!match) return;

    const extension = match[1].toLowerCase();

    // список допустимых расширений
    const fileTypes = {
        pdf: 'file_pdf',
        doc: 'file_word',
        docx: 'file_word',
        xls: 'file_excel',
        xlsx: 'file_excel'
    };

    if (!fileTypes[extension]) return;

    // добавляем базовый класс
    link.classList.add('file');

    // добавляем модификатор
    link.classList.add(fileTypes[extension]);
});

(() => {
    const OPEN_CLASS = 'is-open';
    const BODY_LOCK_CLASS = 'body-lock';

    const getPopupByKey = (key) =>
        document.querySelector(`.pop[data-popup="${CSS.escape(key)}"]`);

    const closeAll = () => {
        document.querySelectorAll(`.pop.${OPEN_CLASS}`).forEach(popup => {
            popup.classList.remove(OPEN_CLASS);
            popup.setAttribute('aria-hidden', 'true');
        });
        document.body.classList.remove(BODY_LOCK_CLASS);
    };

    const openPopup = (key) => {
        const popup = getPopupByKey(key);
        if (!popup) return;

        closeAll(); // чтобы одновременно был открыт только один
        popup.classList.add(OPEN_CLASS);
        popup.setAttribute('aria-hidden', 'false');
        document.body.classList.add(BODY_LOCK_CLASS);
    };

    // Делегирование кликов
    document.addEventListener('click', (e) => {
        // Открытие
        const opener = e.target.closest('[data-popup-open]');
        if (opener) {
            e.preventDefault();
            openPopup(opener.getAttribute('data-popup-open'));
            return;
        }

        // Закрытие по кнопке
        const closer = e.target.closest('[data-popup-close]');
        if (closer) {
            e.preventDefault();
            closeAll();
            return;
        }

        // Закрытие по клику на фон (вне .pop-cont)
        const openedPopup = e.target.closest(`.pop.${OPEN_CLASS}`);
        if (openedPopup && !e.target.closest('.pop-cont')) {
            closeAll();
        }
    });

    // Закрытие по Esc
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAll();
    });

    // Если нужно закрывать при сабмите формы (опционально)
    document.addEventListener('submit', (e) => {
        const form = e.target.closest('.pop .pop-cont');
        if (!form) return;

        // Если у вас AJAX — можете закрывать после успешной отправки.
        // Здесь — пример: закрыть сразу
        // e.preventDefault();
        closeAll();
    });
})();

(() => {
    const SELECT_ROOT = '[data-select]';
    const OPEN_CLASS = 'is-open';
    const ACTIVE_CLASS = 'is-active';

    const closeAll = (except = null) => {
        document.querySelectorAll(`${SELECT_ROOT}.${OPEN_CLASS}`).forEach(sel => {
            if (sel === except) return;
            sel.classList.remove(OPEN_CLASS);
            const btn = sel.querySelector('[data-select-btn]');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        });
    };

    const openSelect = (sel) => {
        closeAll(sel);
        sel.classList.add(OPEN_CLASS);
        const btn = sel.querySelector('[data-select-btn]');
        const list = sel.querySelector('[data-select-list]');
        if (btn) btn.setAttribute('aria-expanded', 'true');
        if (list) list.focus();
    };

    const closeSelect = (sel) => {
        sel.classList.remove(OPEN_CLASS);
        const btn = sel.querySelector('[data-select-btn]');
        if (btn) btn.setAttribute('aria-expanded', 'false');
    };

    const setValue = (sel, optionEl) => {
        const hidden = sel.querySelector('input[type="hidden"]');
        const valueEl = sel.querySelector('[data-select-value]');
        const options = sel.querySelectorAll('[data-select-option]');

        options.forEach(o => o.classList.remove(ACTIVE_CLASS));
        optionEl.classList.add(ACTIVE_CLASS);

        const value = optionEl.getAttribute('data-value') ?? optionEl.textContent.trim();
        const label = optionEl.textContent.trim();

        if (hidden) hidden.value = value;
        if (valueEl) valueEl.textContent = label;

        closeSelect(sel);
        const btn = sel.querySelector('[data-select-btn]');
        if (btn) btn.focus();
    };

    const getOptions = (sel) => Array.from(sel.querySelectorAll('[data-select-option]'));

    const moveActive = (sel, dir) => {
        const options = getOptions(sel);
        if (!options.length) return;

        let idx = options.findIndex(o => o.classList.contains(ACTIVE_CLASS));
        if (idx === -1) idx = 0;

        idx = (idx + dir + options.length) % options.length;

        options.forEach(o => o.classList.remove(ACTIVE_CLASS));
        options[idx].classList.add(ACTIVE_CLASS);
        options[idx].scrollIntoView({ block: 'nearest' });
    };

    // Клики (делегирование)
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-select-btn]');
        if (btn) {
            const sel = btn.closest(SELECT_ROOT);
            if (!sel) return;

            e.preventDefault();
            e.stopPropagation();

            if (sel.classList.contains(OPEN_CLASS)) closeSelect(sel);
            else openSelect(sel);

            return;
        }

        const opt = e.target.closest('[data-select-option]');
        if (opt) {
            const sel = opt.closest(SELECT_ROOT);
            if (!sel) return;

            e.preventDefault();
            setValue(sel, opt);
            return;
        }

        // Клик вне — закрыть всё
        if (!e.target.closest(SELECT_ROOT)) closeAll();
    });

    // Клавиатура
    document.addEventListener('keydown', (e) => {
        const sel = e.target.closest(SELECT_ROOT) || document.querySelector(`${SELECT_ROOT}.${OPEN_CLASS}`);
        if (!sel) return;

        const isOpen = sel.classList.contains(OPEN_CLASS);

        if (e.key === 'Escape') {
            if (isOpen) {
                e.preventDefault();
                closeSelect(sel);
            }
            return;
        }

        // Открыть с кнопки Enter/Space/ArrowDown
        if (!isOpen) {
            const btn = sel.querySelector('[data-select-btn]');
            if (document.activeElement === btn && (e.key === 'Enter' || e.key === ' ' || e.key === 'ArrowDown')) {
                e.preventDefault();
                openSelect(sel);
            }
            return;
        }

        // Когда открыт
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            moveActive(sel, +1);
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            moveActive(sel, -1);
        } else if (e.key === 'Enter') {
            e.preventDefault();
            const active = sel.querySelector(`[data-select-option].${ACTIVE_CLASS}`) || getOptions(sel)[0];
            if (active) setValue(sel, active);
        }
    });
})();

const zxc = document.querySelectorAll(".service-prep-item");

zxc.forEach((item, index) => {
const span = document.createElement("span");
span.classList.add("service-prep-num");
span.textContent = index + 1;

item.prepend(span);
});

const items = document.querySelectorAll(".service-prep-item");

const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (!entry.isIntersecting) return;

        const currentIndex = [...items].indexOf(entry.target);

        // Показываем все элементы до текущего
        for (let i = 0; i <= currentIndex; i++) {
            items[i].classList.add("is-visible");
        }

        io.unobserve(entry.target);
    });
}, {
    root: null,
    threshold: 0,
    rootMargin: "-50% 0px -50% 0px" // центр экрана
});

items.forEach((item) => io.observe(item));


document.querySelectorAll('.page_a table').forEach(function (table) {
    if (!table.querySelector('thead')) {
        const firstRow = table.querySelector('tr');
        if (!firstRow) return;

        const thead = document.createElement('thead');
        const headRow = document.createElement('tr');

        firstRow.querySelectorAll('td, th').forEach(function (cell) {
            const th = document.createElement('th');
            th.innerHTML = cell.innerHTML;
            headRow.appendChild(th);
        });

        thead.appendChild(headRow);
        table.insertBefore(thead, table.firstChild);

        firstRow.remove();
    }

    /* 2. Считаем колонки */
    const colCount = table.querySelectorAll('thead th').length;
    table.classList.add('table-wrap');
    table.classList.remove('table-wrap_two', 'table-wrap_three');

    if (colCount === 2) table.classList.add('table-wrap_two');
    if (colCount === 3) table.classList.add('table-wrap_three');

});


document.addEventListener('DOMContentLoaded', function () {
    const nav = document.querySelector('.search-res-nav');
    const items = document.querySelectorAll('.search-res-item');
    if (!nav || !items.length) return;

    nav.addEventListener('click', function (e) {
        const btn = e.target.closest('button[data-filter]');
        if (!btn) return;

        nav.querySelectorAll('button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filter = btn.dataset.filter;

        items.forEach(item => {
            const cat = item.dataset.category;
            item.style.display = (filter === 'all' || cat === filter) ? '' : 'none';
        });
    });
});

if (document.querySelectorAll('.doctor-exp-item').length != 0) {
    const ITEM_SEL   = '.doctor-exp-item';
    const HEAD_SEL   = '.doctor-exp-item-top';
    const ACTIVE_CLS = 'active';

    // если padding у item фиксированный: 20px сверху + 20px снизу
    const EXTRA_PX = 40;

    function setCollapsedMaxHeights() {
    document.querySelectorAll(ITEM_SEL).forEach(item => {
        const head = item.querySelector(HEAD_SEL);
        if (!head) return;

        if (item.classList.contains(ACTIVE_CLS)) {
        item.style.maxHeight = '';      // или 'none'
        return;
        }

        // ВАЖНО: меряем заголовок, а не весь item
        // scrollHeight чуть надёжнее для многострочного текста
        const headH = head.scrollHeight;

        item.style.maxHeight = (headH + EXTRA_PX) + 'px';
    });
    }

    // стартовые пересчёты
    setCollapsedMaxHeights();
    window.addEventListener('load', setCollapsedMaxHeights);

    // debounce на resize
    let t;
    window.addEventListener('resize', () => {
    clearTimeout(t);
    t = setTimeout(setCollapsedMaxHeights, 150);
    });

    // после клика пересчитать (когда active уже переключился)
    document.addEventListener('click', (e) => {
    if (!e.target.closest(HEAD_SEL)) return;
    requestAnimationFrame(setCollapsedMaxHeights);
    });
}

document.addEventListener("DOMContentLoaded", function() {
    const banner = document.getElementById('cookie-banner');
    const acceptBtn = document.getElementById('cookie-accept');

    // Проверяем, существуют ли оба элемента на странице
    if (!banner || !acceptBtn) {
        return; // Если элементов нет, просто выходим из функции
    }

    // Проверяем localStorage
    if (!localStorage.getItem('cookie-accepted')) {
        banner.classList.add('cookie--visible');
    }

    // Обработчик клика
    acceptBtn.addEventListener('click', function() {
        localStorage.setItem('cookie-accepted', 'true');
        banner.classList.remove('cookie--visible');
    });
});


function makeTablesMobileCards(selector = ".table-wrap") {
    document.querySelectorAll(selector).forEach(table => {
        const headers = Array.from(table.querySelectorAll("thead th"))
            .map(th => th.textContent.trim());

        if (!headers.length) return;

        table.querySelectorAll("tbody tr").forEach(tr => {
            Array.from(tr.children).forEach((cell, i) => {
                if (cell.tagName !== "TD") return;
                cell.dataset.label = headers[i] || "";
            });
        });
    });
}

window.addEventListener("load", () => makeTablesMobileCards(".table-wrap"));