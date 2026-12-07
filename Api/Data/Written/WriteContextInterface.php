<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Written;

/**
 * The facts of one write of a menu, handed to whatever resolves a reference or writes a block
 *
 * @api
 */
interface WriteContextInterface
{
    /**
     * Get the store view the menu is written for
     *
     * @return int
     */
    public function getStoreId(): int;

    /**
     * Get the code of that store view
     *
     * @return string
     */
    public function getStoreCode(): string;

    /**
     * Get the website of that store view
     *
     * @return int
     */
    public function getWebsiteId(): int;

    /**
     * Get the category of the tab being written, inside a tabbed submenu
     *
     * @return int|null Null outside a tab
     */
    public function getTabCategoryId(): ?int;
}
