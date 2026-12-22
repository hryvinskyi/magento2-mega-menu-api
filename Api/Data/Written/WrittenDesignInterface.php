<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Written;

/**
 * The own design of an entry, a column or a block of a written menu
 *
 * The values are the part's own, as the engine checked them: colours as `#` and six hexadecimal digits in small
 * letters, sizes and spacing as whole numbers of pixels, a record as an object of its own. What a value means is the
 * storefront's to read; a value that does not apply where the part stands is left unused.
 *
 * @api
 */
interface WrittenDesignInterface
{
    /**
     * The icon stands before the title
     */
    public const ICON_BEFORE = 'before';

    /**
     * The icon stands above the title
     */
    public const ICON_ABOVE = 'above';

    /**
     * Get the values of the design, without its icon or picture
     *
     * @return array<string, int|bool|string|array<string, int|bool|string>> Field name → value
     */
    public function getValues(): array;

    /**
     * Get the name of the icon shown beside the title
     *
     * @return string Empty when it shows none
     */
    public function getIcon(): string;

    /**
     * Get the code of the icon set the icon comes from
     *
     * @return string Empty for one of the menu's own icons, drawn from the set the menu is drawn from
     */
    public function getIconSet(): string;

    /**
     * Get the picture shown beside the title
     *
     * @return WrittenPictureInterface|null Null when it shows none, or the picture could not be made
     */
    public function getPicture(): ?WrittenPictureInterface;

    /**
     * Get where the icon or the picture stands
     *
     * @return string One of the ICON_* constants
     */
    public function getIconPlace(): string;
}
