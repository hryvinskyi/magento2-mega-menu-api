<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Menu;

/**
 * Where a menu is placed and the store views it serves
 *
 * @api
 */
interface MenuPlacementInterface
{
    /**
     * Get where the menu is placed: one of the MenuInterface::PLACE_* constants
     *
     * @return string
     */
    public function getPlace(): string;

    /**
     * Get the store views the menu serves
     *
     * @return list<int> Store view ids
     */
    public function getStoreIds(): array;
}
