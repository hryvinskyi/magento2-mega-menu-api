<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Written;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenLinkInterface;

/**
 * Creates the links of a written menu; it only creates one value from its arguments, and checks nothing
 *
 * @api
 */
interface LinkFactoryInterface
{
    /**
     * Create a link
     *
     * @param string $url The address
     * @param bool $external Whether it leads outside the shop
     * @param string $target `c<id>` for a category, `p<identifier>` for a CMS page, '' for anything else
     * @return WrittenLinkInterface
     */
    public function link(string $url, bool $external = false, string $target = ''): WrittenLinkInterface;
}
