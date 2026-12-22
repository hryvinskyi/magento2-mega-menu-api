<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Storefront;

/**
 * The font and the measures a theme family's storefront draws the menu's bar with
 *
 * Enough to work out, without the storefront, how wide a bar of given titles is: each title is measured in the font
 * at the bar's size and weight, with its letter-spacing after every character, and the marks, badges and gaps around
 * it are added. Every value is the one the family's style sheets and theme set; widths and sizes are in CSS pixels,
 * letter-spacings in ems of the text they space. The room a bar has at a width is the smaller of that width and the
 * largest width, less the side room.
 *
 * @api
 */
interface BarTypeInterface
{
    /**
     * Get the font family the bar is drawn in, as CSS names it
     *
     * @return string Such as `'Open Sans', Arial, sans-serif`
     */
    public function getFontFamily(): string;

    /**
     * Get the file of the theme that holds the bar's font at the bar's weight
     *
     * @return string A path in the theme's static files, such as `fonts/name/name-600.woff2`; empty when the bar is
     *     drawn in fonts of the visitor's own system
     */
    public function getFontFile(): string;

    /**
     * Get the weight of the bar's titles
     *
     * @return int From 1 to 1000
     */
    public function getWeight(): int;

    /**
     * Get the size of a title typed as it is
     *
     * @return float
     */
    public function getSize(): float;

    /**
     * Get the size of a title in a menu whose Design writes the bar in capitals
     *
     * @return float
     */
    public function getCapsSize(): float;

    /**
     * Get the letter-spacing of a title typed as it is
     *
     * @return float In ems
     */
    public function getLetterSpacing(): float;

    /**
     * Get the letter-spacing of a title in capitals
     *
     * @return float In ems
     */
    public function getCapsLetterSpacing(): float;

    /**
     * Get the space between two entries of the bar
     *
     * @return float
     */
    public function getGap(): float;

    /**
     * Get what a submenu that opens on hover adds beside its entry's title: the control that opens it, with the
     * space before it
     *
     * @return float
     */
    public function getToggleWidth(): float;

    /**
     * Get the mark after the title of an entry whose submenu opens on a click
     *
     * @return string Measured in the bar's font; empty when there is none
     */
    public function getOpenMark(): string;

    /**
     * Get the space before the mark of an entry whose submenu opens on a click
     *
     * @return float
     */
    public function getOpenMarkGap(): float;

    /**
     * Get the mark after the title of a link to another site
     *
     * @return string Measured in the bar's font; empty when there is none
     */
    public function getOutsideMark(): string;

    /**
     * Get the space before the mark of a link to another site
     *
     * @return float
     */
    public function getOutsideMarkGap(): float;

    /**
     * Get what a badge adds besides its text: the space before it and its padding on both sides
     *
     * @return float
     */
    public function getBadgeBase(): float;

    /**
     * Get the size of a badge's text, drawn in the bar's font
     *
     * @return float
     */
    public function getBadgeSize(): float;

    /**
     * Get the weight of a badge's text
     *
     * @return int From 1 to 1000
     */
    public function getBadgeWeight(): int;

    /**
     * Get the letter-spacing of a badge's text
     *
     * @return float In ems
     */
    public function getBadgeLetterSpacing(): float;

    /**
     * Get the largest width the bar takes, however wide the page is
     *
     * @return float
     */
    public function getMaxWidth(): float;

    /**
     * Get the width at the bar's sides that its entries never take: its own padding and the theme's around it
     *
     * @return float
     */
    public function getSideRoom(): float;
}
