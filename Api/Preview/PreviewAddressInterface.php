<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Preview;

use Hryvinskyi\MegaMenuApi\Api\Data\Preview\PreviewVisitInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\InvalidPreviewVisitException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * The address at which the draft of a menu is shown as the storefront would show it
 *
 * A screen that edits a menu shows the storefront's own render of the draft, and it needs the address of that
 * render. The address is signed with the secret of the installation and has an end to its life, so that it is no
 * standing invitation to read an unpublished draft once it has been in a browser's history or a proxy's log, and
 * every fact it carries is covered by the signature. Writing one neither writes nor reads a menu.
 *
 * An address may name the visit the draft is rendered as — a customer group, a day, a page type, a category and a CMS
 * page — and the render then shows what that visit is shown. Without one it is the plainest visit there is: the
 * store view's default customer group on the store's today, on no particular page.
 *
 * Only the module that owns the render answers such an address, and only that module can write one; a shop that
 * does not install it has no implementation, and a screen that shows the draft says so instead.
 *
 * @api
 */
interface PreviewAddressInterface
{
    /**
     * Get the address at which a menu's draft is shown for a store view
     *
     * @param int $menuId
     * @param int $storeId The store view the draft is shown for, with its catalogue's names and addresses
     * @param string $editorOrigin The origin of the document that shows the render — the scheme, the host and the
     *        port, such as `https://shop.test:8443` — which is where the render tells that document what a visitor
     *        did in it
     * @param PreviewVisitInterface|null $as The visit the draft is rendered as; null for the plainest one
     * @return string
     * @throws InvalidPreviewVisitException When the visit is one no page view could be: a customer group that is no
     *         group, a day the calendar does not have, a page type no module lists, a category that is no id, or a
     *         CMS page identifier with a character no identifier holds
     * @throws NoSuchEntityException When the shop has no such store view
     */
    public function urlOf(
        int $menuId,
        int $storeId,
        string $editorOrigin,
        ?PreviewVisitInterface $as = null
    ): string;
}
