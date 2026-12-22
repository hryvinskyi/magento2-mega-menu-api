<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Tree\ChangeInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;

/**
 * Lays a campaign's changes over a tree
 *
 * @api
 */
interface TreeChangesInterface
{
    /**
     * Apply changes to a tree, in order
     *
     * @param TreeInterface $tree
     * @param list<ChangeInterface> $changes A change that finds nothing in the tree to apply to, or that would leave
     *     a part where it cannot stand, is passed over
     * @return TreeInterface A new tree; the one given is left as it is
     */
    public function apply(TreeInterface $tree, array $changes): TreeInterface;
}
