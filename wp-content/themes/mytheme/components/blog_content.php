<?php
$post_id = get_queried_object_id();
$text    = get_the_content($post_id);
$pic_add = get_field('add_pic', $post_id);

function toc_slugify($str) {
    $str = mb_strtolower(trim($str), 'UTF-8');
    $str = preg_replace('/[^\p{L}\p{N}\s-]+/u', '', $str);
    $str = preg_replace('/\s+/u', '-', $str);
    $str = trim($str, '-');
    return $str ?: 'section';
}

/**
 * Возвращает:
 * 1) HTML контента с проставленными id для заголовков
 * 2) HTML оглавления (вложенный ul/li)
 */
function build_toc_and_anchors($html) {
    libxml_use_internal_errors(true);

    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->loadHTML('<?xml encoding="UTF-8">' . $html);

    $xpath = new DOMXPath($dom);
    $nodes = $xpath->query('//h2 | //h3 | //h4 | //h5 | //h6');

    if (!$nodes || $nodes->length === 0) {
        return [$html, ''];
    }

    $used = [];

    $toc  = '<div class="toc">';
    $toc .= '<div class="toc-title">Содержание</div>';

    // Оглавление строим через стек уровней.
    // Стартуем с "виртуального" уровня 1, чтобы h2..h6 нормально открывали вложенности.
    $currentLevel = 1;
    $isFirstItem  = true;

    // Открываем корневой UL один раз
    $toc .= '<ol class="toc-level-2">';

    foreach ($nodes as $h) {
        $title = trim($h->textContent);
        if ($title === '') continue;

        $tag   = strtolower($h->nodeName); // h2..h6
        $level = (int) substr($tag, 1);    // 2..6
        if ($level < 2) $level = 2;
        if ($level > 6) $level = 6;

        // --- якорь (id) ---
        $id = $h->getAttribute('id');
        if ($id === '') {
            $base = toc_slugify($title);
            $id   = $base;
            $i    = 2;
            while (isset($used[$id])) {
                $id = $base . '-' . $i;
                $i++;
            }
            $h->setAttribute('id', $id);
        }
        $used[$id] = true;

        // --- построение вложенности ---
        if ($isFirstItem) {
            // первый элемент: просто открываем li
            $toc .= '<li class="toc-item toc-' . esc_attr($tag) . '">';
            $toc .= '<a href="#' . esc_attr($id) . '">' . esc_html($title) . '</a>';
            $currentLevel = $level;
            $isFirstItem = false;
            continue;
        }

        if ($level > $currentLevel) {
            // Углубляемся: открываем вложенный UL внутри текущего LI
            // На каждый шаг углубления создаём ul
            while ($currentLevel < $level) {
                $next = $currentLevel + 1;
                $toc .= '<ul class="toc-level-' . $next . '">';
                $currentLevel = $next;
            }

            // Новый пункт на более глубоком уровне
            $toc .= '<li class="toc-item toc-' . esc_attr($tag) . '">';
            $toc .= '<a href="#' . esc_attr($id) . '">' . esc_html($title) . '</a>';

        } elseif ($level === $currentLevel) {
            // Тот же уровень: закрываем предыдущий LI, открываем новый LI
            $toc .= '</li>';
            $toc .= '<li class="toc-item toc-' . esc_attr($tag) . '">';
            $toc .= '<a href="#' . esc_attr($id) . '">' . esc_html($title) . '</a>';

        } else {
            // Поднимаемся вверх: закрываем текущий LI, затем закрываем ul/li нужное число раз
            $toc .= '</li>';

            while ($currentLevel > $level) {
                $toc .= '</ul>';   // закрыли вложенный список
                $toc .= '</li>';   // закрыли LI родителя, в котором этот ul был
                $currentLevel--;
            }

            // Теперь мы на нужном уровне: открываем новый LI
            $toc .= '<li class="toc-item toc-' . esc_attr($tag) . '">';
            $toc .= '<a href="#' . esc_attr($id) . '">' . esc_html($title) . '</a>';
        }
    }

    // Закрываем последний открытый LI
    if (!$isFirstItem) {
        $toc .= '</li>';
    }

    // Закрываем все оставшиеся уровни до корня
    while ($currentLevel > 1) {
        $toc .= '</ul>';
        // Когда закрываем ul вложенного уровня, выше по дереву уже закрыт соответствующий li,
        // кроме самого корневого ul. Поэтому закрываем li только если это НЕ корневой ul.
        if ($currentLevel > 2) {
            $toc .= '</li>';
        }
        $currentLevel--;
    }

    // Закрываем корневой UL (toc-level-2) — он уже закрыт в цикле, но если вдруг был только один пункт без вложений:
    // В текущей логике он будет закрыт в while ($currentLevel > 1), так что повторно НЕ закрываем.

    $toc .= '</div>';

    // вернуть контент без html/head/body обвязки
    $body = $dom->getElementsByTagName('body')->item(0);
    $new_html = '';
    foreach ($body->childNodes as $child) {
        $new_html .= $dom->saveHTML($child);
    }

    return [$new_html, $toc];
}

list($text_with_anchors, $toc_html) = build_toc_and_anchors($text);
?>

<div class="page_a">
    <div class="container">
        <div class="block">
            <div class="media">
                <?php if ( ! is_page('policy') ) : ?>
                <?php echo $toc_html; ?>

                <?php if ($pic_add) : ?>
                    <div class="pic-add">
                        <img src="<?php echo esc_url($pic_add); ?>" alt="">
                    </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>

            <section class="text">
                <?php echo $text_with_anchors; ?>
            </section>
        </div>
    </div>
</div>
