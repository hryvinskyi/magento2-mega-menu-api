<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Editing;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\CategoryGroupEntryInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * A category group of a menu's draft as a screen that edits it reads it, for one store view
 *
 * The subcategories a group considers, the titles it prints and the rules that leave some of them out are all the
 * store view's: its catalogue names the categories, keeps some of them out of menus and says what can be bought in
 * each. A screen therefore reads a group for the store view it is looking at, and reads it again for another one.
 *
 * The draft is read as it is stored, so what a person has typed and not saved is not in it.
 *
 * @api
 */
interface CategoryGroupViewInterface
{
    /**
     * Get the subcategories a category group of a menu's draft considers, in the catalogue's order
     *
     * @param int $menuId
     * @param string $partId the identifier of the group in the draft's tree
     * @param int $storeId
     * @return list<CategoryGroupEntryInterface> Empty when the store view does not have the group's category
     * @throws NoSuchEntityException When the menu has no draft, or its draft holds no category group of that
     *     identifier
     */
    public function of(int $menuId, string $partId, int $storeId): array;
}
