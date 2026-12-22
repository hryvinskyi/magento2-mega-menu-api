<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Product;

use Hryvinskyi\MegaMenuApi\Api\Data\Product\RightNowInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * The products a products block of a menu's draft would show today, for a screen that edits the block
 *
 * The block's source chooses them as it does when the menu is written for the store view, so what a person reads
 * changes with the catalogue as the menu does.
 *
 * @api
 */
interface ProductsRightNowInterface
{
    /**
     * Get the products a source chooses today from a category of a store view, best first
     *
     * @param int $menuId
     * @param int $storeId
     * @param string $source The code of a product source, as a products block names it
     * @param int|null $categoryId The category they come from; null for the whole catalogue of the store view
     * @param int $count The most products to choose
     * @return RightNowInterface No products and a refusal when the source cannot be asked
     * @throws NoSuchEntityException When the menu has no draft
     */
    public function of(int $menuId, int $storeId, string $source, ?int $categoryId, int $count): RightNowInterface;
}
