<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Reference;

use Hryvinskyi\MegaMenuApi\Api\Data\Reference\ReferenceMatchInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Reference\ReferenceQueryInterface;

/**
 * Looks for the things of the shop the references of one kind name, so a screen can offer them to be linked to
 *
 * A role a kind of reference takes on beside checking, resolving and travelling. A kind that names nothing a person
 * could look for — an address they type, no link at all, the top of the catalogue, the category of the tab a part
 * stands in — simply does not take it on, and the search over the shop passes such a kind over instead of asking it
 * for an empty answer.
 *
 * @api
 */
interface ReferenceSearchInterface
{
    /**
     * Find the things of this kind whose name holds the words, in one store view
     *
     * @param ReferenceQueryInterface $query
     * @return list<ReferenceMatchInterface> At most as many as the query allows, in an order the same words always
     *     answer in
     */
    public function find(ReferenceQueryInterface $query): array;
}
