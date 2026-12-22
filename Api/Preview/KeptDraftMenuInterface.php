<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Preview;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenMenuInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * The whole menu of a kept draft, as a store view would show it
 *
 * The kept-draft twin of DraftMenuInterface: the same write the saved draft goes through, over the tree and the
 * Design a screen kept for the preview (KeptDraftsInterface) instead of the saved ones. A render of the draft on the
 * screen, and a check of it, depend on this contract and never on how the engine writes a menu.
 *
 * Nothing is stored and no cached page is thrown away.
 *
 * @api
 */
interface KeptDraftMenuInterface
{
    /**
     * Get the menu of a kept draft for a store view
     *
     * @param string $token The token the draft was kept under
     * @param int $menuId
     * @param int $storeId
     * @return WrittenMenuInterface|null Null when the token is unknown, has expired or was kept for another menu
     * @throws NoSuchEntityException When the menu no longer exists
     * @throws \JsonException When a text of the menu cannot be encoded
     */
    public function menuOf(string $token, int $menuId, int $storeId): ?WrittenMenuInterface;

    /**
     * Get the menu of a kept draft as the person editing it works on it
     *
     * The same menu with what no store view shows: the columns that hold no block yet, and in the place of each block
     * with nothing to show one of the kind `WrittenBlockInterface::NOTHING`.
     *
     * @param string $token The token the draft was kept under
     * @param int $menuId
     * @param int $storeId
     * @return WrittenMenuInterface|null Null when the token is unknown, has expired or was kept for another menu
     * @throws NoSuchEntityException When the menu no longer exists
     * @throws \JsonException When a text of the menu cannot be encoded
     */
    public function editedMenuOf(string $token, int $menuId, int $storeId): ?WrittenMenuInterface;
}
