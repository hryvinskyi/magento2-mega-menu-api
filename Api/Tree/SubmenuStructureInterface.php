<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Tree;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\SubmenuDescriptionInterface;

/**
 * The shape of what opens under an item, for one value of the item's `sub` field
 *
 * An extension point: a module contributes a shape to the pool of submenus as an item keyed by its code. The shape
 * alone knows where and how deep it opens, what fields the item needs for it, and what a screen needs to offer it.
 *
 * @api
 */
interface SubmenuStructureInterface
{
    /**
     * Get the value of `sub` this member answers for
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Whether an item standing in this place may open this kind of submenu
     *
     * @param Place $place
     * @param int $depth How many parts stand above the item
     * @return bool
     */
    public function opensIn(Place $place, int $depth): bool;

    /**
     * Get the place the item's children stand in
     *
     * @return Place|null Null when the item holds no part
     */
    public function placeOfChildren(): ?Place;

    /**
     * Get the fields an item needs besides its own required ones
     *
     * @return list<string>
     */
    public function getRequiredFields(): array;

    /**
     * Describe the shape to a screen that offers what opens under an item
     *
     * What it says agrees with `opensIn()`: a place and a depth it names are a place and a depth that answers true.
     *
     * @return SubmenuDescriptionInterface|null Null for a shape no screen offers; an item already opening it keeps it
     */
    public function describe(): ?SubmenuDescriptionInterface;
}
