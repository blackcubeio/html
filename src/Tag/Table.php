<?php

declare(strict_types=1);

/**
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\Html\Tag;

use Stringable;
use Blackcube\Html\Tag\Base\NormalTag;

/**
 * The table tag.
 *
 * @see https://www.w3.org/TR/html52/tabular-data.html#the-table-element
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
class Table extends NormalTag
{
    private ?Caption $caption = null;

    /**
     * @var Colgroup[]
     */
    private array $columnGroups = [];

    /**
     * @var Col[]
     */
    private array $columns = [];

    private ?Thead $header = null;

    /**
     * @var Tbody[]
     */
    private array $body = [];

    /**
     * @var Tr[]
     */
    private array $rows = [];

    private ?Tfoot $footer = null;

    public function caption(?Caption $caption): static
    {
        $new = clone $this;
        $new->caption = $caption;
        return $new;
    }

    public function captionString(string|Stringable|int|float|null $content, bool $encode = true): static
    {
        $caption = (new Caption())->content($content);
        if (!$encode) {
            $caption = $caption->encode(false);
        }
        return $this->caption($caption);
    }

    /**
     * @param Colgroup ...$columnGroups One or more column groups ({@see Colgroup}).
     */
    public function columnGroups(Colgroup ...$columnGroups): static
    {
        $new = clone $this;
        $new->columnGroups = $columnGroups;
        return $new;
    }

    /**
     * @param Colgroup ...$columnGroups One or more column groups ({@see Colgroup}).
     */
    public function addColumnGroups(Colgroup ...$columnGroups): static
    {
        $new = clone $this;
        $new->columnGroups = array_merge($new->columnGroups, $columnGroups);
        return $new;
    }

    /**
     * @param Col ...$columns One or more columns ({@see Col}).
     */
    public function columns(Col ...$columns): static
    {
        $new = clone $this;
        $new->columns = $columns;
        return $new;
    }

    /**
     * @param Col ...$columns One or more columns ({@see Col}).
     */
    public function addColumns(Col ...$columns): static
    {
        $new = clone $this;
        $new->columns = array_merge($new->columns, $columns);
        return $new;
    }

    public function header(?Thead $header): static
    {
        $new = clone $this;
        $new->header = $header;
        return $new;
    }

    /**
     * @param Tbody ...$body One or more body ({@see Tbody}).
     */
    public function body(Tbody ...$body): static
    {
        $new = clone $this;
        $new->body = $body;
        return $new;
    }

    /**
     * @param Tbody ...$body One or more body ({@see Tbody}).
     */
    public function addBody(Tbody ...$body): static
    {
        $new = clone $this;
        $new->body = array_merge($new->body, $body);
        return $new;
    }

    /**
     * @param Tr ...$rows One or more rows ({@see Tr}).
     */
    public function rows(Tr ...$rows): static
    {
        $new = clone $this;
        $new->rows = $rows;
        return $new;
    }

    /**
     * @param Tr ...$rows One or more rows ({@see Tr}).
     */
    public function addRows(Tr ...$rows): static
    {
        $new = clone $this;
        $new->rows = array_merge($new->rows, $rows);
        return $new;
    }

    public function footer(?Tfoot $footer): static
    {
        $new = clone $this;
        $new->footer = $footer;
        return $new;
    }

    protected function generateContent(): string
    {
        $items = [];

        if ($this->caption !== null) {
            $items[] = $this->caption;
        }

        $items = array_merge(
            $items,
            $this->columnGroups,
            $this->columns,
        );

        if ($this->header !== null) {
            $items[] = $this->header;
        }

        $items = array_merge(
            $items,
            $this->body,
            $this->rows,
        );

        if ($this->footer !== null) {
            $items[] = $this->footer;
        }

        return $items
            ? "\n" . implode("\n", $items) . "\n"
            : '';
    }

    protected function getName(): string
    {
        return 'table';
    }
}
