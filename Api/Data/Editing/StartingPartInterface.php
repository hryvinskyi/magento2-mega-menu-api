<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Editing;

/**
 * One part an item starts out holding when it is given a submenu, with the parts inside it
 *
 * A screen that gives an item a submenu creates these parts as they stand: the kind's own starting values are not
 * added to a part's fields, because what a part starts with inside a submenu is not what a person adds by hand.
 *
 * @api
 */
interface StartingPartInterface
{
    /**
     * Get the code of the part's kind
     *
     * @return string
     */
    public function getKind(): string;

    /**
     * Get every field the part starts with
     *
     * A part of the item's category leaves out the reference to that category, which the item gives it.
     *
     * @return array<string,mixed> Field name → its value in the stored form
     */
    public function getValues(): array;

    /**
     * Get the parts it starts out holding
     *
     * @return list<StartingPartInterface>
     */
    public function getParts(): array;

    /**
     * Whether the part is about the subcategories of the category the item leads to
     *
     * Such a part takes that category for the reference its kind requires, and is not created under an item that
     * leads to no category or to one without subcategories: there it would show nothing.
     *
     * @return bool
     */
    public function isOfItemCategory(): bool;
}
