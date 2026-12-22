<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Menu;

use Hryvinskyi\MegaMenuApi\Api\Data\MenuDesignInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\InvalidDesignException;

/**
 * Reads a menu's Design from the form it is stored, exported and sent in, strictly
 *
 * The form is the one MenuDesignInterface::toArray() gives. A choice it does not hold takes its default; a key the
 * Design does not have, a value of the wrong type and a choice the Design does not offer are refused with their
 * place.
 *
 * @api
 */
interface MenuDesignReaderInterface
{
    /**
     * Read a Design from its decoded stored form
     *
     * @param array<array-key, mixed> $stored
     * @param string $path The place of the Design in a larger document, '' when it stands alone
     * @return MenuDesignInterface
     * @throws InvalidDesignException
     */
    public function read(array $stored, string $path = ''): MenuDesignInterface;

    /**
     * The Design of a menu nobody changed
     *
     * @return MenuDesignInterface
     */
    public function defaults(): MenuDesignInterface;
}
