<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Reference;

/**
 * The categories and the CMS pages of one store view, in the order a screen lists them
 *
 * @api
 */
interface CatalogueInterface
{
    /**
     * Get the categories below the store view's root category, each followed by those below it
     *
     * Categories that stand under one category come in the catalogue's own order.
     *
     * @return list<CatalogueCategoryInterface>
     */
    public function getCategories(): array;

    /**
     * Get the CMS pages the store view could show, by identifier
     *
     * @return list<CataloguePageInterface>
     */
    public function getPages(): array;
}
