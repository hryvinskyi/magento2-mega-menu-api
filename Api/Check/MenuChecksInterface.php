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
 * Runs every check the shop has over a menu's draft
 *
 * @api
 */
interface MenuChecksInterface
{
    /**
     * Run every check over one draft
     *
     * @param CheckSubjectInterface $subject
     * @return list<FindingInterface> The findings of each check in turn, in the order the checks are pooled
     */
    public function run(CheckSubjectInterface $subject): array;
}
