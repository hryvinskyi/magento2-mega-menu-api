<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Config;

/**
 * Whether the mega menu takes the place of the theme's own menu
 *
 * @api
 */
interface MenuSwitchInterface
{
    public const XML_PATH_ENABLED = 'hryvinskyi_mega_menu/general/enabled';

    /**
     * Whether the mega menu takes the place of the theme's own menu in a store view
     *
     * @param int $storeId
     * @return bool
     */
    public function isEnabled(int $storeId): bool;
}
