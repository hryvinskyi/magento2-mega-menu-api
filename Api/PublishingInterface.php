<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\VersionInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\NothingToPublishException;

/**
 * Makes a menu's draft live as its next regular version
 *
 * The menu is placed where its draft places it: a menu for the header takes the header of every store view it then
 * serves and gives back the header of every store view it no longer serves. A menu never published is published
 * even when its draft is empty. A publish of the menu set for a later time, still waiting, is taken away: this one
 * takes its place.
 *
 * @api
 */
interface PublishingInterface
{
    /**
     * Publish a menu's draft
     *
     * @param int $menuId
     * @param string $actor Who publishes it: an admin's user name, or `console`
     * @param string $note A note kept with the version; '' for none
     * @return VersionInterface The new regular version
     * @throws NothingToPublishException When neither the draft's tree nor its Design differs from the regular version
     *     in effect, and the draft places the menu where it is now
     */
    public function publish(int $menuId, string $actor, string $note = ''): VersionInterface;
}
