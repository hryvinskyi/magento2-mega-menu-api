<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Visit;

/**
 * A visit: what the server knows of a page view that display rules may ask about
 *
 * Holds nothing that identifies a visitor: a customer group, the store's date and what the page is.
 *
 * @api
 */
interface VisitInterface
{
    /**
     * Get the store view of the visit
     *
     * @return int
     */
    public function getStoreId(): int;

    /**
     * Get the visitor's customer group
     *
     * @return int
     */
    public function getCustomerGroupId(): int;

    /**
     * Get the date of the visit in the store's calendar, `Y-m-d`
     *
     * @return string
     */
    public function getDate(): string;

    /**
     * Whether the visit is of a particular page
     *
     * @return bool False when the menu is written for no particular page
     */
    public function hasPage(): bool;

    /**
     * Get the type of the page
     *
     * @return string A code the page types know; '' when it is none of them
     */
    public function getPageType(): string;

    /**
     * Get the category whose page is viewed
     *
     * @return int|null Null on any other page
     */
    public function getCategoryId(): ?int;

    /**
     * Get the identifier of the CMS page viewed
     *
     * @return string|null Null on any other page
     */
    public function getCmsPage(): ?string;
}
