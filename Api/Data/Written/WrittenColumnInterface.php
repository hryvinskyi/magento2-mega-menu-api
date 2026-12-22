<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Written;

/**
 * One column of a panel on a twelve-column grid, holding blocks
 *
 * @api
 */
interface WrittenColumnInterface
{
    /**
     * Get the column's key: unique within the menu and stable from write to write
     *
     * @return string
     */
    public function getKey(): string;

    /**
     * Get the identifier of the part of the tree the column came from
     *
     * @return string
     */
    public function getPartId(): string;

    /**
     * Get the column's width where no breakpoint gives another
     *
     * @return int Twelfths of the panel
     */
    public function getWidth(): int;

    /**
     * Get the column's widths from given breakpoints on
     *
     * @return array<string, array<string, int>> Breakpoint set → breakpoint name → twelfths of the panel
     */
    public function getWidths(): array;

    /**
     * Get the breakpoints the column is not shown on
     *
     * @return array<string, list<string>> Breakpoint set → breakpoint names
     */
    public function getHidden(): array;

    /**
     * Get the column's blocks
     *
     * @return list<WrittenBlockInterface> In order
     */
    public function getBlocks(): array;

    /**
     * Get the column's own design
     *
     * @return WrittenDesignInterface|null Null when it has none
     */
    public function getDesign(): ?WrittenDesignInterface;
}
