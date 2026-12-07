<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

/**
 * Writes menus: answers a menu's live tree from the catalogue for a store view and stores the result
 *
 * A menu is written when something it shows changes, not when a page asks for it; the cached pages are purged only
 * when what they print changed.
 *
 * @api
 */
interface MenuWriterInterface
{
    /**
     * Write the live menu of one store view, store it and purge what changed
     *
     * @param int $menuId
     * @param int $storeId
     * @return bool False when nothing changed
     */
    public function write(int $menuId, int $storeId): bool;

    /**
     * Write every written menu again, and the menu of every store view a header menu serves
     *
     * @return int How many changed
     */
    public function writeAll(): int;
}
