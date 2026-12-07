<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Tree\DifferenceInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;

/**
 * Works out what differs between two trees, part by part
 *
 * @api
 */
interface TreeDiffInterface
{
    /**
     * Work out the difference that leads from one tree to another
     *
     * @param TreeInterface $from
     * @param TreeInterface $to
     * @return DifferenceInterface
     */
    public function between(TreeInterface $from, TreeInterface $to): DifferenceInterface;
}
