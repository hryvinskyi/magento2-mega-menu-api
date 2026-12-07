<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\MenuInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Reads the menus of the shop
 *
 * Reads only: a menu is created, changed and deleted through the menu management contract.
 *
 * @api
 */
interface MenuRepositoryInterface
{
    /**
     * Get a menu by its id
     *
     * @param int $menuId
     * @return MenuInterface
     * @throws NoSuchEntityException When no menu has that id
     */
    public function get(int $menuId): MenuInterface;

    /**
     * Get a menu by its identifier
     *
     * @param string $code
     * @return MenuInterface
     * @throws NoSuchEntityException When no menu has that identifier
     */
    public function getByCode(string $code): MenuInterface;

    /**
     * Get every menu
     *
     * @return list<MenuInterface> Ordered by name
     */
    public function getList(): array;
}
