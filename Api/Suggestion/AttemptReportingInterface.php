<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Suggestion;

/**
 * Optional capability of a suggestion provider.
 *
 * @api
 */
interface AttemptReportingInterface
{
    /**
     * Whether the last propose() on this instance sent any model requests, even if it failed.
     *
     * False before the first call and reset at the start of each call.
     *
     * @return bool
     */
    public function attempted(): bool;
}
