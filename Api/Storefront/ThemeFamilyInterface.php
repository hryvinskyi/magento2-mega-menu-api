<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Storefront;

use Hryvinskyi\MegaMenuApi\Api\Data\Storefront\BarTypeInterface;
use Magento\Framework\View\Design\ThemeInterface;

/**
 * A family of themes that share breakpoints and a way of running scripts
 *
 * An extension point: a storefront module contributes a family to the pool of theme families. Its breakpoints are
 * the names a menu's widths and "not shown on" are stored under, inside the family's breakpoint set. Besides them,
 * every breakpoint set has the screen of phones, below the width the menu becomes a bar at.
 *
 * @api
 */
interface ThemeFamilyInterface
{
    /**
     * The screen below the width a menu becomes a bar at, where it is a drawer: a part's "not shown on" may name it
     * in every breakpoint set, so no family names a breakpoint so
     */
    public const PHONE_SCREEN = 'phone';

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
     * A theme of the family may give a name another width of its own (ThemeBreakpointsInterface).
     *
     * @return array<string, int> Breakpoint name → smallest width in pixels, ascending; never the phone screen's name
     */
    public function getBreakpoints(): array;

    /**
     * Get the breakpoint from which the menu is a bar unless a menu says otherwise
     *
     * @return string A breakpoint name of the family
     */
    public function getBarFrom(): string;

    /**
     * Say which breakpoints some store views have and where the menu becomes a bar there, in the family's own words
     *
     * @param string $storeViews The names of the store views, already joined into one list
     * @param string $breakpoints Their breakpoints with their widths, already joined into one list
     * @return string One sentence, translated
     */
    public function describeBreakpoints(string $storeViews, string $breakpoints): string;

    /**
     * Get the code of the script adapter the family's themes use
     *
     * @return string
     */
    public function getDefaultAdapter(): string;

    /**
     * Get the colours the family's themes draw a menu with when its Design and its parts set none
     *
     * A screen that draws a sample of the menu, or measures the contrast of a colour against what is behind it,
     * reads them here.
     *
     * @return array{ink: string, bar: string, panel: string, soft: string, accent: string} Each `#rrggbb` in small
     *     letters: the text, the bar's background, a panel's background, a heading's softer text, and the accent
     */
    public function getColours(): array;

    /**
     * Get the font and the measures the family's storefront draws the menu's bar with
     *
     * A screen that works out whether a bar fits on one line reads them here.
     *
     * @return BarTypeInterface
     */
    public function getBarType(): BarTypeInterface;
}
