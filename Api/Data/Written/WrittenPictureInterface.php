<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Written;

/**
 * A picture of a written menu: a file of the size it is shown at, and one of twice that size
 *
 * @api
 */
interface WrittenPictureInterface
{
    /**
     * Get the address of the file of the shown size
     *
     * @return string
     */
    public function getUrl(): string;

    /**
     * Get the address of the file of twice the shown size
     *
     * @return string '' when there is none
     */
    public function getUrl2x(): string;

    /**
     * Get the shown width, in pixels
     *
     * @return int
     */
    public function getWidth(): int;

    /**
     * Get the shown height, in pixels
     *
     * @return int
     */
    public function getHeight(): int;

    /**
     * Get the alternative text
     *
     * @return string
     */
    public function getAlt(): string;
}
