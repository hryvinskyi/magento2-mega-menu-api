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
 * Reads the written menu of a menu and a store view, and changes nothing
 *
 * For whoever looks at a menu without serving it: a live menu that has no written menu for the store view is
 * answered as none. Nothing is written for the storefront and no cached page is thrown away, however often it is
 * asked. A page that prints a menu to a visitor uses `WrittenMenuProviderInterface` instead, which writes a missing
 * one.
 *
 * @api
 */
interface WrittenMenuLookupInterface
{
    /**
     * Get the written menu stored for a menu and a store view
     *
     * @param int $menuId
     * @param int $storeId
     * @return WrittenMenuInterface|null Null when none is stored for the two
     * @throws NoSuchEntityException When the written menu was removed while it was read
     */
    public function writtenMenuOf(int $menuId, int $storeId): ?WrittenMenuInterface;
}
