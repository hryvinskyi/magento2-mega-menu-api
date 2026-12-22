<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Storefront;

/**
 * A script that opens and closes the menu on the storefront
 *
 * An extension point: a storefront module contributes an adapter to the pool of script adapters as an item keyed by
 * the adapter's code.
 *
 * @api
 */
interface ScriptAdapterInterface
{
    /**
     * Get the adapter's code, as the settings and a theme family name it
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the adapter's name as an admin reads it, translated
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Get the adapter's name as it stands inside a sentence, translated: what a menu is "opened with"
     *
     * @return string Such as `a RequireJS module`, with no full stop
     */
    public function getNameInSentence(): string;
}
