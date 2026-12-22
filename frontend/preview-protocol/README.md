# The mega menu's preview protocol

A published contract of `hryvinskyi/magento2-mega-menu-api`, in TypeScript: the messages the menu's editor and the render of a draft in its preview frame post to each other, both ways.

`src/protocol.ts` names:

- `PREVIEW_CHANNEL`, the channel every message carries (`hryvinskyi:mega-menu-preview`);
- the shape of each message, as the unions `FromThePreview` (frame → editor) and `ToThePreview` (editor → frame);
- a builder for each message: `ready`, `partClicked`, `submenuShown`, `partsHidden`, `addBlockAsked`, `drawn`, `barItemPicked`, `show`, `cancel`, `open`, `outline`, `mode`, `phone`, `figures`;
- a reader for each direction, `readFromThePreview(unknown)` and `readToThePreview(unknown)`. A reader answers the message, built again from its fields, or null for anything else: another channel, a name of the other direction or of none, a missing field or a field of another type.

The editor sends `cancel()` when a pending draft becomes obsolete. The frame keeps the visible menu and discards any pending fetch or paint without reporting hidden parts or a drawing outcome.

`figures(open, entries)` shows the menu under figures. `open` is the click key of the bar item whose submenu is open (null for none), and each entry is `{top, link, text, share}`: the click keys of the bar item and of the link inside it (`data-mm-key`, `data-mm-link`; the same key twice is the bar item's own figure), the figure as text, and its share of the largest from 0 to 1, or null for a figure without a drawn length. Each message replaces the one before, and an empty list draws no figure. From the first one on the frame hears no hover and draws nothing of the editor: only `open` decides which submenu is open. A click on a bar item answers `barItemPicked(key)`, and the other side sends the figures that belong to it.

The protocol holds no wording and touches no page. Which origin and which window may post is each side's own check, made before it reads.

## Who builds it

The folder ships source, not a built file. A workspace that speaks the protocol maps the specifier `Hryvinskyi_MegaMenuApi/preview-protocol` to `src/protocol.ts` in its `tsconfig.json`, with one candidate for each layout the package can be installed in (beside the module in `app/code`, or under `vendor/hryvinskyi/magento2-mega-menu-api`), and its esbuild build bundles it. A change of a message is made here; then every workspace that maps it is built again.

## Checks

```bash
npm install
npm run check   # the type check; the protocol once more without Node's types
npm test        # the readers' table, both directions
```
