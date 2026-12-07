<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Tree;

/**
 * A part: a node of a menu's tree, such as an item, a category group, a column or a block
 *
 * Its identifier stays the same from version to version, so display rules, campaign changes and the difference
 * between two trees address a part by it.
 *
 * @api
 */
interface PartInterface
{
    /**
     * Get the part's identifier, unique within its tree
     *
     * @return string
     */
    public function getId(): string;

    /**
     * Get the part's kind, which decides the fields it may have
     *
     * @return string
     */
    public function getKind(): string;

    /**
     * Get the part's own fields: without its identifier, its kind and its children
     *
     * @return ValuesInterface
     */
    public function getValues(): ValuesInterface;

    /**
     * Get the parts directly inside this one
     *
     * @return list<PartInterface> In order
     */
    public function getChildren(): array;
}
