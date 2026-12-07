<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Config;

/**
 * When the parts of a menu that a visitor has not opened yet reach the browser
 *
 * @api
 */
interface MenuLoadingInterface
{
    public const XML_PATH_PICTURES = 'hryvinskyi_mega_menu/loading/images';
    public const XML_PATH_SUBMENUS = 'hryvinskyi_mega_menu/loading/submenus';

    /**
     * Get when the pictures of a panel load in a store view
     *
     * @param int $storeId
     * @return string `open` (when the panel first opens) or `page` (with the page)
     */
    public function getPictures(int $storeId): string;

    /**
     * Get when the submenus load in a store view
     *
     * @param int $storeId
     * @return string `page` (with the page) or `needed` (when first needed)
     */
    public function getSubmenus(int $storeId): string;
}
