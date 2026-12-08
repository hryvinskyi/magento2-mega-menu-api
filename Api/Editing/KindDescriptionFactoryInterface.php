<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Editing;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\FieldDescriptionInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Editing\KindDescriptionInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Editing\ReferenceDescriptionInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Editing\SubmenuDescriptionInterface;
use Hryvinskyi\MegaMenuApi\Api\Tree\Place;

/**
 * Creates the description a kind answers with; each method only creates one description from its arguments
 *
 * Starting values travel inside an array to the factory the container generates, which reads a member named
 * `instance` or `argument` as wiring of its own: a field of a part is never named either of those.
 *
 * @api
 */
interface KindDescriptionFactoryInterface
{
    /**
     * The description of a kind of part that gives the menu its shape
     *
     * @param string $code
     * @param string $label Translated
     * @param string $icon The glyph a screen draws a part of the kind with; empty for a kind with none of its own
     * @param list<FieldDescriptionInterface> $fields
     * @param list<Place> $places The places a part of the kind may stand in
     * @param Place|null $placeOfChildren Null when it holds no part, or when the submenu field decides
     * @param array<string,mixed> $startingValues Field name → its value in the stored form
     * @param list<string> $startingChildren The codes of the kinds a new one starts out holding
     * @param string|null $submenuField The field whose value names what opens under the part
     * @return KindDescriptionInterface
     */
    public function kind(
        string $code,
        string $label,
        string $icon,
        array $fields,
        array $places,
        ?Place $placeOfChildren = null,
        array $startingValues = [],
        array $startingChildren = [],
        ?string $submenuField = null
    ): KindDescriptionInterface;

    /**
     * The description of a kind of block, which stands in a column
     *
     * @param string $code
     * @param string $label Translated
     * @param string $icon The glyph a screen draws a block of the kind with; empty for a kind with none of its own
     * @param list<FieldDescriptionInterface> $fields
     * @param Place|null $placeOfChildren Null for a block that holds no part
     * @param array<string,mixed> $startingValues Field name → its value in the stored form
     * @return KindDescriptionInterface
     */
    public function block(
        string $code,
        string $label,
        string $icon,
        array $fields,
        ?Place $placeOfChildren = null,
        array $startingValues = []
    ): KindDescriptionInterface;

    /**
     * The description of one shape of submenu
     *
     * @param string $code
     * @param string $label Translated
     * @param list<Place> $places The places an item may open it from
     * @param int|null $maxDepth It opens while fewer than this many parts stand above the item; null for any depth
     * @param list<string> $requiredFields The fields the item needs besides its own required ones
     * @param Place|null $placeOfChildren Null when nothing opens under the item
     * @param list<string> $startingChildren The codes of the kinds the item starts out holding
     * @return SubmenuDescriptionInterface
     */
    public function submenu(
        string $code,
        string $label,
        array $places,
        ?int $maxDepth = null,
        array $requiredFields = [],
        ?Place $placeOfChildren = null,
        array $startingChildren = []
    ): SubmenuDescriptionInterface;

    /**
     * The description of one kind of reference
     *
     * @param string $code
     * @param string $label Translated
     * @param list<FieldDescriptionInterface> $fields Beside the one naming the kind
     * @return ReferenceDescriptionInterface
     */
    public function referenceKind(string $code, string $label, array $fields = []): ReferenceDescriptionInterface;
}
