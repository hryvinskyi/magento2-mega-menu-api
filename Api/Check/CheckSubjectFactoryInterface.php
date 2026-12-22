<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Check;

use Hryvinskyi\MegaMenuApi\Api\Data\Check\CheckSubjectInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Version\DraftContentInterface;

/**
 * Creates what the checks of a menu look at; it creates one object from its arguments and computes nothing
 *
 * @api
 */
interface CheckSubjectFactoryInterface
{
    /**
     * Create a subject
     *
     * @param int $menuId
     * @param DraftContentInterface $content
     * @param list<int> $storeIds
     * @param string $draftToken The token the draft is kept under for the preview
     * @return CheckSubjectInterface
     */
    public function create(
        int $menuId,
        DraftContentInterface $content,
        array $storeIds,
        string $draftToken
    ): CheckSubjectInterface;
}
