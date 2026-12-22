<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Exception;

/**
 * A visit no page view could be, refused when an address for a draft's render is written
 *
 * Names the fact of the visit that is wrong, so that the screen that asked can say which of its choices it was.
 *
 * @api
 */
class InvalidPreviewVisitException extends \InvalidArgumentException
{
    /**
     * The facts of a visit, as PreviewVisitInterface names them
     */
    public const CUSTOMER_GROUP = 'customerGroupId';
    public const DATE = 'date';
    public const PAGE_TYPE = 'pageType';
    public const CATEGORY = 'categoryId';
    public const CMS_PAGE = 'cmsPage';

    /**
     * @param string $fact One of the constants of this class
     * @param string $message
     */
    public function __construct(private readonly string $fact, string $message)
    {
        parent::__construct($message);
    }

    /**
     * Get the fact of the visit that is wrong
     *
     * @return string One of the constants of this class
     */
    public function getFact(): string
    {
        return $this->fact;
    }
}
