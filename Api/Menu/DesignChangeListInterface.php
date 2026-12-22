<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Menu;

use Hryvinskyi\MegaMenuApi\Api\Data\Tree\FieldChangeInterface;

/**
 * Lists the fields that differ between two Designs of a menu, as stored values
 *
 * @api
 */
interface DesignChangeListInterface
{
    /**
     * List the fields whose stored values differ
     *
     * The order of the names inside an object, such as the breakpoint each set's bar starts from, does not count.
     *
     * @param array<string, mixed> $from The stored form of a Design, as `MenuDesignInterface::toArray()` gives it
     * @param array<string, mixed> $to The stored form of another Design
     * @return list<FieldChangeInterface> In the order of the second Design, then the fields only the first had;
     *     empty when the two are the same
     */
    public function between(array $from, array $to): array;
}
