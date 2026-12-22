<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Version;

use Hryvinskyi\MegaMenuApi\Api\Data\Menu\MenuPlacementInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\MenuDesignInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Version\DraftContentInterface;

/**
 * Builds what a save of a draft stores
 *
 * @api
 */
interface DraftContentFactoryInterface
{
    /**
     * @param TreeInterface $tree
     * @param MenuDesignInterface $design
     * @param MenuPlacementInterface|null $placement Null to leave the draft's placement as it is
     * @return DraftContentInterface
     */
    public function create(
        TreeInterface $tree,
        MenuDesignInterface $design,
        ?MenuPlacementInterface $placement = null
    ): DraftContentInterface;
}
