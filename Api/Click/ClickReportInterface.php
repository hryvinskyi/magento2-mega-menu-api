<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Click;

/**
 * Retained counts, including destinations no longer shown. An empty store list selects nothing.
 *
 * @api
 */
interface ClickReportInterface
{
    /**
     * Sum versions for each link, bar, screen and store day. Only days with clicks are returned.
     *
     * @param int $menuId
     * @param list<int> $storeIds
     * @param string $from Inclusive local day, Y-m-d
     * @param string $to Inclusive local day, Y-m-d
     * @return list<array{day:string,storeId:int,top:string,link:string,phone:bool,clicks:int}>
     */
    public function daily(int $menuId, array $storeIds, string $from, string $to): array;

    /**
     * Earliest retained day with a click, or null when none was counted.
     *
     * @param int $menuId
     * @param list<int> $storeIds
     * @return string|null
     */
    public function since(int $menuId, array $storeIds): ?string;
}
