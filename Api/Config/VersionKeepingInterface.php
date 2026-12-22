<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Config;

/**
 * How many published versions of a menu the shop keeps, the one in effect counted among them
 *
 * @api
 */
interface VersionKeepingInterface
{
    public const XML_PATH_KEEP_VERSIONS = 'hryvinskyi_mega_menu/versions/keep';

    /**
     * Get how many published versions of a menu are kept, the one in effect counted among them
     *
     * @return int 0 keeps all
     */
    public function getKeptVersions(): int;
}
