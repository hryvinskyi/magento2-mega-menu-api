<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Written;

/**
 * One block of a column, as its block kind wrote it for one store view
 *
 * The getters every kind shares answer empty for a kind that has no such thing; what only one kind knows is in its
 * values.
 *
 * @api
 */
interface WrittenBlockInterface
{
    /**
     * The kind of a block that stands in for one with nothing to show, under its heading; it is written only for a
     * person editing the menu
     */
    public const NOTHING = 'nothing';

    /**
     * Get the block's key: unique within the menu and stable from write to write
     *
     * @return string
     */
    public function getKey(): string;

    /**
     * Get the identifier of the part of the tree the block came from
     *
     * @return string
     */
    public function getPartId(): string;

    /**
     * Get the code of the block's kind
     *
     * @return string
     */
    public function getKind(): string;

    /**
     * Get the block's heading, in the store view's language
     *
     * @return string '' when there is none
     */
    public function getTitle(): string;

    /**
     * Get the block's links
     *
     * @return list<WrittenEntryInterface> In order
     */
    public function getEntries(): array;

    /**
     * Get the link to everything the block shows a part of; its title is the name of that thing
     *
     * @return WrittenEntryInterface|null Null when the block offers none
     */
    public function getAll(): ?WrittenEntryInterface;

    /**
     * Get the block's picture
     *
     * @return WrittenPictureInterface|null Null when there is none
     */
    public function getPicture(): ?WrittenPictureInterface;

    /**
     * Get where the block as a whole leads
     *
     * @return WrittenLinkInterface|null Null when it leads nowhere
     */
    public function getLink(): ?WrittenLinkInterface;

    /**
     * Get what only this kind of block knows
     *
     * @return array<string, string|int|bool|list<int>|list<string>>
     */
    public function getValues(): array;

    /**
     * Get the breakpoints the block is not shown on
     *
     * @return array<string, list<string>> Breakpoint set → breakpoint names
     */
    public function getHidden(): array;

    /**
     * Get the cache tags of what the block prints that changes on its own, such as a shown product or a CMS block
     *
     * Whatever prints the block carries them.
     *
     * @return list<string>
     */
    public function getCacheTags(): array;

    /**
     * Get the block's own design
     *
     * @return WrittenDesignInterface|null Null when it has none
     */
    public function getDesign(): ?WrittenDesignInterface;
}
