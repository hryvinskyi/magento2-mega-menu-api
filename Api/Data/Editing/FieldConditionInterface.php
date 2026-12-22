<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Editing;

use Hryvinskyi\MegaMenuApi\Api\Tree\Place;

/**
 * When a screen shows a field: where the part stands, and what fields beside it hold
 *
 * Both halves hold together. The fields beside it are the part's own fields for a field of the part or of its own
 * design, and the record's fields for a field standing inside a record.
 *
 * @api
 */
interface FieldConditionInterface
{
    /**
     * Get the places the part stands in when the field is shown
     *
     * @return list<Place> Empty for any place
     */
    public function getPlaces(): array;

    /**
     * Get the values fields beside it hold when the field is shown
     *
     * @return array<string, list<string>> Field name → the values it holds, one of which it must; empty for any values
     */
    public function getValues(): array;
}
