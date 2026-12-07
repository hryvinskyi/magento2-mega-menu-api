<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenHeadInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenMenuInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Hands a page the written menus it prints
 *
 * A page reads the head first, which is enough to choose a cached copy, and the menu itself only when it prints it.
 * Neither asks the catalogue anything.
 *
 * @api
 */
interface WrittenMenuProviderInterface
{
    /**
     * Get the head of the menu the header of a store view shows
     *
     * A menu that should be written for that store view and is not is written first.
     *
     * @param int $storeId
     * @return WrittenHeadInterface|null Null when the header shows no menu
     */
    public function headOfHeader(int $storeId): ?WrittenHeadInterface;

    /**
     * Get the head of a menu by its identifier
     *
     * @param string $code
     * @param int $storeId
     * @return WrittenHeadInterface|null Null when no menu has the identifier or it was never published
     */
    public function headOfCode(string $code, int $storeId): ?WrittenHeadInterface;

    /**
     * Get the head of a menu by its identifier, only when the menu is already written for the store view
     *
     * Unlike headOfCode(), it never writes a menu and never purges a cache: a live menu that has no written menu for
     * the store view is answered as none. For a request whose address anyone can choose.
     *
     * @param string $code
     * @param int $storeId
     * @return WrittenHeadInterface|null Null when no menu with the identifier is written for the store view
     */
    public function writtenHeadOfCode(string $code, int $storeId): ?WrittenHeadInterface;

    /**
     * Get the written menu a head belongs to
     *
     * @param WrittenHeadInterface $head
     * @return WrittenMenuInterface
     * @throws NoSuchEntityException When the written menu was removed after its head was read
     */
    public function menuOf(WrittenHeadInterface $head): WrittenMenuInterface;
}
