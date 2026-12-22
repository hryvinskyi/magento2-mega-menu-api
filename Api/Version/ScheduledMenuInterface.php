<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Version;

use Hryvinskyi\MegaMenuApi\Api\Data\MenuInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\VersionInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenMenuInterface;

/**
 * A store view's menu at an instant, built in memory without applying a publish or replacing a written menu
 *
 * @api
 */
interface ScheduledMenuInterface
{
    /**
     * @param string $instant UTC, Y-m-d H:i:s
     * @return array{version: VersionInterface, menu: WrittenMenuInterface}|null
     *     The winning version and its menu before visit rules, or null when nothing is live
     */
    public function at(MenuInterface $menu, int $storeId, string $instant): ?array;
}
