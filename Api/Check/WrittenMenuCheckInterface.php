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
 * One check of a menu as its store views show it: what only the written menu holds, such as the panels it opens, the
 * products its blocks name and the pictures made for it
 *
 * Writing a menu costs a page of the storefront for each store view. It is therefore written once for a run, and every
 * check of the pool reads those same menus: a check never writes one itself. A module adds a check by adding it to the
 * pool of the runner of these checks in its di.xml; the runner names none of them.
 *
 * @api
 */
interface WrittenMenuCheckInterface
{
    /**
     * Check a menu
     *
     * @param list<WrittenMenuInterface> $menus The same menu as each store view shows it; none when there is no draft
     *                                          to write
     * @return list<FindingInterface> One finding of tone "ok" at least when nothing is wrong
     */
    public function findingsIn(array $menus): array;
}
