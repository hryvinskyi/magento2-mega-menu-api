<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\KindDescriptionInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\PartInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WriteContextInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenBlockInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\InvalidTreeException;

/**
 * A kind of block of a panel, such as a category group, links, a banner or a CMS block
 *
 * An extension point: a module contributes a kind to the pool of block kinds as an item keyed by the kind's code.
 * The kind alone knows its fields, how it is written for a store view, and what a screen needs to edit it.
 *
 * @api
 */
interface BlockKindInterface
{
    /**
     * Get the kind's code, as a block part's kind names it
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Check a block of this kind as the tree parser reads it
     *
     * @param PartInterface $part
     * @param string $path The place of the block in the document, such as `kids[0].kids[1].kids[0]`
     * @return void
     * @throws InvalidTreeException Naming $path, or a place inside it
     */
    public function check(PartInterface $part, string $path): void;

    /**
     * Get the reference fields the block still works without
     *
     * When the thing such a field names is to be left out (an import into a shop that lacks it), the field becomes
     * "no link"; a missing thing in any other reference field takes the whole block with it.
     *
     * @return list<string> Field names
     */
    public function getOptionalReferences(): array;

    /**
     * Describe the kind to a screen that edits a block of it
     *
     * What it says agrees with what this kind demands: a field it calls required is a field `check()` refuses a
     * block without.
     *
     * @return KindDescriptionInterface|null Null for a kind no screen can edit; a block of it is then left as it is
     */
    public function describe(): ?KindDescriptionInterface;

    /**
     * Write a block of this kind for one store view
     *
     * @param PartInterface $part
     * @param WriteContextInterface $context
     * @return WrittenBlockInterface|null Null leaves the block out of this store view
     */
    public function write(PartInterface $part, WriteContextInterface $context): ?WrittenBlockInterface;
}
