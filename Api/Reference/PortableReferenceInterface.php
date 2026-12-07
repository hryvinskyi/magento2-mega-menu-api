<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Reference;

use Hryvinskyi\MegaMenuApi\Api\Data\Tree\ValuesInterface;

/**
 * Moves the references of one kind between shops: writes them without a row id of this shop, and reads them back
 *
 * @api
 */
interface PortableReferenceInterface
{
    /**
     * Write a reference in the form another shop can read: without a row id of this shop
     *
     * @param ValuesInterface $reference
     * @return array<string, string|int>
     */
    public function export(ValuesInterface $reference): array;

    /**
     * Turn a reference written by export() into this shop's form
     *
     * @param array<string,string|int> $portable
     * @return array<string, string|int>|null The reference for this shop; null when this shop does not have the thing
     */
    public function import(array $portable): ?array;

    /**
     * Get how a reference written by export() names the thing it links to, the same in every shop
     *
     * An import names a link to a thing the shop lacks by it, and counts the links to things of a shop by it.
     *
     * @param array<string,string|int> $portable A reference as export() wrote it
     * @return string Such as a category's path of URL keys or a page's identifier; '' for a reference that links to
     *     no thing of a shop
     */
    public function nameOf(array $portable): string;

    /**
     * Get the address to keep in place of a reference to a thing this shop does not have
     *
     * @param array<string,string|int> $portable A reference as export() wrote it
     * @return string '' when no address can be kept
     */
    public function addressOf(array $portable): string;
}
