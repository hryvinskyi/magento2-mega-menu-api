<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Editing;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\KindDescriptionInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Editing\ReferenceDescriptionInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Editing\SubmenuDescriptionInterface;

/**
 * What every kind the shop has says about itself, so a screen that edits a menu carries no list of kinds
 *
 * A kind that describes itself as nothing is left out rather than given a description of someone else's making: a
 * screen then shows a part of that kind without a form and keeps every field of it as it found it.
 *
 * @api
 */
interface KindDescriptionsInterface
{
    /**
     * Get the description of every kind of part the shop has
     *
     * Where a kind of block and a kind that gives the menu its shape answer for the same code, the one that gives
     * the menu its shape is the description, as it is for the engine that reads the tree.
     *
     * @return list<KindDescriptionInterface>
     */
    public function parts(): array;

    /**
     * Get the description of every shape of submenu an item may open
     *
     * @return list<SubmenuDescriptionInterface>
     */
    public function submenus(): array;

    /**
     * Get the description of every kind of reference the shop has
     *
     * @return list<ReferenceDescriptionInterface>
     */
    public function references(): array;
}
