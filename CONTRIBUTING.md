# Contributing to Feed Post Bot

Thank you for your interest in contributing to **Feed Post Bot**! This guide covers setting up the repository for local development.

> **Note:** End users installing the extension on a live board should download the pre-packaged release archive from the [GitHub Releases](https://github.com/vinny/feedpostbot/releases/latest) page, which already includes all production dependencies.

## Development Setup

### 1. Clone the Repository
Clone the repository into your local phpBB 3.3.x installation under `ext/ger/feedpostbot`:

```bash
git clone https://github.com/vinny/feedpostbot.git phpBB_root/ext/ger/feedpostbot
cd phpBB_root/ext/ger/feedpostbot
```

### 2. Install Dependencies
Because `vendor/` is excluded from version control, you must install the required Composer dependencies (`simplepie/simplepie`) locally:

```bash
composer install --no-dev --optimize-autoloader
```

### 3. Enable the Extension
Enable **Feed post bot** in your local phpBB board via **ACP → Customise → Extension Management → Extensions**, or via CLI:

```bash
php bin/phpbbcli.php extension:enable ger/feedpostbot
```

## Coding Standards & Testing

- Follow the official [phpBB 3.3 Coding Guidelines](https://area51.phpbb.com/docs/33x/coding-guidelines.html) (tabs for indentation, Allman braces, `else if`, Unix LF line endings, no trailing whitespace).
- All pull requests targeting `main` and pushes to `dev/*` branches automatically run the phpBB extension test suite (PHPUnit and EPV) via GitHub Actions.

## Submitting Pull Requests

1. Create a feature or fix branch from `main` (e.g. `dev/my-feature`).
2. Keep commits focused and clear.
3. Open a Pull Request against `main` and ensure all GitHub Actions checks pass.
