<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Suggestion;

/**
 * Whether searches are counted at all
 *
 * @api
 */
interface SearchSwitchInterface
{
    /**
     * Whether the searches of a store view are counted
     *
     * @param int $storeId
     * @return bool
     */
    public function isOn(int $storeId): bool;
}
