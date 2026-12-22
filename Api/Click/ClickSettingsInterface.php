<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Click;

/**
 * The choices made for a store view, each as it is stored.
 *
 * @api
 */
interface ClickSettingsInterface
{
    /**
     * Whether to keep local totals.
     *
     * @param int $storeId
     * @return bool
     */
    public function enabled(int $storeId): bool;

    /**
     * Whether an installed consent provider must allow statistics.
     *
     * @param int $storeId
     * @return bool
     */
    public function consentRequired(int $storeId): bool;

    /**
     * Whether to send the navigation to the data layer too, which happens only while local totals are kept.
     *
     * @param int $storeId
     * @return bool
     */
    public function sendToLayer(int $storeId): bool;
}
