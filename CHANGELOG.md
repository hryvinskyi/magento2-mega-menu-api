# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-12-22

### Added
- Service contracts for menus and their placement, versions, publishing now or at a set time, campaigns and the schedule.
- The stored tree of a menu with its changes, and the written menu that a storefront prints.
- The visit that display rules are asked about, and the visit a preview address may name.
- Extension points: kinds of reference and of block, product sources, checks of a draft and of the written menu, theme
  families and script adapters.
- Contracts for click counting, submenu openings, search words, suggestions and the proposals of a language model.
- Export and import with the choice for each missing link, and a contract for each group of the module's settings.
- The preview protocol, `frontend/preview-protocol/src/protocol.ts`: the messages between the editor and the preview frame,
  shipped as source that the browser builds bundle.
- Composer suggests `hryvinskyi/magento2-mega-menu`.
