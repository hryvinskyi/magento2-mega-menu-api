<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Written;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenColumnInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenLinkInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenTabInterface;

/**
 * Creates the tabs of a tabbed submenu; it only creates one value from its arguments, and checks nothing
 *
 * @api
 */
interface TabFactoryInterface
{
    /**
     * Create one tab of a tabbed submenu
     *
     * @param string $key Unique within the menu and stable from write to write
     * @param string $partId The part of the tree it came from
     * @param string $title
     * @param WrittenLinkInterface|null $link
     * @param int|null $count
     * @param list<WrittenColumnInterface> $columns
     * @return WrittenTabInterface
     */
    public function tab(
        string $key,
        string $partId,
        string $title,
        ?WrittenLinkInterface $link,
        ?int $count,
        array $columns
    ): WrittenTabInterface;
}
