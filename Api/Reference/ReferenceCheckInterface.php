<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Reference;

use Hryvinskyi\MegaMenuApi\Api\Data\Tree\ValuesInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\InvalidTreeException;

/**
 * Checks the references of one kind as the tree is read
 *
 * @api
 */
interface ReferenceCheckInterface
{
    /**
     * Check a reference of this kind as the tree parser reads it
     *
     * @param ValuesInterface $reference
     * @param string $path The place of the reference in the document, written as `kids[2].kids[0].<field>`
     * @return void
     * @throws InvalidTreeException Naming $path, or a place inside it
     */
    public function check(ValuesInterface $reference, string $path): void;
}
