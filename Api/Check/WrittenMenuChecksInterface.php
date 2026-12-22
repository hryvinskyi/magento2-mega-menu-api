<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Check;

use Hryvinskyi\MegaMenuApi\Api\Data\Check\FindingInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenMenuInterface;

/**
 * Runs every check the shop has of a written menu
 *
 * The runner of a draft's checks (`MenuChecksInterface`) writes the kept draft and ends with these. A screen that has
 * written a menu for a reason of its own hands it here, and nothing is written again.
 *
 * @api
 */
interface WrittenMenuChecksInterface
{
    /**
     * Run every check over one menu
     *
     * @param list<WrittenMenuInterface> $menus The same menu as each store view shows it
     * @return list<FindingInterface> The findings of each check in turn, in the order the checks are pooled
     */
    public function run(array $menus): array;
}
