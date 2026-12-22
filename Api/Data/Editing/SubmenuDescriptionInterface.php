<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Editing;

use Hryvinskyi\MegaMenuApi\Api\Tree\Place;

/**
 * What one shape of submenu says about itself, so a screen can offer it where it opens and nowhere else
 *
 * A screen reads this to fill the choice of what opens under an item, to grey out a shape the item's place forbids,
 * and to create what the submenu starts out holding.
 *
 * @api
 */
interface SubmenuDescriptionInterface
{
    /**
     * Get the value of the item's submenu field this shape answers for
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the wording an admin reads, translated
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Get the places an item standing there may open this shape from
     *
     * @return list<Place>
     */
    public function getPlaces(): array;

    /**
     * Get how many parts may stand above the item that opens it
     *
     * The shape opens while fewer than this many parts stand above the item.
     *
     * @return int|null Null when no depth closes it
     */
    public function getMaxDepth(): ?int;

    /**
     * Get the names of the fields the item needs besides its own required ones
     *
     * @return list<string> Named among the item's kind's own fields
     */
    public function getRequiredFields(): array;

    /**
     * Get the place the parts the item holds stand in
     *
     * @return Place|null Null when nothing opens under the item
     */
    public function getPlaceOfChildren(): ?Place;

    /**
     * Get the parts an item starts out holding when it is given this shape
     *
     * @return list<StartingPartInterface>
     */
    public function getStartingParts(): array;
}
