# YSE Nodeform Ouroboros

## Introduction

This module takes people to the content list (`/admin/content`) after they save
a new YSE3 issue, instead of to the issue itself. It also ignores any
`destination` in the address of the form.

It only affects the form for adding content of the type `yse3_issue`. Editing
an existing issue, previewing, and all other content types work as usual.

The name comes from the first version, which returned to the form that had just
been saved.

## Requirements

- Drupal 11.5 or later, with the core Node module
- PHP 8.3 or later
- A content type with the machine name `yse3_issue`. Without it the module has
  no effect.

Sites on Drupal 10 should stay on version 0.5.1.

## Installation

Install as you would any custom Drupal module. If this repository is listed in
your project's `composer.json`:

```bash
composer require slattery/yse_nodeform_ouroboros:^3.0
drush pm:install yse_nodeform_ouroboros
```

## Configuration

There are no settings, and the content type is fixed in the code.

Give everyone who may create YSE3 issues the *Access the Content overview page*
permission. Without it their issue is saved, but the next page says "Access
denied".

With the core Help module installed, see also
`/admin/help/topic/yse_nodeform_ouroboros.adding_issues`.

## Maintainers

- [slattery](https://github.com/slattery)
