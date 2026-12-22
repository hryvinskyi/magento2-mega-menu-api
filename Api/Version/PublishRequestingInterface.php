<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Version;

use Hryvinskyi\MegaMenuApi\Api\Exception\NothingToPublishException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Asks for a menu's draft to be published, and takes that back
 *
 * Asking publishes nothing and changes nothing a visitor sees: it leaves a note on the draft for those who may
 * publish. Who may ask is the caller's to check.
 *
 * @api
 */
interface PublishRequestingInterface
{
    /**
     * Ask for a menu's draft to be published
     *
     * @param int $menuId
     * @param string $actor Who asks: an admin's user name
     * @return bool Whether the request was left now; false when one stands already, which is left as it is
     * @throws NothingToPublishException When the draft does not differ from what is live
     * @throws NoSuchEntityException When no menu has the id
     */
    public function ask(int $menuId, string $actor): bool;

    /**
     * Take a request back, as the one who made it
     *
     * @param int $menuId
     * @param string $actor
     * @return bool Whether it was taken back; false when none stands, or someone else made it
     * @throws NoSuchEntityException When no menu has the id
     */
    public function takeBack(int $menuId, string $actor): bool;
}
