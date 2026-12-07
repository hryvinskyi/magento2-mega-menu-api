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
 * A menu for the header takes the header of every store view it serves. A menu never published is published even
 * when its draft is empty.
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
     * @throws NothingToPublishException When the draft does not differ from the regular version in effect
     */
    public function publish(int $menuId, string $actor, string $note = ''): VersionInterface;
}
