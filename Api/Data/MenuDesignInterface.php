<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data;

/**
 * The choices made for a whole menu: how its bar looks, how its submenus open and how they load
 *
 * An empty text means "as the shop's settings say" wherever a getter allows it.
 *
 * @api
 */
interface MenuDesignInterface
{
    /**
     * A submenu opens when the visitor points at its item
     */
    public const TRIGGER_HOVER = 'hover';

    /**
     * A submenu opens when the visitor presses its item's title
     */
    public const TRIGGER_CLICK = 'click';

    /**
     * The submenus are written with the page
     */
    public const SUBMENUS_PAGE = 'page';

    /**
     * The page holds the bar, and the submenus are asked for when the visitor first heads for the menu
     */
    public const SUBMENUS_NEEDED = 'needed';

    /**
     * The pictures of a panel load when the panel first opens
     */
    public const PICTURES_OPEN = 'open';

    /**
     * The pictures of a panel load with the page
     */
    public const PICTURES_PAGE = 'page';

    /**
     * Get how the items of the bar are aligned: `center` or `left`
     *
     * @return string
     */
    public function getAlign(): string;

    /**
     * Whether the titles of the bar are written in capitals
     *
     * @return bool
     */
    public function isUppercase(): bool;

    /**
     * Get the breakpoint from which the menu is a bar, for one breakpoint set
     *
     * @param string $breakpointSet The name of a breakpoint set
     * @return string A breakpoint name of that set; '' when the set's own breakpoint applies
     */
    public function getBarFrom(string $breakpointSet): string;

    /**
     * Get what opens a submenu on a wide screen: TRIGGER_HOVER or TRIGGER_CLICK
     *
     * @return string
     */
    public function getTrigger(): string;

    /**
     * Get how a submenu appears: `fade`, `shift` or `none`
     *
     * @return string
     */
    public function getAnimation(): string;

    /**
     * Get how a submenu opens in the drawer on a narrow screen: `drill` (its own screen) or `accordion` (in place)
     *
     * @return string
     */
    public function getMobile(): string;

    /**
     * Get when the pictures of a panel load: PICTURES_OPEN or PICTURES_PAGE
     *
     * @return string '' when the shop's settings decide
     */
    public function getPictures(): string;

    /**
     * Get when the submenus load: SUBMENUS_PAGE or SUBMENUS_NEEDED
     *
     * @return string '' when the shop's settings decide
     */
    public function getSubmenus(): string;

    /**
     * Get the colour that marks the menu's active and hovered titles
     *
     * @return string `#rrggbb` in lower case; '' when the theme's own accent applies
     */
    public function getAccent(): string;

    /**
     * Whether a bar of the menu's own items stays at the bottom of a narrow screen
     *
     * @return bool
     */
    public function hasBottomBar(): bool;

    /**
     * Get the stored form of the choices
     *
     * @return array<string, string|bool|array<string, string>>
     */
    public function toArray(): array;
}
