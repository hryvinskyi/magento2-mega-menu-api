<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Config;

/**
 * Whether the shop writes what the menus do to the module's log
 *
 * @api
 */
interface MenuLoggingInterface
{
    public const XML_PATH_LOG = 'hryvinskyi_mega_menu/developer/log';

    /**
     * Whether publishing and switching are written to the module's log
     *
     * @return bool
     */
    public function isLogEnabled(): bool;
}
