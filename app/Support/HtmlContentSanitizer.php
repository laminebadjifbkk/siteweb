<?php

namespace App\Support;

class HtmlContentSanitizer
{
    /**
     * Balises HTML autorisées dans les contenus éditoriaux.
     */
    private const ALLOWED_TAGS = [
        'p',
        'div',
        'br',
        'h2',
        'h3',
        'ul',
        'ol',
        'li',
        'blockquote',
        'a',
        'b',
        'strong',
        'i',
        'em',
        'u',
        's',
        'strike',
        'del',
    ];

    /**
     * Balises pouvant recevoir un alignement.
     */
    private const ALIGNABLE_TAGS = [
        'p',
        'div',
        'h2',
        'h3',
        'blockquote',
    ];

    /**
     * Nettoie le HTML tout en conservant les mises en forme autorisées.
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $previous = libxml_use_internal_errors(true);

        $document = new \DOMDocument('1.0', 'UTF-8');

        $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="editor-root">'
            . $html
            . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('editor-root');

        if (!$root) {
            return '';
        }

        self::sanitizeChildren($root);

        $result = '';

        foreach ($root->childNodes as $node) {
            $result .= $document->saveHTML($node);
        }

        return $result;
    }

    /**
     * Parcourt récursivement les éléments.
     */
    private static function sanitizeChildren(\DOMNode $parent): void
    {
        $dangerousTags = [
            'script',
            'style',
            'iframe',
            'object',
            'embed',
            'svg',
            'math',
            'template',
            'noscript',
        ];

        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node instanceof \DOMComment) {
                $parent->removeChild($node);
                continue;
            }

            if (!$node instanceof \DOMElement) {
                continue;
            }

            $tag = strtolower($node->tagName);

            // Supprimer entièrement les éléments dangereux et leur contenu.
            if (in_array($tag, $dangerousTags, true)) {
                $parent->removeChild($node);
                continue;
            }

            self::sanitizeChildren($node);

            if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                self::unwrapElement($node);
                continue;
            }

            self::sanitizeAttributes($node);
        }
    }

    /**
     * Ne conserve que les attributs explicitement autorisés.
     */
    private static function sanitizeAttributes(\DOMElement $element): void
    {
        $tag = strtolower($element->tagName);

        $href = null;
        $alignment = null;

        if ($tag === 'a' && $element->hasAttribute('href')) {
            $candidate = trim($element->getAttribute('href'));

            if (preg_match('/^(https?:\/\/|mailto:)/i', $candidate)) {
                $href = $candidate;
            }
        }

        if (
            in_array($tag, self::ALIGNABLE_TAGS, true)
            && $element->hasAttribute('style')
        ) {
            $style = $element->getAttribute('style');

            if (
                preg_match(
                    '/(?:^|;)\s*text-align\s*:\s*(left|center|right|justify)\s*(?:;|$)/i',
                    $style,
                    $matches
                )
            ) {
                $alignment = strtolower($matches[1]);
            }
        }

        while ($element->attributes->length > 0) {
            $element->removeAttributeNode($element->attributes->item(0));
        }

        if ($href !== null) {
            $element->setAttribute('href', $href);
        }

        if ($alignment !== null) {
            $element->setAttribute(
                'style',
                'text-align: ' . $alignment
            );
        }
    }

    /**
     * Retire une balise non autorisée tout en conservant son texte.
     */
    private static function unwrapElement(\DOMElement $element): void
    {
        $parent = $element->parentNode;

        if (!$parent) {
            return;
        }

        while ($element->firstChild) {
            $parent->insertBefore($element->firstChild, $element);
        }

        $parent->removeChild($element);
    }
}
