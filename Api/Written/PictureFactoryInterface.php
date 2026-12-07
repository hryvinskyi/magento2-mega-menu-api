<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Written;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenPictureInterface;

/**
 * Creates the pictures of a written menu; it only creates one value from its arguments, and checks nothing
 *
 * @api
 */
interface PictureFactoryInterface
{
    /**
     * Create a picture
     *
     * @param string $url The file of the shown size
     * @param string $url2x The file of twice that size; '' when there is none
     * @param int $width The shown width, in pixels
     * @param int $height The shown height, in pixels
     * @param string $alt The alternative text
     * @return WrittenPictureInterface
     */
    public function picture(
        string $url,
        string $url2x,
        int $width,
        int $height,
        string $alt
    ): WrittenPictureInterface;
}
