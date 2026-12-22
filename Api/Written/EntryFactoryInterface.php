<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Written;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenDesignInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenEntryInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenLinkInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenPictureInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenSubmenuInterface;

/**
 * Creates the entries of a written menu; it only creates one value from its arguments, and checks nothing
 *
 * Every argument is given: whoever builds an entry again from another one names each value it keeps, its own
 * design included, so none is dropped by leaving it out.
 *
 * @api
 */
interface EntryFactoryInterface
{
    /**
     * Create an entry of the bar, of a dropdown or of a block
     *
     * @param string $key Unique within the menu and stable from write to write
     * @param string $partId The part of the tree it came from
     * @param string $title
     * @param WrittenLinkInterface|null $link
     * @param WrittenSubmenuInterface|null $submenu
     * @param string $badge
     * @param bool $highlighted
     * @param int|null $count
     * @param WrittenPictureInterface|null $picture
     * @param string $swatch
     * @param array<string,list<string>> $hidden Breakpoint set → breakpoint names it is not shown on
     * @param WrittenDesignInterface|null $design Its own design; null when it has none
     * @return WrittenEntryInterface
     */
    public function entry(
        string $key,
        string $partId,
        string $title,
        ?WrittenLinkInterface $link,
        ?WrittenSubmenuInterface $submenu,
        string $badge,
        bool $highlighted,
        ?int $count,
        ?WrittenPictureInterface $picture,
        string $swatch,
        array $hidden,
        ?WrittenDesignInterface $design
    ): WrittenEntryInterface;
}
