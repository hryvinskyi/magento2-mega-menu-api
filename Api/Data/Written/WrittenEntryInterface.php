<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Written;

/**
 * A link of the bar, of a dropdown or of a block, as written for one store view
 *
 * @api
 */
interface WrittenEntryInterface
{
    /**
     * Get the entry's key: unique within the menu and stable from write to write
     *
     * Element ids and click totals use it.
     *
     * @return string
     */
    public function getKey(): string;

    /**
     * Get the identifier of the part of the tree the entry came from
     *
     * Display rules and campaign changes address the entry by it; the entries a category group yields share the
     * group's.
     *
     * @return string
     */
    public function getPartId(): string;

    /**
     * Get the title, in the store view's language
     *
     * @return string
     */
    public function getTitle(): string;

    /**
     * Get where the entry leads
     *
     * @return WrittenLinkInterface|null Null for an entry without a link
     */
    public function getLink(): ?WrittenLinkInterface;

    /**
     * Get the badge shown beside the title
     *
     * @return string '' when there is none
     */
    public function getBadge(): string;

    /**
     * Whether the entry is highlighted
     *
     * @return bool
     */
    public function isHighlighted(): bool;

    /**
     * Get the number of products shown beside the title
     *
     * @return int|null Null when no number is shown
     */
    public function getCount(): ?int;

    /**
     * Get the picture shown beside the title
     *
     * @return WrittenPictureInterface|null Null when there is none
     */
    public function getPicture(): ?WrittenPictureInterface;

    /**
     * Get the swatch shown beside the title
     *
     * @return string '' when there is none
     */
    public function getSwatch(): string;

    /**
     * Get the breakpoints the entry is not shown on
     *
     * @return array<string, list<string>> Breakpoint set → breakpoint names
     */
    public function getHidden(): array;

    /**
     * Get what opens under the entry
     *
     * @return WrittenSubmenuInterface|null Null when nothing opens under it
     */
    public function getSubmenu(): ?WrittenSubmenuInterface;

    /**
     * Get the entry's own design
     *
     * @return WrittenDesignInterface|null Null when it has none
     */
    public function getDesign(): ?WrittenDesignInterface;
}
