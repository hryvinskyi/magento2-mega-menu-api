<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Version;

use Hryvinskyi\MegaMenuApi\Api\Data\VersionInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\PublishRefusedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Publishes a menu's draft at a set time
 *
 * The draft is stored at once as the menu's next regular version, going live at the time given: until then the
 * storefront is unchanged, and from then on it is the regular version in effect. Within one run of the every-minute
 * job after that time, the menu is placed where the draft placed it, the way a publish places it, and its store views
 * are written. A menu has at most one publish waiting for its time: a new one, now or later, takes its place.
 *
 * @api
 */
interface PublishingScheduleInterface
{
    /**
     * Publish a menu's draft at a set time
     *
     * @param int $menuId
     * @param \DateTimeImmutable $at When it goes live, in any zone; it is kept as its instant in UTC
     * @param string $actor Who publishes it: an admin's user name, or `console`
     * @param string $note A note kept with the version; '' for none
     * @return VersionInterface The regular version waiting for its time
     * @throws PublishRefusedException When the time is not after now (`time_not_ahead`), or the draft makes no change
     *     to the regular version in effect (`nothing_to_publish`); nothing is stored then
     * @throws NoSuchEntityException When no menu has that id
     */
    public function publishAt(int $menuId, \DateTimeImmutable $at, string $actor, string $note = ''): VersionInterface;

    /**
     * Take away the publish of a menu that waits for its time
     *
     * A menu with none is left as it is.
     *
     * @param int $menuId
     * @param string $actor Who cancels it: an admin's user name, or `console`
     * @return void
     * @throws NoSuchEntityException When no menu has that id
     */
    public function cancel(int $menuId, string $actor): void;

    /**
     * Get the publish of a menu that waits for its time
     *
     * @param int $menuId
     * @return VersionInterface|null The regular version not yet applied; null when none waits
     */
    public function pendingOf(int $menuId): ?VersionInterface;
}
