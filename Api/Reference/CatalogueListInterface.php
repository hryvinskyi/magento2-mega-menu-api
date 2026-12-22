<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Reference;

use Hryvinskyi\MegaMenuApi\Api\Data\Reference\CatalogueInterface;

/**
 * The categories and the CMS pages a menu may link to, as one store view names them, for a person to choose from
 *
 * A screen offers them without a search: every category below the store view's root category, switched on or off,
 * and every CMS page the store view could show. A category or a page that is switched off is listed and marked, so
 * a part that links to one can still be named.
 *
 * @api
 */
interface CatalogueListInterface
{
    /**
     * Get the categories and the CMS pages of a store view
     *
     * @param int $storeId
     * @return CatalogueInterface
     */
    public function of(int $storeId): CatalogueInterface;
}
