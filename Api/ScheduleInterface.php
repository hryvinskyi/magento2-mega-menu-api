<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\SwitchInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\VersionInterface;

/**
 * Which version of a menu is live at an instant, and when that changes
 *
 * The live version at an instant is the campaign that started latest among those running, otherwise the regular
 * version in effect; nothing is live before the first regular version. Instants are in UTC, `Y-m-d H:i:s`.
 *
 * @api
 */
interface ScheduleInterface
{
    /**
     * Get the version of a menu that is live at an instant
     *
     * @param int $menuId
     * @param string $instant
     * @return VersionInterface|null Null when nothing is live
     */
    public function liveAt(int $menuId, string $instant): ?VersionInterface;

    /**
     * Get the tree of a menu that is live at an instant
     *
     * @param int $menuId
     * @param string $instant
     * @return TreeInterface|null The regular tree in effect with the live campaign's changes laid over it; null
     *         when the menu was never published
     */
    public function liveTreeAt(int $menuId, string $instant): ?TreeInterface;

    /**
     * Get the earliest instant after the given one at which what is live of a menu changes
     *
     * @param int $menuId
     * @param string $instant
     * @return string|null Null when nothing is scheduled to change
     */
    public function nextSwitchAfter(int $menuId, string $instant): ?string;

    /**
     * Get the switches after an instant, across all menus
     *
     * @param string $instant
     * @param int $limit The most switches to return
     * @return list<SwitchInterface> Soonest first
     */
    public function upcoming(string $instant, int $limit = 10): array;
}
