<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\NewMenuInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;

/**
 * What a new menu's draft starts from
 *
 * An extension point: a module contributes a seed to the pool of seeds as an item keyed by the seed's code.
 *
 * @api
 */
interface MenuSeedInterface
{
    /**
     * Get the seed's code, as a new menu names it
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the seed's name as an admin reads it, translated
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Build the tree the new menu's draft starts with
     *
     * @param NewMenuInterface $newMenu
     * @return TreeInterface A tree the tree parser accepts
     */
    public function seed(NewMenuInterface $newMenu): TreeInterface;
}
