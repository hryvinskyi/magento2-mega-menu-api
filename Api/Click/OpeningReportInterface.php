<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Click;

/**
 * Retained openings of the bar's submenus, including entries no longer shown. An empty store list selects nothing.
 *
 * @api
 */
interface OpeningReportInterface
{
    /**
     * Sum versions for each bar entry, screen and store day. Only days with something counted are returned.
     *
     * An opening and the click that ended it can arrive on two days, so a day may hold more followed than opens.
     *
     * @param int $menuId
     * @param list<int> $storeIds
     * @param string $from Inclusive local day, Y-m-d
     * @param string $to Inclusive local day, Y-m-d
     * @return list<array{day:string,storeId:int,top:string,phone:bool,opens:int,followed:int}>
     */
    public function daily(int $menuId, array $storeIds, string $from, string $to): array;

    /**
     * Earliest retained day with an opening, or null when none was counted.
     *
     * @param int $menuId
     * @param list<int> $storeIds
     * @return string|null
     */
    public function since(int $menuId, array $storeIds): ?string;
}
