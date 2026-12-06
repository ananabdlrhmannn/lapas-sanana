<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Pembersih HTML berbasis allowlist untuk isi berita & halaman.
 * Menghapus script, event handler (onclick, dll.), iframe selain YouTube/Google Maps,
 * dan URL berbahaya (javascript:, data: selain gambar).
 */
class HtmlSanitizer
{
    private const TAGS = [
        'p', 'br', 'hr', 'b', 'strong', 'i', 'em', 'u', 's', 'strike', 'sub', 'sup', 'small', 'mark', 'span', 'div',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'pre', 'code',
        'ul', 'ol', 'li', 'a', 'img', 'figure', 'figcaption', 'iframe',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption', 'colgroup', 'col',
    ];

    private const ATTRS = [
        '*' => ['class', 'style', 'title', 'align'],
        'a' => ['href', 'target', 'rel'],
        'img' => ['src', 'alt', 'width', 'height', 'loading'],
        'iframe' => ['src', 'width', 'height', 'allowfullscreen', 'frameborder', 'allow'],
        'td' => ['colspan', 'rowspan'],
        'th' => ['colspan', 'rowspan', 'scope'],
        'col' => ['span'],
        'ol' => ['start', 'type'],
    ];

    private const IFRAME_HOSTS = ['www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'youtube-nocookie.com', 'www.google.com', 'maps.google.com', 'player.vimeo.com'];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        // Teks polos (tanpa tag) -> jadikan paragraf.
        if ($html === strip_tags($html)) {
            $paragraphs = preg_split("/\R{2,}/", $html);

            return collect($paragraphs)->map(fn ($p) => '<p>'.nl2br(e(trim($p))).'</p>')->implode("\n");
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="__root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $root = $doc->getElementById('__root');
        if (! $root) {
            return e(strip_tags($html));
        }
        self::walk($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        return $out;
    }

    public static function toText(?string $html): string
    {
        $text = html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>'], ' ', (string) $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private static function walk(DOMNode $node): void
    {
        for ($i = $node->childNodes->length - 1; $i >= 0; $i--) {
            $child = $node->childNodes->item($i);

            if ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_PI_NODE) {
                $node->removeChild($child);

                continue;
            }
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, ['script', 'style', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta', 'base', 'svg', 'math'], true)) {
                $node->removeChild($child);

                continue;
            }

            if (! in_array($tag, self::TAGS, true)) {
                // Buang tag tetapi pertahankan isinya.
                self::walk($child);
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }

            if ($tag === 'iframe' && ! self::allowedIframe($child->getAttribute('src'))) {
                $node->removeChild($child);

                continue;
            }

            self::cleanAttributes($child, $tag);
            self::walk($child);
        }
    }

    private static function cleanAttributes(DOMElement $el, string $tag): void
    {
        $allowed = array_merge(self::ATTRS['*'], self::ATTRS[$tag] ?? []);
        for ($i = $el->attributes->length - 1; $i >= 0; $i--) {
            $attr = $el->attributes->item($i);
            $name = strtolower($attr->nodeName);
            $value = $attr->nodeValue;

            if (! in_array($name, $allowed, true)) {
                $el->removeAttribute($attr->nodeName);

                continue;
            }
            if (in_array($name, ['href', 'src'], true) && ! self::safeUrl($value, $tag === 'img')) {
                $el->removeAttribute($attr->nodeName);

                continue;
            }
            if ($name === 'style' && preg_match('/expression|javascript:|url\s*\(|@import|behavior/i', $value)) {
                $el->removeAttribute($attr->nodeName);
            }
        }

        if ($tag === 'a' && $el->getAttribute('target') === '_blank') {
            $el->setAttribute('rel', 'noopener noreferrer');
        }
        if ($tag === 'img') {
            $el->setAttribute('loading', 'lazy');
            $el->setAttribute('class', trim($el->getAttribute('class').' img-fluid'));
        }
        if ($tag === 'table') {
            $el->setAttribute('class', trim($el->getAttribute('class').' table table-bordered'));
        }
    }

    private static function safeUrl(string $url, bool $isImage): bool
    {
        $url = trim(preg_replace('/[\x00-\x20]+/', '', $url));
        if ($url === '' || str_starts_with($url, '#') || str_starts_with($url, '/')) {
            return true;
        }
        if ($isImage && preg_match('#^data:image/(png|jpe?g|gif|webp);base64,#i', $url)) {
            return true;
        }

        return (bool) preg_match('#^(https?:|mailto:|tel:)#i', $url) || ! preg_match('#^[a-z][a-z0-9+.-]*:#i', $url);
    }

    private static function allowedIframe(string $src): bool
    {
        $host = parse_url(str_starts_with($src, '//') ? 'https:'.$src : $src, PHP_URL_HOST);

        return $host && in_array(strtolower($host), self::IFRAME_HOSTS, true) && preg_match('#^(https:)?//#i', $src);
    }
}
