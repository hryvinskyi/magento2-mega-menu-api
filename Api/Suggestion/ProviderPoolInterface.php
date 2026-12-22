<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Suggestion;

/**
 * Contribute providers through the providers array of this type in global DI.
 *
 * @api
 */
interface ProviderPoolInterface
{
    /**
     * First locally available provider, without requesting any proposals.
     *
     * @return ProviderInterface|null
     */
    public function available(): ?ProviderInterface;
}
