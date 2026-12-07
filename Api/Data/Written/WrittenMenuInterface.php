<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Written;

use Hryvinskyi\MegaMenuApi\Api\Data\MenuDesignInterface;

/**
 * A written menu: a menu's live tree answered from the catalogue for one store view
 *
 * Names, addresses, the entries of category groups and figures are resolved; a page prints it without asking the
 * catalogue anything.
 *
 * @api
 */
interface WrittenMenuInterface
{
    /**
     * Get what a page needs to know about the menu before reading it
     *
     * @return WrittenHeadInterface
     */
    public function getHead(): WrittenHeadInterface;

    /**
     * Get the menu's name
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get the choices made for the whole menu
     *
     * @return MenuDesignInterface
     */
    public function getDesign(): MenuDesignInterface;

    /**
     * Get the entries of the bar
     *
     * @return list<WrittenEntryInterface> In order
     */
    public function getEntries(): array;
}
