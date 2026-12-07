<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Written;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenBlockInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenEntryInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenLinkInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenPictureInterface;

/**
 * Creates the blocks of a column of a written menu; it only creates one value from its arguments, and checks
 * nothing
 *
 * A kind of block of any module builds what it writes with it.
 *
 * @api
 */
interface BlockFactoryInterface
{
    /**
     * Create a block of a column
     *
     * @param string $key Unique within the menu and stable from write to write
     * @param string $partId The part of the tree it came from
     * @param string $kind The code of the block's kind
     * @param string $title
     * @param list<WrittenEntryInterface> $entries
     * @param WrittenEntryInterface|null $all The link to everything the block shows a part of
     * @param WrittenPictureInterface|null $picture
     * @param WrittenLinkInterface|null $link
     * @param array<string,string|int|bool|list<int>|list<string>> $values What only this kind of block knows
     * @param array<string,list<string>> $hidden Breakpoint set → breakpoint names it is not shown on
     * @param list<string> $cacheTags The cache tags of what it prints that changes on its own
     * @return WrittenBlockInterface
     */
    public function block(
        string $key,
        string $partId,
        string $kind,
        string $title = '',
        array $entries = [],
        ?WrittenEntryInterface $all = null,
        ?WrittenPictureInterface $picture = null,
        ?WrittenLinkInterface $link = null,
        array $values = [],
        array $hidden = [],
        array $cacheTags = []
    ): WrittenBlockInterface;
}
