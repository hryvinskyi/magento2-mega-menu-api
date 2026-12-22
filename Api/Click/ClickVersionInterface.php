<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Click;

/**
 * Attributes a written revision independently of whether local counts are kept.
 *
 * @api
 */
interface ClickVersionInterface
{
    /**
     * Get the current written winner without recording a navigation.
     *
     * @param int $menuId
     * @param int $storeId
     * @param string $revision Full written revision
     * @return int|null Null when the revision is absent, stale or awaiting a scheduled write
     */
    public function current(int $menuId, int $storeId, string $revision): ?int;
}
