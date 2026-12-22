<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Version;

/**
 * A request to publish a menu's draft, left by someone who may change the menu and may not publish it
 *
 * @api
 */
interface PublishRequestInterface
{
    /**
     * Get who asked: an admin's user name
     *
     * @return string
     */
    public function getAskedBy(): string;

    /**
     * Get the instant it was asked
     *
     * @return string In UTC, `Y-m-d H:i:s`
     */
    public function getAskedAt(): string;
}
