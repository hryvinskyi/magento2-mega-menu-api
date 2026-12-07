<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

/**
 * The types of page a display rule can ask about, such as the home page or a category page
 *
 * @api
 */
interface PageTypesInterface
{
    /**
     * Get every page type
     *
     * @return array<string, string> Code → name as an admin reads it, translated
     */
    public function all(): array;

    /**
     * Get the page type of a request
     *
     * @param string $fullActionName The request's full action name, such as `catalog_category_view`
     * @return string The page type's code; '' when it is none of them
     */
    public function ofAction(string $fullActionName): string;
}
