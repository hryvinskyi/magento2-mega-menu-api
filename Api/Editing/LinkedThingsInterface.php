<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Editing;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\LinkedThingInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * The things of the shop a menu's draft links to, as a screen that edits the draft names them in one store view
 *
 * Every store view names its catalogue and its pages in its own words, so a screen reads them for each store view
 * the menu serves. The draft is read as it is stored, so a link typed and not saved is not among them.
 *
 * @api
 */
interface LinkedThingsInterface
{
    /**
     * Get every thing the draft of a menu links to that the store view has a name for, each once
     *
     * @param int $menuId
     * @param int $storeId
     * @return list<LinkedThingInterface> In the order the draft first links to them
     * @throws NoSuchEntityException When the menu has no draft
     */
    public function inDraft(int $menuId, int $storeId): array;
}
