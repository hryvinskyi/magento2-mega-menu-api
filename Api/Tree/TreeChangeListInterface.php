<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Tree;

use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeChangeInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;

/**
 * Lists the changes that lead from one tree to another, each with its part, its place and its fields
 *
 * The changes are data: the stored values, never words. The parts are the ones `TreeDiffInterface` names, a part
 * added or removed with everything inside it being one change.
 *
 * @api
 */
interface TreeChangeListInterface
{
    /**
     * List the changes between two trees
     *
     * @param TreeInterface $from
     * @param TreeInterface $to
     * @return list<TreeChangeInterface> Added parts, then removed, moved and changed ones; empty when the trees are
     *     the same. Within each kind, in the order of the second tree, and removed parts in the order of the first
     */
    public function between(TreeInterface $from, TreeInterface $to): array;
}
