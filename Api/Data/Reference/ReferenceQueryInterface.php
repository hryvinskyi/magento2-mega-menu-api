<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Reference;

/**
 * What one kind of reference is asked to look for: some words, one store view, and how many matches at most
 *
 * The store view is part of the question rather than of the answer, because a thing's name, its address and whether
 * it is shown at all belong to one store view. The limit is the asker's: a kind answers at most that many and never
 * the whole catalogue.
 *
 * @api
 */
interface ReferenceQueryInterface
{
    /**
     * Get the words the thing's name must hold, as a person typed them
     *
     * @return string
     */
    public function getWords(): string;

    /**
     * Get the store view the things are looked for in
     *
     * @return int
     */
    public function getStoreId(): int;

    /**
     * Get the greatest number of matches an answer may hold
     *
     * @return int Above 0
     */
    public function getLimit(): int;
}
