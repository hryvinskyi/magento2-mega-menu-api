<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenMenuInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * The whole menu of a menu's draft, as a store view would show it
 *
 * The bar with everything that opens under it, answered from the shop exactly as the live menu is: names,
 * addresses, the entries of category groups, filter values and figures. It costs what a page of the storefront
 * costs, so it is for a screen that shows one menu, not for a list of them — the bar alone is `DraftBarInterface`.
 *
 * Nothing is stored and no cached page is thrown away: a draft is the version nobody has published, and reading it
 * leaves the storefront exactly as it was.
 *
 * @api
 */
interface DraftMenuInterface
{
    /**
     * Get the menu of a menu's draft for a store view
     *
     * @param int $menuId
     * @param int $storeId
     * @return WrittenMenuInterface
     * @throws NoSuchEntityException When the menu does not exist or has no draft
     * @throws \JsonException When a text of the menu cannot be encoded
     */
    public function menuOf(int $menuId, int $storeId): WrittenMenuInterface;

    /**
     * Get the menu of a menu's draft as the person editing it works on it
     *
     * The same menu with what no store view shows: the columns that hold no block yet, and in the place of each block
     * with nothing to show one of the kind `WrittenBlockInterface::NOTHING`.
     *
     * @param int $menuId
     * @param int $storeId
     * @return WrittenMenuInterface
     * @throws NoSuchEntityException When the menu does not exist or has no draft
     * @throws \JsonException When a text of the menu cannot be encoded
     */
    public function editedMenuOf(int $menuId, int $storeId): WrittenMenuInterface;
}
