<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Visit;

/**
 * A variant: the set of parts a class of visits is not shown
 *
 * Visits with the same variant are shown the same parts and share one cached copy of the menu.
 *
 * @api
 */
interface VariantInterface
{
    /**
     * Get the variant's key, equal for two visits that are shown the same parts
     *
     * @return string '' when nothing is hidden
     */
    public function getKey(): string;

    /**
     * Whether the variant hides a part
     *
     * @param string $partId
     * @return bool
     */
    public function hides(string $partId): bool;

    /**
     * Get the parts the variant hides
     *
     * @return list<string> Their identifiers, each once, in the order of the identifiers as texts, so that two
     *         variants hiding the same parts list them alike
     */
    public function getHidden(): array;
}
