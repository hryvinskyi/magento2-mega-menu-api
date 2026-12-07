<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Config;

/**
 * How many replaced regular versions of a menu the shop keeps
 *
 * @api
 */
interface VersionKeepingInterface
{
    public const XML_PATH_KEEP_VERSIONS = 'hryvinskyi_mega_menu/versions/keep';

    /**
     * Get how many replaced regular versions of a menu are kept
     *
     * @return int 0 keeps all
     */
    public function getKeptVersions(): int;
}
