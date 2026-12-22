<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Preview;

/**
 * The visit a draft's render is shown as: what display rules are asked about in its place
 *
 * The render stays the store view's home page; only the visit the rules are asked about is this one. A category and
 * a CMS page are facts of their own, given whatever the page type: a rule about a fact the page does not have simply
 * does not hold. Nothing here is checked; the address that carries the visit refuses one no page view could be.
 *
 * @api
 */
interface PreviewVisitInterface
{
    /**
     * Get the customer group the visit is of
     *
     * @return int
     */
    public function getCustomerGroupId(): int;

    /**
     * Get the day of the visit in the store's calendar
     *
     * @return string `Y-m-d`
     */
    public function getDate(): string;

    /**
     * Get the type of the page the visit is of
     *
     * @return string A code the page types list; '' for no particular page
     */
    public function getPageType(): string;

    /**
     * Get the category whose page the visit is of
     *
     * @return int|null Null for none
     */
    public function getCategoryId(): ?int;

    /**
     * Get the identifier of the CMS page the visit is of
     *
     * @return string|null Null for none
     */
    public function getCmsPage(): ?string;
}
