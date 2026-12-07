<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Editing;

/**
 * What one kind of reference says about itself, so a screen can write a reference of it
 *
 * A reference is an object whose kind field names its kind; the fields below stand beside it. A kind that names
 * nothing of the shop — no link, the store view's root category, the category of the tab a part stands in — has no
 * field of its own.
 *
 * @api
 */
interface ReferenceDescriptionInterface
{
    /**
     * Get the kind's code, as the kind field of a reference names it
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the wording an admin reads, translated
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Get the fields a reference of this kind has beside the one naming its kind
     *
     * @return list<FieldDescriptionInterface>
     */
    public function getFields(): array;
}
