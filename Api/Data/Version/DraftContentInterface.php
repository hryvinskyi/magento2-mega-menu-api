<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Version;

use Hryvinskyi\MegaMenuApi\Api\Data\Menu\MenuPlacementInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\MenuDesignInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;

/**
 * What one save of a menu's draft stores: the tree and the Design, and the placement when the save carries one
 *
 * @api
 */
interface DraftContentInterface
{
    /**
     * Get the tree the draft is to hold
     *
     * @return TreeInterface
     */
    public function getTree(): TreeInterface;

    /**
     * Get the Design the draft is to hold
     *
     * @return MenuDesignInterface
     */
    public function getDesign(): MenuDesignInterface;

    /**
     * Get the placement the save carries
     *
     * @return MenuPlacementInterface|null Null when the save leaves the draft's placement as it is
     */
    public function getPlacement(): ?MenuPlacementInterface;
}
