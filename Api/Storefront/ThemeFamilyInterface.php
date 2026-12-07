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
 * A family of themes that share breakpoints and a way of running scripts
 *
 * An extension point: a storefront module contributes a family to the pool of theme families. Its breakpoints are
 * the names a menu's widths and "not shown on" are stored under, inside the family's breakpoint set.
 *
 * @api
 */
interface ThemeFamilyInterface
{
    /**
     * Get the family's code, which is also the name of its breakpoint set
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the family's name as an admin reads it, translated
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Whether a theme belongs to the family
     *
     * @param ThemeInterface $theme
     * @return bool
     */
    public function matches(ThemeInterface $theme): bool;

    /**
     * Get the family's breakpoints
     *
     * @return array<string, int> Breakpoint name → smallest width in pixels, ascending
     */
    public function getBreakpoints(): array;

    /**
     * Get the breakpoint from which the menu is a bar unless a menu says otherwise
     *
     * @return string A breakpoint name of the family
     */
    public function getBarFrom(): string;

    /**
     * Get the code of the script adapter the family's themes use
     *
     * @return string
     */
    public function getDefaultAdapter(): string;
}
