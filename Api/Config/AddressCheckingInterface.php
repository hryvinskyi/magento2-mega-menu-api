<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Config;

/**
 * Whether the shop checks, once a night, the addresses outside the shop that its menus link to
 *
 * The check requests each address from the server; with it off, no address is requested and none is known to work.
 *
 * @api
 */
interface AddressCheckingInterface
{
    public const XML_PATH_ADDRESS_CHECK = 'hryvinskyi_mega_menu/checks/addresses';

    /**
     * Whether the addresses outside the shop are checked once a night
     *
     * @return bool
     */
    public function checksAddresses(): bool;
}
