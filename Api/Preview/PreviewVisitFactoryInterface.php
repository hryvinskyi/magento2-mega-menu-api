<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Preview;

use Hryvinskyi\MegaMenuApi\Api\Data\Preview\PreviewVisitInterface;

/**
 * Creates the visit a draft's render is shown as
 *
 * Nothing is checked here: the address that carries the visit refuses one no page view could be.
 *
 * @api
 */
interface PreviewVisitFactoryInterface
{
    /**
     * @param int $customerGroupId
     * @param string $date The day in the store's calendar, `Y-m-d`
     * @param string $pageType A code the page types list; '' for no particular page
     * @param int|null $categoryId The category whose page the visit is of; null for none
     * @param string|null $cmsPage The identifier of the CMS page the visit is of; null for none
     * @return PreviewVisitInterface
     */
    public function create(
        int $customerGroupId,
        string $date,
        string $pageType,
        ?int $categoryId,
        ?string $cmsPage
    ): PreviewVisitInterface;
}
