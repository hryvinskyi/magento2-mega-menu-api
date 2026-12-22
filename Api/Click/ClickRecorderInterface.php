<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Click;

/**
 * Records a single navigation after the caller has checked consent.
 *
 * @api
 */
interface ClickRecorderInterface
{
    /**
     * Return true only when the current written destination gained one click.
     *
     * @param int $menuId
     * @param int $storeId
     * @param string $revision Full revision of the written head
     * @param string $top Written bar entry key
     * @param string $link Destination key from ClickLinksInterface
     * @param bool $phone
     * @return bool
     */
    public function record(
        int $menuId,
        int $storeId,
        string $revision,
        string $top,
        string $link,
        bool $phone
    ): bool;
}
