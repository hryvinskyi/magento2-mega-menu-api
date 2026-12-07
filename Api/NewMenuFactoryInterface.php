<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\NewMenuInterface;

/**
 * Creates the request for a new menu from its parts
 *
 * Only creates: nothing is checked here, the menu management contract refuses what does not hold.
 *
 * @api
 */
interface NewMenuFactoryInterface
{
    /**
     * Create the request for a new menu
     *
     * @param string $name The name the menu is to have
     * @param string $place One of MenuInterface's PLACE_* constants
     * @param list<int> $storeIds The store views the menu is to serve
     * @param string $seed The code of the seed its draft starts from
     * @param int|null $copyOf The id of the menu to copy, for a seed that copies one
     * @return NewMenuInterface
     */
    public function create(
        string $name,
        string $place,
        array $storeIds,
        string $seed = 'catalogue',
        ?int $copyOf = null
    ): NewMenuInterface;
}
