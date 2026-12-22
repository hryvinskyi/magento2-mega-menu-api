<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Version;

use Hryvinskyi\MegaMenuApi\Api\Data\Version\PublishRequestInterface;

/**
 * The request to publish that stands on a menu's draft
 *
 * A menu has at most one. It goes once there is nothing left to ask for: the draft is published, now or at a set
 * time, a save leaves the draft equal to what is live, a published version is put back in its place, or whoever
 * asked takes it back.
 *
 * @api
 */
interface PublishRequestsInterface
{
    /**
     * Get the request that stands on a menu's draft
     *
     * @param int $menuId
     * @return PublishRequestInterface|null Null when nobody asked
     */
    public function of(int $menuId): ?PublishRequestInterface;
}
