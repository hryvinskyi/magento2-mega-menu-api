<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Click;

/**
 * The policy applied to click collection in a store view, independent of any visitor.
 *
 * @api
 */
interface ClickConsentStatusInterface
{
    /**
     * Whether the store serves an active statistics consent check for clicks.
     *
     * @param int $storeId
     * @return bool
     */
    public function requiresConsent(int $storeId): bool;
}
