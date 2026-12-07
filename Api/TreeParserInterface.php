<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Tree\ChangeInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\InvalidTreeException;

/**
 * Reads and writes the stored form of a tree and of a campaign's changes
 *
 * Reading is strict: a field a kind does not declare is refused with its place. Printing what was read gives back
 * the document as it was printed.
 *
 * @api
 */
interface TreeParserInterface
{
    /**
     * Read a tree from its stored form
     *
     * @param string $json
     * @return TreeInterface
     * @throws InvalidTreeException Naming the place of the first fault
     */
    public function parse(string $json): TreeInterface;

    /**
     * Write a tree in its stored form
     *
     * @param TreeInterface $tree
     * @return string
     */
    public function print(TreeInterface $tree): string;

    /**
     * Read a campaign's changes from their stored form
     *
     * @param string $json
     * @return list<ChangeInterface>
     * @throws InvalidTreeException Naming the place of the first fault
     */
    public function parseChanges(string $json): array;

    /**
     * Write a campaign's changes in their stored form
     *
     * @param list<ChangeInterface> $changes
     * @return string
     */
    public function printChanges(array $changes): string;
}
