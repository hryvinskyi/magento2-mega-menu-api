<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Visit\VariantInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Visit\VisitInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenHeadInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenMenuInterface;

/**
 * Applies the display rules of a written menu to a visit
 *
 * A part whose rule fails is not written at all, with everything inside it.
 *
 * @api
 */
interface MenuForVisitInterface
{
    /**
     * Work out the variant of a visit from the rules of a menu's head
     *
     * @param WrittenHeadInterface $head
     * @param VisitInterface $visit
     * @return VariantInterface
     */
    public function variantOf(WrittenHeadInterface $head, VisitInterface $visit): VariantInterface;

    /**
     * Prepare a menu for a variant
     *
     * @param WrittenMenuInterface $menu
     * @param VariantInterface $variant
     * @return WrittenMenuInterface The menu without what the variant hides, and without what that leaves empty
     */
    public function prepare(WrittenMenuInterface $menu, VariantInterface $variant): WrittenMenuInterface;
}
