<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\ReferenceDescriptionInterface;
use Hryvinskyi\MegaMenuApi\Api\Reference\PortableReferenceInterface;
use Hryvinskyi\MegaMenuApi\Api\Reference\ReferenceCheckInterface;
use Hryvinskyi\MegaMenuApi\Api\Reference\ReferenceResolverInterface;

/**
 * A kind of reference of the tree, such as a category, a CMS page, an address or no link
 *
 * A reference is an object of the tree whose `k` field names its kind. An extension point: a module contributes a
 * kind to the pool of reference kinds as an item keyed by the kind's code. The kind alone knows its fields, how it
 * reads in a store view, and how it travels to another shop, so the tree, the writer and the export need no
 * knowledge of any kind.
 *
 * This is the contract a kind implements. Whoever uses a kind asks the pool for the one role it needs — checking a
 * reference, answering what it is in a store view, or moving it between shops — and depends on that role alone.
 *
 * @api
 */
interface LinkKindInterface extends ReferenceCheckInterface, ReferenceResolverInterface, PortableReferenceInterface
{
    /**
     * The field of a reference that names its kind
     */
    public const KIND_FIELD = 'k';

    /**
     * Get the kind's code, as the `k` field of a reference names it
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Describe the kind to a screen that writes a reference of it
     *
     * What it says agrees with what this kind demands: a field it calls required is a field `check()` refuses a
     * reference without.
     *
     * @return ReferenceDescriptionInterface|null Null for a kind no screen offers; a reference of it is left as it is
     */
    public function describe(): ?ReferenceDescriptionInterface;
}
