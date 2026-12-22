<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Transfer;

/**
 * One menu of an export file, as the preview of an import describes it
 *
 * @api
 */
interface ImportedMenuInterface
{
    /**
     * Get the menu's name in the file
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get the menu's identifier in the file
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the names of the menu's versions
     *
     * @return list<string>
     */
    public function getVersionNames(): array;

    /**
     * Get the names of the campaigns the file gives dates
     *
     * @return list<string>
     */
    public function getDatedCampaigns(): array;

    /**
     * Count the items of the bar
     *
     * @return int
     */
    public function getBarItems(): int;

    /**
     * Count the items of the bar that have a submenu
     *
     * @return int
     */
    public function getBarItemsWithSubmenu(): int;

    /**
     * Count the links to a category or a CMS page
     *
     * @return int
     */
    public function getLinks(): int;

    /**
     * Count the links to a category or a CMS page this shop has
     *
     * @return int
     */
    public function getLinksFound(): int;
}
