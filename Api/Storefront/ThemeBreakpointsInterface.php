<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Storefront;

use Magento\Framework\View\Design\ThemeInterface;

/**
 * The widths a theme's breakpoints have: the one place a breakpoint's width is read from
 *
 * A theme states its own in its `etc/view.xml`, which the platform reads together with those of the theme's parents:
 *
 *     <vars module="Hryvinskyi_MegaMenu">
 *         <var name="breakpoints">
 *             <var name="lg">1100px</var>
 *         </var>
 *     </vars>
 *
 * The names are the family's, because what a menu stores is stored under them; a theme changes what a name means and
 * adds none.
 *
 * @api
 */
interface ThemeBreakpointsInterface
{
    /**
     * Get the breakpoints of a theme
     *
     * A name the theme does not state, and one whose value is not a whole number of pixels, has the family's width.
     * Widths that together no longer rise in the family's order are not used at all.
     *
     * @param ThemeInterface $theme
     * @param ThemeFamilyInterface $family The family the theme belongs to, as it was registered
     * @return array<string, int> Every breakpoint name of the family → smallest width in pixels, ascending
     */
    public function of(ThemeInterface $theme, ThemeFamilyInterface $family): array;
}
