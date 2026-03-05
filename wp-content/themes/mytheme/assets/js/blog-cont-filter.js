document.addEventListener("DOMContentLoaded", () => {
    const root = document.querySelector(".article-cont");
    if (!root) return;

    const nav = root.querySelector(".article-cont-nav");
    const grid = root.querySelector("#articles-grid");
    const perPage = root.getAttribute("data-per-page") || 6;

    function setState(cat, page) {
        root.setAttribute("data-current-cat", cat);
        root.setAttribute("data-current-page", String(page));
    }

    function getState() {
        return {
            cat: root.getAttribute("data-current-cat") || "all",
            page: parseInt(root.getAttribute("data-current-page") || "1", 10),
        };
    }

    function updateUrl(cat, page) {
        const url = new URL(window.location.href);
        url.searchParams.set("bc_cat", cat);
        url.searchParams.set("bc_page", String(page));
        window.history.pushState({ bc_cat: cat, bc_page: page }, "", url);
    }

    function readUrlState() {
        const url = new URL(window.location.href);
        const cat = url.searchParams.get("bc_cat") || "all";
        const page = parseInt(url.searchParams.get("bc_page") || "1", 10) || 1;

        return {
            cat: cat === "all" ? "all" : String(parseInt(cat, 10) || "all"),
            page: Math.max(1, page),
        };
    }

    function setActiveCategoryButton(cat) {
        nav.querySelectorAll("button").forEach((b) => b.classList.remove("active"));
        const btn = nav.querySelector(`button[data-cat="${cat}"]`);
        if (btn) btn.classList.add("active");
    }

    function replaceOrInsertBottom(bottomHtml) {
        const existing = root.querySelector(".article-cont-bot");
        if (!bottomHtml) {
            if (existing) existing.remove();
            return;
        }

        if (existing) {
            existing.outerHTML = bottomHtml;
        } else {
            grid.insertAdjacentHTML("afterend", bottomHtml);
        }
    }

    async function load({ cat, page, append = false, syncUrl = true }) {
        const form = new FormData();
        form.append("action", "blog_cont_filter");
        form.append("cat", cat);
        form.append("page", String(page));
        form.append("per_page", String(perPage));

        const res = await fetch(BlogCont.ajaxUrl, {
            method: "POST",
            body: form,
            credentials: "same-origin",
        });

        const data = await res.json();
        if (!data || !data.success) return;

        const html = data.data.html || "";
        const bottomHtml = data.data.bottom_html || "";

        if (append) {
            grid.insertAdjacentHTML("beforeend", html);
        } else {
            grid.innerHTML = html;
        }

        replaceOrInsertBottom(bottomHtml);

        setState(cat, page);
        setActiveCategoryButton(cat);

        if (syncUrl) updateUrl(cat, page);
    }

    // --- Клик по рубрикам сверху ---
    nav.addEventListener("click", (e) => {
        const btn = e.target.closest("button[data-cat]");
        if (!btn) return;

        const cat = btn.getAttribute("data-cat");
        load({ cat, page: 1, append: false, syncUrl: true });
    });

    // --- Делегирование кликов: пагинация, больше, и таксономии в карточке ---
    root.addEventListener("click", (e) => {
        const ellipsis = e.target.closest("a[data-ellipsis]");
        if (ellipsis) {
            e.preventDefault();
            return;
        }

        // клики по таксономиям в карточке
        const taxLink = e.target.closest(".article-cont-item-add a[data-cat]");
        if (taxLink) {
            e.preventDefault();
            const cat = taxLink.getAttribute("data-cat");
            load({ cat, page: 1, append: false, syncUrl: true });
            return;
        }

        const pageLink = e.target.closest(".article-cont-pag a[data-page]");
        if (pageLink) {
            e.preventDefault();

            const ariaDisabled = pageLink.getAttribute("aria-disabled");
            if (ariaDisabled === "true") return;

            const { cat } = getState();
            const page = parseInt(pageLink.getAttribute("data-page"), 10);
            if (!page || page < 1) return;

            load({ cat, page, append: false, syncUrl: true });
            return;
        }

        const moreBtn = e.target.closest("a.main-services-more[data-more]");
        if (moreBtn) {
            e.preventDefault();

            const { cat, page } = getState();
            const bottom = root.querySelector(".article-cont-bot");
            const maxPages = bottom ? parseInt(bottom.getAttribute("data-max-pages") || "1", 10) : 1;

            const nextPage = page + 1;
            if (nextPage > maxPages) return;

            load({ cat, page: nextPage, append: true, syncUrl: true });
        }
    });

    // --- Back/Forward браузера ---
    window.addEventListener("popstate", () => {
        const state = readUrlState();
        load({ cat: state.cat, page: state.page, append: false, syncUrl: false });
    });

    // --- Init из URL ---
    (function initFromUrl() {
        const state = readUrlState();

        // если URL уже содержит состояние — подгружаем им
        if (state.cat !== "all" || state.page !== 1) {
            load({ cat: state.cat, page: state.page, append: false, syncUrl: false });
            setActiveCategoryButton(state.cat);
            setState(state.cat, state.page);
        }
    })();
});
