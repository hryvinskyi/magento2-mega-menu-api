<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Tree;

/**
 * The difference between two trees, part by part
 *
 * @api
 */
interface DifferenceInterface
{
    /**
     * Get the parts added
     *
     * @return list<string> Part identifiers; a part added with everything inside it is one entry
     */
    public function getAdded(): array;

    /**
     * Get the parts removed
     *
     * @return list<string> Part identifiers; a part removed with everything inside it is one entry
     */
    public function getRemoved(): array;

    /**
     * Get the parts that moved to another place
     *
     * @return list<string> Part identifiers
     */
    public function getMoved(): array;

    /**
     * Get the parts whose own fields differ
     *
     * @return list<string> Part identifiers
     */
    public function getChanged(): array;

    /**
     * Count the changes: the entries of the four lists together
     *
     * A part that moved and whose fields changed counts twice.
     *
     * @return int
     */
    public function count(): int;
}
