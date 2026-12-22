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
 * What a kind of part says about itself, so a screen can edit a part of it without knowing the kind
 *
 * A screen reads the fields to draw a form, the places to decide where a part may be dropped, and the starting
 * values to create one. Everything here agrees with what the same kind demands of a part: a field this says is
 * required is a field the kind refuses a part without, and a place this names is a place the kind accepts.
 *
 * @api
 */
interface KindDescriptionInterface
{
    /**
     * Get the kind's code, as the `k` field of a part names it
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
     * Get the name of the glyph a screen draws a part of this kind with
     *
     * One of the names the admin's own icon set knows. Empty for a kind with no glyph of its own, whose rows a
     * screen then draws with the space for one left empty.
     *
     * @return string
     */
    public function getIcon(): string;

    /**
     * Get the fields a part of this kind has
     *
     * The fields stand in named sections of a part's form, in the order they are listed: a section opens where the
     * first field names it and closes where the next field names another, and no later field returns to it.
     *
     * @return list<FieldDescriptionInterface>
     */
    public function getFields(): array;

    /**
     * Get the fields of a part's own design
     *
     * They are kept together under the part's field `ds`, apart from the fields above, and each stands in a named
     * section as those do. Two fields may share a name when their conditions tell them apart: a value is then
     * checked by the one whose condition holds.
     *
     * @return list<FieldDescriptionInterface> Empty for a kind whose parts have no design of their own
     */
    public function getDesignFields(): array;

    /**
     * Get the places a part of this kind may stand in
     *
     * @return list<Place>
     */
    public function getPlaces(): array;

    /**
     * Get the place the parts inside it stand in
     *
     * @return Place|null Null when it holds no part, or when the field named below decides
     */
    public function getPlaceOfChildren(): ?Place;

    /**
     * Get the field whose value names what opens under the part
     *
     * Where a kind answers one, the place of its children and what a new one holds come from the submenu that
     * field's value names rather than from this description.
     *
     * @return string|null Null for a kind whose children's place does not depend on a field
     */
    public function getSubmenuField(): ?string;

    /**
     * Get the fields a new part of this kind starts with
     *
     * @return array<string, mixed> Field name → its value in the stored form
     */
    public function getStartingValues(): array;

    /**
     * Get the codes of the kinds a new part of this kind starts out holding
     *
     * Each one starts with its own starting values.
     *
     * @return list<string>
     */
    public function getStartingChildren(): array;
}
