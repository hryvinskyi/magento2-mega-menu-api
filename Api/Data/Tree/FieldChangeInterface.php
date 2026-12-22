<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Tree;

/**
 * One field whose stored value differs between two versions of the same thing: a part, or a menu's Design
 *
 * The values are the stored ones, never worded: a field that holds an object, such as a title per store view or a
 * display rule, is one field with the whole object before and after.
 *
 * @api
 */
interface FieldChangeInterface
{
    /**
     * Get the field's name as it is stored, such as `t`, `cond` or `align`; a part whose kind changed names it `k`
     *
     * @return string
     */
    public function getField(): string;

    /**
     * Get the field's stored value in the first version
     *
     * @return mixed Decoded JSON: a text, a number, a flag, a list or an object; null when the field was absent
     */
    public function getBefore(): mixed;

    /**
     * Get the field's stored value in the second version
     *
     * @return mixed Decoded JSON: a text, a number, a flag, a list or an object; null when the field is absent
     */
    public function getAfter(): mixed;
}
