<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Click;

/**
 * Tells since when the menu's clicks are not counted for a store view.
 *
 * @api
 */
interface ClickSwitchInterface
{
    /**
     * Find when counting was switched off for a store view.
     *
     * The moment is the last write of the stored value that decides for the store view: its own, else its website's,
     * else the default one. It stays unknown when a file or the environment fixes the value, when no value is
     * stored, and when something was counted on a later day of the store view.
     *
     * @param int $storeId
     * @return \DateTimeImmutable|null In UTC; null while clicks are counted, or when the moment is unknown
     */
    public function offSince(int $storeId): ?\DateTimeImmutable;
}
