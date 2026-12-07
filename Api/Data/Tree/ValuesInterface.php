<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Tree;

/**
 * The fields of one part, or of one object nested in a part, read by type
 *
 * A typed getter answers its default when the field is absent; the tree parser has already refused a field of the
 * wrong type, so a reader never meets one.
 *
 * @api
 */
interface ValuesInterface
{
    /**
     * Whether a field is present
     *
     * @param string $key
     * @return bool
     */
    public function has(string $key): bool;

    /**
     * Read a text field
     *
     * @param string $key
     * @param string $default What an absent field reads as
     * @return string
     */
    public function text(string $key, string $default = ''): string;

    /**
     * Read a whole-number field
     *
     * @param string $key
     * @param int $default What an absent field reads as
     * @return int
     */
    public function number(string $key, int $default = 0): int;

    /**
     * Read a yes-or-no field
     *
     * @param string $key
     * @param bool $default What an absent field reads as
     * @return bool
     */
    public function flag(string $key, bool $default = false): bool;

    /**
     * Read a nested object
     *
     * @param string $key
     * @return ValuesInterface An empty one when the field is absent
     */
    public function child(string $key): ValuesInterface;

    /**
     * Read a list of nested objects
     *
     * @param string $key
     * @return list<ValuesInterface> Empty when the field is absent
     */
    public function children(string $key): array;

    /**
     * Read an object of texts, such as a title per store view
     *
     * @param string $key
     * @return array<string, string> Empty when the field is absent
     */
    public function texts(string $key): array;

    /**
     * Get the names of the fields present
     *
     * @return list<string>
     */
    public function keys(): array;

    /**
     * Get the fields as they are stored
     *
     * @return array<string, mixed> Decoded JSON: texts, numbers, flags, lists and objects, nested
     */
    public function toArray(): array;
}
