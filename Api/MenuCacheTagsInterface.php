<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

/**
 * The cache tags of the menus' own, so that a change cleans what printed the part that changed and nothing wider
 *
 * @api
 */
interface MenuCacheTagsInterface
{
    /**
     * Get the tag carried by whatever prints the bar of a menu
     *
     * @param int $menuId
     * @return string
     */
    public function ofMenu(int $menuId): string;

    /**
     * Get the tag carried by whatever prints the submenus of a menu
     *
     * @param int $menuId
     * @return string
     */
    public function ofSubmenus(int $menuId): string;

    /**
     * Get the tag carried by whatever prints the stylesheet of a menu's own design
     *
     * @param int $menuId
     * @return string
     */
    public function ofStyles(int $menuId): string;

    /**
     * Get the tag carried by every page of a store view, whether or not a menu is in its header
     *
     * @param int $storeId
     * @return string
     */
    public function ofHeader(int $storeId): string;
}
