<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Written;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenDesignInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenPictureInterface;

/**
 * Creates the own designs of a written menu; it only creates one value from its arguments, and checks nothing
 *
 * @api
 */
interface DesignFactoryInterface
{
    /**
     * Create the own design of an entry, a column or a block
     *
     * @param array<string,int|bool|string|array<string,int|bool|string>> $values Field name → value
     * @param string $icon The name of its icon; empty for none
     * @param WrittenPictureInterface|null $picture
     * @param string $iconPlace One of WrittenDesignInterface::ICON_*
     * @param string $iconSet The code of the icon set its icon comes from; empty for one of the menu's own icons
     * @return WrittenDesignInterface
     */
    public function design(
        array $values,
        string $icon,
        ?WrittenPictureInterface $picture,
        string $iconPlace,
        string $iconSet = ''
    ): WrittenDesignInterface;
}
