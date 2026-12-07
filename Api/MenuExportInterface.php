<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

/**
 * Writes menus with their versions and their Design into a file another shop can import
 *
 * A link to a category is written as the category's URL key path and a link to a CMS page as the page's identifier;
 * the file holds no row id of this shop.
 *
 * @api
 */
interface MenuExportInterface
{
    /**
     * Write the export file of menus
     *
     * @param list<int> $menuIds
     * @return string The file's JSON
     */
    public function export(array $menuIds): string;

    /**
     * Get the name of the export file of menus
     *
     * @param list<int> $menuIds
     * @return string For one menu `<code>-<shop>.json`; for several `mega-menu-<shop>.json`
     */
    public function fileName(array $menuIds): string;
}
