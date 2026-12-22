<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Storefront;

use Magento\Framework\View\Design\ThemeInterface;

/**
 * The registered theme families, and which of them a store view's theme belongs to
 *
 * @api
 */
interface ThemeFamiliesInterface
{
    /**
     * Get the family of a store view's theme, whose breakpoints have the widths of that theme
     *
     * @param int $storeId
     * @return ThemeFamilyInterface|null Null when no registered family matches the store view's theme
     */
    public function ofStore(int $storeId): ?ThemeFamilyInterface;

    /**
     * Get the family of a theme, whose breakpoints have the widths of that theme
     *
     * @param ThemeInterface $theme
     * @return ThemeFamilyInterface|null Null when no registered family matches the theme
     */
    public function ofTheme(ThemeInterface $theme): ?ThemeFamilyInterface;

    /**
     * Get every registered family, each with the widths it was registered with
     *
     * @return list<ThemeFamilyInterface>
     */
    public function all(): array;
}
