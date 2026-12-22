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

    /**
     * Whether a column without a block and a block with nothing to show are written too, for a person editing the menu
     *
     * No visitor is shown either, so a write for the storefront answers false.
     *
     * @return bool
     */
    public function keepsEmptyParts(): bool;
}
