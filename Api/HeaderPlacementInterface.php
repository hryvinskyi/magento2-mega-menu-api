<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

/**
 * The header slots: which menu the header of a store view shows, one menu per store view
 *
 * @api
 */
interface HeaderPlacementInterface
{
    /**
     * Get the menu the header of a store view shows
     *
     * @param int $storeId
     * @return int|null The menu's id; null when the header shows the theme's own menu
     */
    public function menuIdOf(int $storeId): ?int;

    /**
     * Get the store views whose header shows a menu now
     *
     * @param int $menuId
     * @return list<int> Store view ids
     */
    public function storeIdsOf(int $menuId): array;
}
