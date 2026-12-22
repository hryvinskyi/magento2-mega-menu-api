<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Written;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenBlockInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenColumnInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenDesignInterface;

/**
 * Creates the columns of a panel of a written menu; it only creates one value from its arguments, and checks
 * nothing
 *
 * @api
 */
interface ColumnFactoryInterface
{
    /**
     * Create a column of a panel
     *
     * @param string $key Unique within the menu and stable from write to write
     * @param string $partId The part of the tree it came from
     * @param int $width Twelfths of the panel where no breakpoint gives another
     * @param array<string,array<string,int>> $widths Breakpoint set → breakpoint name → twelfths
     * @param array<string,list<string>> $hidden Breakpoint set → breakpoint names it is not shown on
     * @param list<WrittenBlockInterface> $blocks
     * @param WrittenDesignInterface|null $design Its own design; null when it has none
     * @return WrittenColumnInterface
     */
    public function column(
        string $key,
        string $partId,
        int $width,
        array $widths,
        array $hidden,
        array $blocks,
        ?WrittenDesignInterface $design
    ): WrittenColumnInterface;
}
