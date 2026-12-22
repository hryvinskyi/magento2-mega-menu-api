<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Click;

/**
 * Versions represented by recorded clicks, including versions since removed.
 *
 * @api
 */
interface ClickVersionHistoryInterface
{
    /**
     * List each distinct day, screen size and version in ascending order.
     *
     * @param int $menuId
     * @param int $storeId
     * @param string $from Inclusive local day, Y-m-d
     * @param string $to Inclusive local day, Y-m-d
     * @return list<array{day:string,phone:bool,version:int}>
     */
    public function byDay(int $menuId, int $storeId, string $from, string $to): array;
}
