<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Editing;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\NewPartInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\InvalidTreeException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * The links a category group of a menu's draft becomes when it is cut loose from the catalogue
 *
 * A group follows the catalogue: a category added below its own appears in the menu by itself. Turned into links,
 * the same menu holds one link per subcategory the group prints at that moment and follows the catalogue no more.
 *
 * Which subcategories those are is one store view's answer, so the store view is named. What the links hold is not:
 * each one keeps a reference to its category and the title and badge the group typed for it, never a name or an
 * address read in that store view, so a menu serving several store views still prints each one's own catalogue
 * names.
 *
 * Nothing is stored here: the links are worked out and handed back, and the menu changes only when the draft that
 * holds them is saved.
 *
 * @api
 */
interface CategoryGroupConversionInterface
{
    /**
     * Get the links a category group of a menu's draft becomes
     *
     * @param int $menuId
     * @param string $partId the identifier of the group in the draft's tree
     * @param int $storeId the store view whose catalogue decides which subcategories the group prints
     * @return NewPartInterface A block of links holding one link per subcategory the group prints
     * @throws NoSuchEntityException When the menu has no draft, or its draft holds no category group of that
     *     identifier
     * @throws InvalidTreeException When the group does not stand in a column, where alone a block of links may
     *     stand
     */
    public function linksOf(int $menuId, string $partId, int $storeId): NewPartInterface;
}
