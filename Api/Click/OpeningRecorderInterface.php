<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Click;

/**
 * Counts how often visitors open the submenus of the bar, after the caller has checked consent.
 *
 * @api
 */
interface OpeningRecorderInterface
{
    /**
     * Add the openings one page view reports to the totals of the store view's day.
     *
     * Keys without a written bar entry that has a submenu are left out, the others are still counted. The numbers
     * come from a browser, so one entry adds at most 20 of each. An opening that ended in a click may arrive after
     * the opening itself, with none opened.
     *
     * @param int $menuId
     * @param int $storeId
     * @param string $revision Full revision of the written head
     * @param array<int|string,array{opens:int,followed:int}> $openings Bar entry key => how often its submenu
     *     opened, and how many of these openings ended in a click inside
     * @param bool $phone
     * @return bool True when at least one bar entry was counted
     */
    public function record(int $menuId, int $storeId, string $revision, array $openings, bool $phone): bool;
}
