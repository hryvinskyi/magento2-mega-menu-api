<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Version;

use Hryvinskyi\MegaMenuApi\Api\Data\VersionInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\StaleDraftException;

/**
 * Schedules a draft with a revision check under the menu lock.
 *
 * @api
 */
interface ReviewedPublishingScheduleInterface extends PublishingScheduleInterface
{
    /**
     * @inheritDoc
     *
     * @param int $menuId
     * @param \DateTimeImmutable $at
     * @param string $actor
     * @param string $note
     * @param int|null $revision The reviewed draft revision, or null to schedule the current draft
     * @return VersionInterface
     * @throws StaleDraftException When the revision differs, leaving any pending publication intact
     */
    public function publishAt(
        int $menuId,
        \DateTimeImmutable $at,
        string $actor,
        string $note = '',
        ?int $revision = null
    ): VersionInterface;
}
