<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Click;

/**
 * Versions represented in click totals. A counted version may have since been removed.
 *
 * @api
 */
interface ClickVersionsInterface
{
    /**
     * Find the versions counted for this period and screen size.
     *
     * @param int $menuId
     * @param list<int> $storeIds
     * @param string $from Inclusive local day, Y-m-d
     * @param string $to Inclusive local day, Y-m-d
     * @param bool|null $phone Null selects both screen sizes
     * @return list<int> Distinct version IDs in ascending order
     */
    public function ids(int $menuId, array $storeIds, string $from, string $to, ?bool $phone = null): array;
}
