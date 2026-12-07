<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Reference;

use Hryvinskyi\MegaMenuApi\Api\Data\Tree\ValuesInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\ResolvedLinkInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WriteContextInterface;

/**
 * Answers what the references of one kind are in a store view, which is what writing a menu needs of them
 *
 * @api
 */
interface ReferenceResolverInterface
{
    /**
     * Answer what a reference of this kind is in one store view
     *
     * @param ValuesInterface $reference
     * @param WriteContextInterface $context
     * @return ResolvedLinkInterface
     */
    public function resolve(ValuesInterface $reference, WriteContextInterface $context): ResolvedLinkInterface;
}
