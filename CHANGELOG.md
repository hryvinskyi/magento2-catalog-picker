# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-12-27

### Added
- A window that chooses products: search by name and SKU in pages of 40, picks in an order that can be changed, or one
  pick alone.
- A window that chooses categories: a tree with search, with the same picks.
- The windows open over a page that has dialogs of its own: no id in a window is ever one of the page's.
- `PickerConfigInterface`: gives an admin page the configuration of the windows, with their addresses, texts and icons.
- `ProductsInterface` and `CategoriesInterface`: read what the windows show, in a store view or by default.
- Admin endpoints that only read. The access rules that open each window are a list other modules add theirs to.
