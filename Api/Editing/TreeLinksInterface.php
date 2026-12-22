<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Editing;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\LinkedThingInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;

/**
 * The references of the trees of particular versions, as named in one store view
 *
 * @api
 */
interface TreeLinksInterface
{
    /**
     * @return list<LinkedThingInterface> Each named reference once, in order of first use
     */
    public function inTree(TreeInterface $tree, int $storeId): array;

    /**
     * Get what several trees link to together, for a screen that sets versions side by side
     *
     * @param list<TreeInterface> $trees
     * @param int $storeId
     * @return list<LinkedThingInterface> Each named reference once, in order of first use
     */
    public function inTrees(array $trees, int $storeId): array;
}
