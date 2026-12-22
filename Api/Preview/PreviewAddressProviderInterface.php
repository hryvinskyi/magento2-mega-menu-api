<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Preview;

/**
 * @api
 */
interface PreviewAddressProviderInterface
{
    /**
     * @return PreviewAddressInterface|null Null when the shop has no storefront preview.
     */
    public function writer(): ?PreviewAddressInterface;
}
