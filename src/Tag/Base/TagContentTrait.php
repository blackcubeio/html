<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag\Base;

use Stringable;
use Blackcube\Html\Html;
use Yiisoft\Html\NoEncodeStringableInterface;

/**
 * Adds functionality for processing with tag content.
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
trait TagContentTrait
{
    private ?bool $encode = null;
    private bool $doubleEncode = true;

    /**
     * @psalm-var list<string|Stringable|int|float|null>
     */
    private array $content = [];

    /**
     * @param bool|null $encode Whether to encode tag content. Supported values:
     *  - `null`: stringable objects that implement interface {@see NoEncodeStringableInterface} are not encoded,
     *    everything else is encoded;
     *  - `true`: any content is encoded;
     *  - `false`: nothing is encoded.
     * Defaults to `null`.
     */
    public function encode(?bool $encode): static
    {
        $new = clone $this;
        $new->encode = $encode;
        return $new;
    }

    /**
     * @param bool $doubleEncode Whether already encoded HTML entities in tag content should be encoded.
     * Defaults to `true`.
     */
    public function doubleEncode(bool $doubleEncode): static
    {
        $new = clone $this;
        $new->doubleEncode = $doubleEncode;
        return $new;
    }

    /**
     * @param string|Stringable|int|float|null ...$content Tag content.
     */
    public function content(string|Stringable|int|float|null ...$content): static
    {
        $new = clone $this;
        $new->content = array_values($content);
        return $new;
    }

    /**
     * @param string|Stringable|int|float|null ...$content Tag content.
     */
    public function addContent(string|Stringable|int|float|null ...$content): static
    {
        $new = clone $this;
        $new->content = array_merge($new->content, array_values($content));
        return $new;
    }

    /**
     * @return string Obtain tag content considering encoding options {@see encode()}.
     */
    protected function generateContent(): string
    {
        $content = '';

        foreach ($this->content as $item) {
            if ($this->encode || ($this->encode === null && !($item instanceof NoEncodeStringableInterface))) {
                $item = Html::encode($item, $this->doubleEncode);
            }

            $content .= (string) $item;
        }

        return $content;
    }
}
