<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Reference;

/**
 * One thing of the shop a menu could link to, as a search found it in one store view
 *
 * The reference is the whole of what a screen writes into the tree, the field naming the kind included, so a screen
 * adds a thing to a menu without knowing what a reference of that kind holds. The name is the thing's own in the
 * store view the search was for, and the path tells two things of the same name apart.
 *
 * @api
 */
interface ReferenceMatchInterface
{
    /**
     * Get the code of the kind of reference that found it, as the kind field of a reference names it
     *
     * @return string
     */
    public function getKind(): string;

    /**
     * Get the wording that kind reads under, translated
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Get the reference that links to it, ready to be written into a tree
     *
     * @return array<string, string|int> The field naming the kind, and the fields that kind takes
     */
    public function getReference(): array;

    /**
     * Get its own name in the store view the search was for
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get what tells it from another thing of the same name
     *
     * @return string Such as the category it stands under, or a page's identifier; '' when nothing does
     */
    public function getPath(): string;
}
