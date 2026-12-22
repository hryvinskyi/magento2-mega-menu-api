<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Editing;

/**
 * A picture of the media folder as a screen that offers it shows it: how large it is and how much it weighs
 *
 * @api
 */
interface PictureFileInterface
{
    /**
     * Get its width, in pixels
     *
     * @return int
     */
    public function getWidth(): int;

    /**
     * Get its height, in pixels
     *
     * @return int
     */
    public function getHeight(): int;

    /**
     * Get its weight, in bytes
     *
     * @return int
     */
    public function getBytes(): int;
}
