<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Written;

/**
 * What a page needs to know about a written menu before it reads the menu itself
 *
 * Small enough to read on every page: the hashes and the rules decide which cached copy a visit gets, without the
 * menu's document.
 *
 * @api
 */
interface WrittenHeadInterface
{
    /**
     * Get the id of the menu
     *
     * @return int
     */
    public function getMenuId(): int;

    /**
     * Get the store view the menu was written for
     *
     * @return int
     */
    public function getStoreId(): int;

    /**
     * Get the menu's identifier
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the menu's revision, which changes whenever anything the menu prints changes
     *
     * @return string
     */
    public function getRevision(): string;

    /**
     * Get a hash of what a page prints of the bar alone
     *
     * @return string
     */
    public function getBarHash(): string;

    /**
     * Get a hash of every submenu
     *
     * @return string
     */
    public function getSubmenusHash(): string;

    /**
     * Get a hash of what the menu's own stylesheet holds
     *
     * @return string Empty when the menu has nothing of its own to style, and there is no stylesheet to print
     */
    public function getStylesHash(): string;

    /**
     * Get the display rules of the menu's parts
     *
     * @return array<string, string> Part identifier → the stored form of its display rule
     */
    public function getRules(): array;

    /**
     * Whether some display rule asks about the page being viewed
     *
     * @return bool
     */
    public function hasPageRules(): bool;

    /**
     * Whether some item of the bar has a submenu
     *
     * @return bool
     */
    public function hasSubmenus(): bool;

    /**
     * Get the kinds of block the menu holds
     *
     * @return list<string> Block kind codes
     */
    public function getBlockKinds(): array;

    /**
     * Get the cache tags its blocks report
     *
     * @return list<string>
     */
    public function getCacheTags(): array;

    /**
     * Get the menu's own choice of when the pictures of a panel load
     *
     * @return string `open` or `page`; '' when the shop's settings decide
     */
    public function getPictures(): string;

    /**
     * Get the menu's own choice of when the submenus load
     *
     * @return string `page` or `needed`; '' when the shop's settings decide
     */
    public function getSubmenus(): string;
}
