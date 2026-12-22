<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Menu;

use Hryvinskyi\MegaMenuApi\Api\Data\Menu\MenuPlacementInterface;

/**
 * Builds where a menu is to be placed, as a save of its draft carries it
 *
 * Nothing is checked here: the engine refuses a placement the menu cannot have when the draft is saved.
 *
 * @api
 */
interface MenuPlacementFactoryInterface
{
    /**
     * @param string $place One of MenuInterface's PLACE_* constants
     * @param list<int> $storeIds The store views the menu is to serve
     * @return MenuPlacementInterface
     */
    public function create(string $place, array $storeIds): MenuPlacementInterface;
}
