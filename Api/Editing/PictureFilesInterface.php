<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Editing;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\PictureFileInterface;

/**
 * The pictures of the media folder a menu may show, as a screen that offers one reads them
 *
 * @api
 */
interface PictureFilesInterface
{
    /**
     * Get a picture of the media folder a menu may show
     *
     * @param string $path Below the media folder
     * @return PictureFileInterface|null Null for a path a menu shows no picture from, a file that is not there, and
     *     a file that is no picture of a kind a menu shows
     */
    public function of(string $path): ?PictureFileInterface;
}
