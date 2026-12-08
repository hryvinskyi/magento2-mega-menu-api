<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Editing;

/**
 * One subcategory a category group considers, as a screen that edits the group reads it for one store view
 *
 * The title is the one the menu will print — the title typed for the category in this group, else the name the
 * store view gives it. A screen shows every subcategory the group considers, those it leaves out among them, so a
 * person sees why a category of the catalogue is not in the menu.
 *
 * @api
 */
interface CategoryGroupEntryInterface
{
    /**
     * Get the category this entry stands for
     *
     * @return int
     */
    public function getCategoryId(): int;

    /**
     * Get the title the menu prints for it in the store view asked about
     *
     * @return string
     */
    public function getTitle(): string;

    /**
     * Get the title typed for it in this group, in the store view asked about
     *
     * @return string Empty when the group gives it no title of its own and the catalogue's name is printed
     */
    public function getOwnTitle(): string;

    /**
     * Get the badge the group gives it
     *
     * @return string Empty when it has none
     */
    public function getBadge(): string;

    /**
     * Get the rule that leaves it out of the menu
     *
     * @return LeftOutReason|null Null for a subcategory the menu prints
     */
    public function getLeftOutBy(): ?LeftOutReason;
}
