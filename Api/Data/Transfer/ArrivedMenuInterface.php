<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Transfer;

use Hryvinskyi\MegaMenuApi\Api\Data\MenuInterface;

/**
 * One menu of an export file as an import created it in this shop, with what it arrived with
 *
 * Its links are counted by the measure the preview counts a menu's links by (ImportedMenuInterface::getLinks()), in
 * its draft and in its campaigns' changes, so the two figures stand side by side: a link kept as an address arrived;
 * a link that became "no link", and every link inside a part that was left out, did not.
 *
 * @api
 */
interface ArrivedMenuInterface
{
    /**
     * Get the menu created
     *
     * @return MenuInterface
     */
    public function getMenu(): MenuInterface;

    /**
     * Count the versions it arrived with: its draft and each of its campaigns
     *
     * @return int
     */
    public function getVersions(): int;

    /**
     * Count the links to a category or a CMS page it arrived with
     *
     * @return int
     */
    public function getLinks(): int;
}
