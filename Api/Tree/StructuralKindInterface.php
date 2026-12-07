<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Tree;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\KindDescriptionInterface;

/**
 * A kind of part that gives a menu its shape — an item, a column, a link of a block — rather than a block of a panel
 *
 * An extension point: a module contributes a kind to the pool of structural kinds as an item keyed by the kind's
 * code; a kind that may stand among the items, at the top level and in a dropdown, is added there. The kind alone
 * knows where it may stand, what it holds, whether its fields are right, and what a screen needs to edit it.
 *
 * @api
 */
interface StructuralKindInterface extends PartKindInterface
{
    /**
     * Get the kind's code, as the `k` field of a part names it
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Describe the kind to a screen that edits a part of it
     *
     * What it says agrees with what this kind demands: a field it calls required is a field `check()` refuses a part
     * without, and a place it names is a place `checkPlace()` accepts.
     *
     * @return KindDescriptionInterface|null Null for a kind no screen can edit; a part of it is then left as it is
     */
    public function describe(): ?KindDescriptionInterface;
}
