<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Storefront;

/**
 * The registered script adapters, and which of them runs the menu of a store view
 *
 * @api
 */
interface ScriptAdaptersInterface
{
    /**
     * The value of the setting that leaves the choice to the family of the store view's theme
     */
    public const WHAT_THE_THEME_USES = 'auto';

    /**
     * Get the adapter the settings name for a store view
     *
     * "What the theme uses" is resolved through the family of the store view's theme.
     *
     * @param int $storeId
     * @return ScriptAdapterInterface|null Null when the settings name no registered adapter, or name "what the theme
     *         uses" and the store view's theme belongs to no registered family
     */
    public function ofStore(int $storeId): ?ScriptAdapterInterface;

    /**
     * Get every registered adapter
     *
     * @return list<ScriptAdapterInterface>
     */
    public function all(): array;
}
