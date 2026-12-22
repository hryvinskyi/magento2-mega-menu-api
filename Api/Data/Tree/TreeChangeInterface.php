<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Tree;

/**
 * One change of a part between two trees: what happened to it, where it stands, and the fields that differ
 *
 * A part that both moved and changed gives two changes, one of each kind.
 *
 * @api
 */
interface TreeChangeInterface
{
    /**
     * Get what happened to the part
     *
     * @return TreeChangeKind
     */
    public function getKind(): TreeChangeKind;

    /**
     * Get the identifier of the part
     *
     * @return string
     */
    public function getPartId(): string;

    /**
     * Get the identifier of the part that holds it
     *
     * Read in the second tree; for a removed part, in the first.
     *
     * @return string '' for a part of the bar (the top level)
     */
    public function getHolderId(): string;

    /**
     * Get the part's place among the parts its holder holds, counted from 0
     *
     * Read in the second tree; for a removed part, in the first.
     *
     * @return int
     */
    public function getPosition(): int;

    /**
     * Get the fields whose stored values differ
     *
     * @return list<FieldChangeInterface> For a changed part, the fields in the second tree's order, then those only
     *     the first tree had; empty for every other kind
     */
    public function getFieldChanges(): array;
}
