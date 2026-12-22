<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Check;

use Hryvinskyi\MegaMenuApi\Api\Data\Check\CheckSubjectInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Check\FindingInterface;

/**
 * One check of a menu's draft, which says what it finds, and that all is well when it finds nothing
 *
 * A module adds a check by adding it to the pool of the checks runner in its di.xml; the runner names none of them.
 *
 * @api
 */
interface MenuCheckInterface
{
    /**
     * Get the code the check's findings carry, which a screen words them by
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Check a draft
     *
     * @param CheckSubjectInterface $subject
     * @return list<FindingInterface> One finding of tone "ok" at least when nothing is wrong
     */
    public function findings(CheckSubjectInterface $subject): array;
}
