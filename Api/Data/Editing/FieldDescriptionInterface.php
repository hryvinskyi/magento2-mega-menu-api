<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Editing;

/**
 * One field of a part, as the kind that owns it describes it to a screen
 *
 * What the field holds is its type; the limits below belong to the types that have them, and every other type
 * answers nothing for them. The description is neutral about the screen: it says a text of at most 40 characters,
 * never an input 40 characters wide. What a field means is the wording of the module that owns the kind.
 *
 * A description says what the kind's own check demands, and no more: a field the check accepts in a written form no
 * type carries — a path below the media folder, an identifier, an attribute code — is described as a text, and the
 * form itself is refused by the engine, which names the field.
 *
 * @api
 */
interface FieldDescriptionInterface
{
    /**
     * Get the name the field is kept under in the part's own fields
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get the wording an admin reads, translated
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Get the wording of the section of a part's form the field stands in, translated
     *
     * Empty for the section a screen prints with no heading of its own, which is where a field names no section.
     * Empty as well for a field standing inside a record: such a field is drawn where the record it belongs to is,
     * and so stands in that record's own section.
     *
     * @return string
     */
    public function getGroup(): string;

    /**
     * Get what the field holds
     *
     * @return FieldType
     */
    public function getType(): FieldType;

    /**
     * Whether a part of the kind is refused without this field
     *
     * A required field the kind gives no starting value for is one the person chooses; until they have, the engine
     * refuses to save the tree and names the field.
     *
     * @return bool
     */
    public function isRequired(): bool;

    /**
     * Get the most characters a text may have
     *
     * @return int|null Null for a field of any other type, and for a text of any length
     */
    public function getMaxLength(): ?int;

    /**
     * Get the smallest whole number the field takes
     *
     * @return int|null Null for a field of any other type, and where nothing bounds it below
     */
    public function getMinimum(): ?int;

    /**
     * Get the largest whole number the field takes
     *
     * @return int|null Null for a field of any other type, and where nothing bounds it above
     */
    public function getMaximum(): ?int;

    /**
     * Get the values the field offers
     *
     * @return list<FieldChoiceInterface> Empty for a field of any other type
     */
    public function getChoices(): array;

    /**
     * Get the codes of the kinds of reference the field accepts
     *
     * @return list<string> Empty for a field of any other type
     */
    public function getReferenceKinds(): array;

    /**
     * Get the fields of one record the field holds
     *
     * @return list<FieldDescriptionInterface> Empty for a field that holds no record
     */
    public function getFields(): array;

    /**
     * Get the field of a record that says which thing the record stands for
     *
     * A record of a list is found by it rather than by where it stands, so a record keeps its meaning when the list
     * is written again in another order.
     *
     * @return string|null Null for a field that holds no list of records
     */
    public function getKeyField(): ?string;
}
