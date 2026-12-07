<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenEntryInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * The bar of a menu's draft, as a store view would show it
 *
 * The top level alone: its entries with their titles, links and badges, and nothing of what opens under them. A list
 * of menus that shows only the bar costs what it shows — none of the categories, products, best sellers or filter
 * values the panels under the bar would ask the shop for. Nothing is stored and no cached page is thrown away.
 *
 * @api
 */
interface DraftBarInterface
{
    /**
     * Get the entries of the bar of a menu's draft for a store view
     *
     * @param int $menuId
     * @param int $storeId
     * @return list<WrittenEntryInterface>
     * @throws NoSuchEntityException When the menu does not exist or has no draft
     * @throws \JsonException When a text of the menu cannot be encoded
     */
    public function barOf(int $menuId, int $storeId): array;
}
