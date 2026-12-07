<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data;

/**
 * A moment at which what is live of a menu changes
 *
 * @api
 */
interface SwitchInterface
{
    /**
     * Get the id of the menu whose live version changes
     *
     * @return int
     */
    public function getMenuId(): int;

    /**
     * Get the instant of the switch, in UTC, `Y-m-d H:i:s`
     *
     * @return string
     */
    public function getAt(): string;

    /**
     * Get the version that takes over or hands back at that instant
     *
     * @return VersionInterface
     */
    public function getVersion(): VersionInterface;

    /**
     * Whether the version takes over at that instant
     *
     * @return bool True when the version takes over, false when it hands back
     */
    public function isStart(): bool;
}
