<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Reference;

/**
 * One category of the catalogue as one store view names it
 *
 * @api
 */
interface CatalogueCategoryInterface
{
    /**
     * Get the category's ID, the one a reference to it holds
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Get the ID of the category it stands under
     *
     * @return int The store view's root category for a category at the top of the catalogue
     */
    public function getParentId(): int;

    /**
     * Get how deep below the store view's root category it stands
     *
     * @return int 1 for a category at the top of the catalogue, one more for each category above it
     */
    public function getLevel(): int;

    /**
     * Get its name in the store view
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Whether the store view gives it a name of its own rather than the one every store view shares
     *
     * @return bool
     */
    public function hasOwnName(): bool;

    /**
     * Get the address the store view serves its page at
     *
     * @return string
     */
    public function getUrl(): string;

    /**
     * Get the number of products its page lists in the store view
     *
     * @return int
     */
    public function getProductCount(): int;

    /**
     * Whether it is switched on in the store view
     *
     * @return bool
     */
    public function isActive(): bool;
}
