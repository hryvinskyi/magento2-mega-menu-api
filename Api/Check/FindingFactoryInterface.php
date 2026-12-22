<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Check;

use Hryvinskyi\MegaMenuApi\Api\Data\Check\FindingInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Check\FindingTone;

/**
 * Creates the findings of a check; it creates one object from its arguments and computes nothing
 *
 * @api
 */
interface FindingFactoryInterface
{
    /**
     * Create a finding
     *
     * @param string $code The code of the check that makes the finding
     * @param FindingTone $tone
     * @param string|null $partId Null for a finding about the whole menu
     * @param int|null $storeId Null when it holds for every store view checked
     * @param array<string,string|int|bool|null> $facts
     * @return FindingInterface
     */
    public function create(
        string $code,
        FindingTone $tone,
        ?string $partId = null,
        ?int $storeId = null,
        array $facts = []
    ): FindingInterface;
}
