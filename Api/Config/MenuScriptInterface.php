<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Config;

/**
 * How the menu behaves in the browser: the script adapter it is driven by, and how long the pointer rests on an
 * item before its submenu opens
 *
 * @api
 */
interface MenuScriptInterface
{
    public const XML_PATH_ADAPTER = 'hryvinskyi_mega_menu/general/adapter';
    public const XML_PATH_HOVER_DELAY = 'hryvinskyi_mega_menu/loading/hover_delay';

    /**
     * Get the script adapter the settings name for a store view
     *
     * @param int $storeId
     * @return string `auto` for what the theme uses, otherwise a script adapter's code
     */
    public function getAdapter(int $storeId): string;

    /**
     * Get how long the pointer rests on an item before its submenu opens, in a store view
     *
     * @param int $storeId
     * @return int Milliseconds, 0 to 1000
     */
    public function getHoverDelay(int $storeId): int;
}
