<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Product;

/**
 * A product as a screen names it in one store view: enough to tell which product it is
 *
 * @api
 */
interface ProductGlimpseInterface
{
    /**
     * Get the product's ID
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Get its name in the store view
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get the address the store view serves its page at
     *
     * @return string
     */
    public function getUrl(): string;

    /**
     * Get the address of the picture a product list shows it with
     *
     * @return string|null Null when it has none
     */
    public function getImageUrl(): ?string;
}
