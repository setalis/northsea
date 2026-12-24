<?php

// Convert public snapshots to editable entries. Only whitelisted markup survives.
chdir(dirname(__DIR__));
function cleanNode($node, $prefix)
{
    if ($node instanceof DOMText) {
        return htmlspecialchars($node->textContent, ENT_QUOTES);
    }
    $tag = $node->nodeName;
    if (in_array($tag, ['script', 'style', 'form', 'button', 'iframe']) || ($node instanceof DOMElement && str_contains($node->getAttribute('class'), 'block-img-item'))) {
        return '';
    }
    $body = '';
    foreach ($node->childNodes as $child) {
        $body .= cleanNode($child, $prefix);
    }
    if (in_array($tag, explode(' ', 'p ul ol li strong b i em sup sub h2 h3 h4 address table tbody th td tr thead blockquote'))) {
        return "<$tag>$body</$tag>";
    }
    if ($tag == 'br') {
        return '<br>';
    }
    if (! in_array($tag, ['a', 'img'])) {
        return $body;
    }
    $url = trim($node->getAttribute('data-original') ?: $node->getAttribute($tag == 'img' ? 'src' : 'href'));
    $url = preg_replace('~^(?:https?:)?//(?:ru\.)?northsea\.com\.ua/~', '/', $url);
    if (str_starts_with($url, '//')) {
        $url = 'https:'.$url;
    }
    if (str_starts_with($url, '/assets/')) {
        if (! is_file('public'.$url)) {
            $url = 'https://northsea.com.ua'.$url;
        }
    } elseif (str_starts_with($url, '/')) {
        $url = $prefix.$url;
    } elseif (! preg_match('~^(https?://|mailto:|tel:)~i', $url)) {
        return $body;
    }
    $url = htmlspecialchars($url, ENT_QUOTES);

    return $tag == 'img' ? '<img loading="lazy" src="'.$url.'" alt="'.htmlspecialchars($node->getAttribute('alt'), ENT_QUOTES).'">' : '<a href="'.$url.'">'.$body.'</a>';
}
function block($type, $data = [])
{
    return compact('type', 'data');
}
$records = [];
foreach (['no' => 'uk', 'ru' => 'ru'] as $code => $locale) {
    $ru = $locale == 'ru';
    $prefix = $ru ? '/ru' : '';
    $names = [];
    foreach (glob("raw/{$code}_product_*") as $file) {
        preg_match_all('~href="[^"]*/product/[^/"]+/([^/"]+)">\s*<(?:h3|p)>([^<]+)~i', file_get_contents($file), $matches, PREG_SET_ORDER);
        foreach ($matches as $m) {
            $names[$m[1]] = trim($m[2]);
        }
    }
    foreach (simplexml_load_file('raw/sitemap.xml')->url as $item) {
        $path = trim(parse_url((string) $item->loc, PHP_URL_PATH), '/');
        $f = "raw/{$code}_".str_replace('/', '_', $path);
        if (! is_file($f)) {
            echo "missing $f\n";

            continue;
        }
        $html = file_get_contents($f);
        $type = match (explode('/', $path)[0]) {
            'article' => 'article','autosport' => $path == 'autosport' ? 'page' : 'sport',
            'product' => ['page', 'category', 'product'][substr_count($path, '/')],default => 'page'
        };
        preg_match('~<meta name="description" content="([^"]*)~i', $html, $meta);
        $description = html_entity_decode($meta[1] ?? '');
        $image = $buy = null;
        $blocks = [];
        preg_match('~<h1[^>]*>(.*?)</h1>(.*?)(?:<!--\s*(?:END CENT|RIGHT|END CONTENT)|<footer)~is', $html, $parts);
        $title = trim(html_entity_decode(strip_tags($parts[1] ?? '')));
        $body = $parts[2] ?? '';
        if (! $path) {
            $path = 'home';
            $title = 'North Sea Lubricants';
            $blocks = [block('hero', ['heading' => $ru ? 'Моторные масла из Нидерландов' : 'Моторні оливи з Нідерландів', 'text' => $ru ? 'Масла, смазки и технические жидкости для легковых автомобилей, транспорта и промышленности.' : 'Оливи, мастила та технічні рідини для легкових авто, транспорту й промисловості.']),
                block('feed', ['heading' => $ru ? 'Продукция' : 'Продукція', 'kind' => 'category', 'limit' => 4]),
                block('feed', ['heading' => $ru ? 'Популярные масла' : 'Популярні оливи', 'kind' => 'product', 'limit' => 4]),
                block('feed', ['heading' => $ru ? 'Новости' : 'Новини', 'kind' => 'news', 'limit' => 3]),
                block('feed', ['heading' => $ru ? 'Статьи' : 'Статті', 'kind' => 'article', 'limit' => 3])];
        } elseif ($path == 'advisor') {
            $title = $ru ? 'Подбор масла' : 'Підбір оливи';
            $blocks = [block('advisor')];
        } elseif (in_array($path, ['product', 'articles', 'autosport'])) {
            $blocks = [block('feed', ['kind' => ['product' => 'category', 'articles' => 'article', 'autosport' => 'sport'][$path], 'limit' => 100])];
        } elseif ($type == 'category') {
            $image = '/assets/imgSite/'.basename($path).'.jpg';
        } else {
            if ($type == 'product') {
                $title = $names[basename($path)] ?? $title;
                if (preg_match('~<img[^>]*src="(?:[^"]*northsea.com.ua)?(/assets/imgProd/[^"]+)~i', $body, $m)) {
                    $image = trim($m[1]);
                }
                if (preg_match('~href=["\x27](?:https?:)?//(zavgar.ua/[^"\x27]+)~', $body, $m)) {
                    $buy = 'https://'.$m[1];
                }
            }
            $doc = new DOMDocument;
            @$doc->loadHTML('<meta charset="utf-8"><body>'.$body.'</body>');
            $blocks = [block('html', ['body' => trim(cleanNode($doc->getElementsByTagName('body')->item(0), $prefix))])];
        }
        if (! $title) {
            echo "no title: $f\n";
            $title = basename($path);
        }
        if ($image && ! is_file("public$image")) {
            echo "missing $image\n";
        }
        $records[$code.$path] = compact('locale', 'path', 'type', 'title', 'description', 'image', 'buy', 'blocks');
    }
    foreach (['news' => ['Новини', 'Новости'], 'vacancies' => ['Вакансії', 'Вакансии']] as $path => $labels) {
        $records[] = ['locale' => $locale, 'path' => $path, 'type' => 'page', 'title' => $labels[(int) $ru], 'blocks' => [$path == 'news' ? block('feed', ['kind' => 'news', 'limit' => 100]) : block('text', ['text' => $ru ? 'Требуются торговые представители. (066) 765 20 28' : 'Потрібні торгові представники. (066) 765 20 28'])]];
    }
    $records[] = ['locale' => $locale, 'path' => 'news/le-mans', 'type' => 'news', 'title' => $ru ? 'North Sea Lubricants в европейской серии Ле-Ман' : 'North Sea Lubricants у європейській серії Ле-Ман', 'image' => '/assets/news/news.jpg', 'blocks' => [block('text',['text' => $ru ? 'North Sea Lubricants спонсирует голландского гонщика Макса Кобольта в европейской серии Ле-Ман.' : 'North Sea Lubricants спонсорує голландського гонщика Макса Кобольта у європейській серії Ле-Ман.'])]];
}
file_put_contents('database/seeders/content.json',json_encode(array_values($records),JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
echo count($records);
