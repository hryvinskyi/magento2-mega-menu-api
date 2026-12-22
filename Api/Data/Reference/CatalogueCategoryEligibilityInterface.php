<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Reference;

/**
 * A category with the store view's selection rules for automatic links
 *
 * @api
 */
interface CatalogueCategoryEligibilityInterface extends CatalogueCategoryInterface
{
    /**
     * Whether this child of a tab source is active and has stock anywhere in its branch
     *
     * @return bool
     */
    public function isTabEligible(): bool;

    /**
     * Whether the shop's Include in Menu policy allows this category in a group, before activity and group rules
     *
     * @return bool
     */
    public function isIncluded(): bool;
}
