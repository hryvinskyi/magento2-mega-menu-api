<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Tree;

/**
 * The tree of a menu's version: its parts, in order, nested
 *
 * An immutable value the tree parser accepted. A change to a tree yields another tree.
 *
 * @api
 */
interface TreeInterface
{
    /**
     * Get the parts of the top level
     *
     * @return list<PartInterface> In order
     */
    public function getParts(): array;

    /**
     * Find a part anywhere in the tree by its identifier
     *
     * @param string $partId
     * @return PartInterface|null Null when the tree has no such part
     */
    public function find(string $partId): ?PartInterface;

    /**
     * Get the part that holds a part
     *
     * @param string $partId
     * @return PartInterface|null Null for a part of the top level, or one the tree does not have
     */
    public function parentOf(string $partId): ?PartInterface;

    /**
     * Get the identifier of every part
     *
     * @return list<string> Depth first
     */
    public function getIds(): array;

    /**
     * Whether the tree has no part
     *
     * @return bool
     */
    public function isEmpty(): bool;
}
