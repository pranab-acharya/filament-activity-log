<div class="filament-hidden">

![Header](https://raw.githubusercontent.com/noxoua/filament-activity-log/main/docs/assets/images/screenshot.png)

# Filament Activity Log

</div>

 [📚 Full documentation](https://noxoua.github.io/filament-activity-log/)

## Introduction

[![Latest Version on Packagist](https://img.shields.io/packagist/v/noxoua/filament-activity-log.svg?include_prereleases)](https://packagist.org/packages/noxoua/filament-activity-log)
[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg)](LICENSE.md)
![GitHub Workflow Status](https://img.shields.io/github/actions/workflow/status/noxoua/filament-activity-log/code-style.yml?branch=main&label=Code%20style&style=flat-square)
[![Total Downloads](https://img.shields.io/packagist/dt/noxoua/filament-activity-log.svg)](https://packagist.org/packages/noxoua/filament-activity-log)

This package is an add-on for simplified activity logging based on [`spatie/laravel-activitylog`](https://github.com/spatie/laravel-activitylog) package. This package also includes a page for viewing activity logs.

The viewing page was copied from [`pxlrbt/filament-activity-log`](https://filamentphp.com/plugins/pxlrbt-activity-log) package and slightly modernized. If you only need the page for viewing activity logs, without additional functionality, use this package - [`pxlrbt/filament-activity-log`](https://filamentphp.com/plugins/pxlrbt-activity-log)

## Compatibility

| Package | Filament | Laravel | PHP |
|---------|----------|---------|-----|
| `3.x` (this line) | 4.x | 11.28 / 12 / 13 | 8.2+ |
| `2.x` | 3.x | 10 / 11 / 12 | 8.0+ |

## Upgrading from 2.x (Filament 3)

Filament 3 is no longer supported. Upgrade your application to Filament 4 first (see the [Filament upgrade guide](https://filamentphp.com/docs/4.x/upgrade-guide)), then:

```bash
composer require noxoua/filament-activity-log:^3.0
```

- `Logger`, `ResourceLogger`, `Field`, `Types\BooleanEnum`, `Pages\Concerns\HasLogger` and `Extensions\LogActions` keep their public API, and the data written to `activity_log` is unchanged, so existing activities still render.
- The package now requires `malzariey/filament-daterangepicker-filter` `^4.0` and `spatie/laravel-activitylog` `^4.12`.
- `Pages\ListActivities` (the activities page) is built on the Filament 4 schema API. If you extend it, update your overrides: `protected static string $view` is now `protected string $view`, `protected static ?string $navigationIcon` is now `protected static string | BackedEnum | null $navigationIcon`, and `form(Form $form): Form` is now `form(Schema $schema): Schema`. It no longer uses Filament's table pagination trait; `getTableRecordsPerPageSelectOptions()` and `getDefaultTableRecordsPerPageSelectOption()` still work.
- The `x-filament-tables::*` Blade components used by the published views no longer exist in Filament 4. If you published the package views, re-publish them.
- Compiled assets (`resources/dist`) were rebuilt with Tailwind CSS 4.

## Contributing

Please see [CONTRIBUTING](https://raw.githubusercontent.com/noxoua/filament-activity-log/main/.github/CONTRIBUTING.md) for details.

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
