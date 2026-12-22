<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Visit\VisitInterface;

/**
 * Creates the visit display rules are asked about
 *
 * @api
 */
interface VisitFactoryInterface
{
    /**
     * Create the visit of a particular page
     *
     * @param int $storeId
     * @param int $customerGroupId
     * @param string $pageType A code the page types know; '' when it is none of them
     * @param int|null $categoryId The category whose page is viewed; null on any other page
     * @param string|null $cmsPage The identifier of the CMS page viewed; null on any other page
     * @param string|null $date The day of the visit in the store's calendar, `Y-m-d`; null for the store's today
     * @return VisitInterface
     */
    public function forPage(
        int $storeId,
        int $customerGroupId,
        string $pageType,
        ?int $categoryId,
        ?string $cmsPage,
        ?string $date = null
    ): VisitInterface;

    /**
     * Create a visit of no particular page, for a menu written once for every page
     *
     * @param int $storeId
     * @param int $customerGroupId
     * @param string|null $date The day of the visit in the store's calendar, `Y-m-d`; null for the store's today
     * @return VisitInterface
     */
    public function forNoPage(int $storeId, int $customerGroupId, ?string $date = null): VisitInterface;
}
