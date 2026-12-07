<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Config;

/**
 * Which items and links of a menu the shop leaves out of what it writes
 *
 * The three answers hold for the whole shop: a menu is written for a store view, and what is left out of it must
 * not depend on who asks.
 *
 * @api
 */
interface LeftOutLinksInterface
{
    public const XML_PATH_INCLUDE_IN_MENU = 'hryvinskyi_mega_menu/catalog/include_in_menu';
    public const XML_PATH_UNAVAILABLE = 'hryvinskyi_mega_menu/catalog/unavailable';
    public const XML_PATH_EMPTY = 'hryvinskyi_mega_menu/catalog/empty';

    /**
     * Whether a category's own "Include in Menu" keeps it out of category groups
     *
     * @return bool
     */
    public function respectsIncludeInMenu(): bool;

    /**
     * Whether an item that links to a category or a CMS page that is disabled or not in the store view is left out
     *
     * @return bool
     */
    public function leavesOutUnavailable(): bool;

    /**
     * Whether an item or a link that leads to a category with nothing to buy, in it or below it, is left out
     *
     * @return bool
     */
    public function leavesOutEmpty(): bool;
}
