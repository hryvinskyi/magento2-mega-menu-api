<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Transfer;

use Hryvinskyi\MegaMenuApi\Api\MissingLinkChoice;

/**
 * A link of an export file to a category or a CMS page this shop does not have
 *
 * The same thing linked from several places is one missing link, and one choice decides it everywhere.
 *
 * @api
 */
interface MissingLinkInterface
{
    /**
     * Get the missing link's key, stable within the file; the choice for it is sent back under this key
     *
     * @return string
     */
    public function getKey(): string;

    /**
     * Get the kind of thing it links to: `cat` or `cms`
     *
     * @return string
     */
    public function getKind(): string;

    /**
     * Get how the file names the thing: the URL key path of a category, or the identifier of a CMS page
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Get where the thing is linked from, each place worded for a person: `Sale › “Outlet”`, or `About`
     *
     * @return list<string>
     */
    public function getUsedIn(): array;

    /**
     * Get the address "keep as an address" would store
     *
     * @return string '' when it cannot be kept
     */
    public function getAddress(): string;

    /**
     * Get the choice to offer first
     *
     * @return MissingLinkChoice
     */
    public function getSuggestedChoice(): MissingLinkChoice;

    /**
     * Whether an item with a submenu goes, the submenu included, when the link is left out
     *
     * @return bool
     */
    public function takesSubmenu(): bool;

    /**
     * Whether a block that cannot work without the link goes when the link is left out
     *
     * @return bool
     */
    public function takesBlock(): bool;

    /**
     * Get the items of the bar the link stands in, which arrive without it when it is left out
     *
     * An item arrives only while none of the missing links in `links` is left out: those take the item away too.
     *
     * @return list<array{title: string, links: list<string>}> The title of each item, with the keys of those links
     */
    public function getHolders(): array;
}
