<?php

class Header_Nav_Walker extends Walker_Nav_Menu {

    public function start_lvl( &$output, $depth = 0, $args = null ) {
        // $depth в start_lvl: 0 - это подменю 1-го уровня, 1 - это подменю 2-го уровня и т.д.
        $level = $depth + 1; // Сдвигаем на +2, чтобы первый вложенный список был .sub-menu-level-2
        
        if ($depth === 0) {
            // Самая первая обертка (синяя плашка)
            $output .= '<div class="header-drop-menu header-drop-menu_full"><ul class="sub-menu-level-1">';
        } else {
            // Все последующие уровни: 2, 3, 4...
            $output .= '<ul class="sub-menu-level-' . $level . '">';
        }
    }

    public function end_lvl( &$output, $depth = 0, $args = null ) {
        if ($depth === 0) {
            $output .= '</ul></div>';
        } else {
            $output .= '</ul>';
        }
    }

    public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $has_children = in_array('menu-item-has-children', $item->classes, true);
        $url = !empty($item->url) ? $item->url : '#';

        // КОРНЕВОЙ УРОВЕНЬ (Например: Врачи)
        if ($depth === 0) {
            if ($has_children) {
                $output .= '<div class="header-drop">';
                // Меняем button на ссылку, чтобы по второму клику был переход
                $output .= '<a href="' . esc_url($url) . '" class="header-drop-btn" role="button">' . esc_html($item->title) . '</a>';
            } else {
                $output .= '<a href="' . esc_url($url) . '" class="header-link">' . esc_html($item->title) . '</a>';
            }
            return;
        }

        // ВСЕ ВЛОЖЕННЫЕ УРОВНИ (Цены, Блог и т.д.)
        if ($has_children) {
            // Добавляем класс header-drop-menu-drop, чтобы JS цеплялся
            $output .= '<li class="header-drop-menu-drop depth-' . $depth . '">';
            // Здесь ТОЖЕ делаем ссылку вместо button
            $output .= '<a href="' . esc_url($url) . '" class="drop-trigger" role="button">' . esc_html($item->title) . '</a>';
        } else {
            $output .= '<li><a href="' . esc_url($url) . '">' . esc_html($item->title) . '</a>';
        }
    }

    public function end_el( &$output, $item, $depth = 0, $args = null ) {
        $has_children = in_array('menu-item-has-children', $item->classes, true);

        if ($depth === 0) {
            if ($has_children) {
                $output .= '</div>';
            }
            return;
        }
        $output .= '</li>';
    }
}

add_action('pre_get_posts', function ($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    // наша страница /search/ с параметром ?s=
    if (is_page('search') && isset($_GET['s']) && trim((string) $_GET['s']) !== '') {
        $query->is_search = true;
        $query->set('s', sanitize_text_field(wp_unslash($_GET['s'])));
    }

    if (!$query->is_search()) {
        return;
    }

    $query->set('post_type', ['service', 'post', 'promo']);
    $query->set('post_status', 'publish');
    $query->set('posts_per_page', 10);
});

