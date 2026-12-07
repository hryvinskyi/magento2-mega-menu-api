<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Editing;

/**
 * One of the values a field offers, with the wording an admin reads it under
 *
 * @api
 */
interface FieldChoiceInterface
{
    /**
     * Get the value the field takes when this one is chosen
     *
     * @return string
     */
    public function getValue(): string;

    /**
     * Get the wording an admin reads, translated
     *
     * @return string
     */
    public function getLabel(): string;
}
