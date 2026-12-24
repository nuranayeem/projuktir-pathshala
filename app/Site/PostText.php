<?php

namespace App\Site;

use DOMDocument;
use DOMElement;
use DOMNode;

/* Divides the content of a blog post into the pieces the website shows:

   the text before the first heading   intro
   a heading and the text under it     part
   the first list                      tips ("Key points")
   the first quote                     quote
   the text after a horizontal line    ending */
class PostText
{
    private const BLOCKS = ['p', 'div', 'ul', 'ol', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'hr'];

    public string $intro = '';
    public array $parts = [];
    public array $tips = [];
    public string $quote = '';
    public string $ending = '';

    private bool $isEnding = false;

    public function __construct(?string $html)
    {
        if (blank($html)) {
            return;
        }
        $document = new DOMDocument();
        @$document->loadHTML('<?xml encoding="UTF-8"><body>' . $html . '</body>', LIBXML_NONET);
        $this->read($document->getElementsByTagName('body')->item(0));
    }

    private function read(DOMNode $parent): void
    {
        foreach ($parent->childNodes as $node) {
            $tag = strtolower($node->nodeName);

            if (preg_match('/^h[1-6]$/', $tag)) {
                $title = $this->textOf($node);
                if ($title !== '') {
                    $this->parts[] = ['title' => $title, 'text' => ''];
                    $this->isEnding = false;
                }
            } elseif ($tag === 'hr') {
                $this->isEnding = true;
            } elseif ($tag === 'ul' || $tag === 'ol') {
                $this->readList($node);
            } elseif ($tag === 'blockquote' && $this->quote === '') {
                $this->quote = $this->textOf($node);
            } elseif ($node instanceof DOMElement && $this->hasBlocks($node)) {
                $this->read($node);
            } elseif ($tag !== 'script' && $tag !== 'style') {
                $this->add($this->textOf($node));
            }
        }
    }

    private function readList(DOMNode $list): void
    {
        $items = [];
        foreach ($list->childNodes as $item) {
            $items[] = $this->textOf($item);
        }
        $items = array_values(array_filter($items, 'strlen'));

        if ($this->tips === []) {
            $this->tips = $items;
        } else {
            $this->add(implode("\n", array_map(fn ($item) => "• $item", $items)));
        }
    }

    /* The text goes to the ending, to the last part, or to the intro */
    private function add(string $text): void
    {
        if ($text === '') {
            return;
        }
        if ($this->isEnding) {
            $this->ending = $this->join($this->ending, $text);
        } elseif ($this->parts !== []) {
            $last = array_key_last($this->parts);
            $this->parts[$last]['text'] = $this->join($this->parts[$last]['text'], $text);
        } else {
            $this->intro = $this->join($this->intro, $text);
        }
    }

    private function join(string $before, string $text): string
    {
        return $before === '' ? $text : "$before\n\n$text";
    }

    private function hasBlocks(DOMElement $element): bool
    {
        foreach ($element->childNodes as $child) {
            if (in_array(strtolower($child->nodeName), self::BLOCKS, true)) {
                return true;
            }
        }
        return false;
    }

    private function textOf(DOMNode $node): string
    {
        return trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $node->textContent));
    }
}
