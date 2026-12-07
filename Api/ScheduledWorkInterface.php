<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

/**
 * Whether the scheduled work of the engine runs
 *
 * While it does not, the written menus stay as they were: a campaign does not switch and the catalogue is not
 * followed.
 *
 * @api
 */
interface ScheduledWorkInterface
{
    /**
     * Get the instant the every-minute check last finished, in UTC, `Y-m-d H:i:s`
     *
     * @return string|null Null when it never ran
     */
    public function lastRunAt(): ?string;
}
