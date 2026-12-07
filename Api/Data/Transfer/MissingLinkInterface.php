<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Transfer;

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
     * Get where the thing is linked from
     *
     * @return list<string> The titles of the parts that lead to it, outermost first
     */
    public function getUsedIn(): array;

    /**
     * Get the address "keep as an address" would store
     *
     * @return string '' when it cannot be kept
     */
    public function getAddress(): string;
}
