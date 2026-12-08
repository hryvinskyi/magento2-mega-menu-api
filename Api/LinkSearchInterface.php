<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Reference\ReferenceMatchesInterface;

/**
 * Looks for everything a menu can link to, over every kind of reference the shop has
 *
 * A screen that builds a menu asks this and nothing else: it needs no knowledge of the catalogue, of the CMS pages,
 * or of which kinds can be searched at all. Each kind that can search (Reference\ReferenceSearchInterface) is asked;
 * a kind that cannot is passed over, so a kind another module brings is searchable without a line of a screen
 * changing.
 *
 * The answer is one page of matches. The whole catalogue is never answered: whoever asks says which page it wants
 * and how many a page holds, and the answer says whether another page follows.
 *
 * @api
 */
interface LinkSearchInterface
{
    /**
     * The number of the first page
     */
    public const FIRST_PAGE = 1;

    /**
     * Find what the shop has to link to, one page at a time
     *
     * @param string $words The words a thing's name must hold, as a person typed them; nothing is found for words
     *     that are blank
     * @param int $storeId The store view the things are looked for in, whose names and addresses are answered
     * @param int $page From FIRST_PAGE
     * @param int $perPage The greatest number of matches a page holds
     * @return ReferenceMatchesInterface
     * @throws \InvalidArgumentException When the page is before the first one, or a page would hold nothing
     */
    public function find(string $words, int $storeId, int $page, int $perPage): ReferenceMatchesInterface;
}
