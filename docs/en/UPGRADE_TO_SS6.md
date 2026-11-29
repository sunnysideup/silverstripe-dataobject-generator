# Upgrade to Silverstripe CMS 6

## Requirements

⚠️ BREAKING CHANGE: Silverstripe 4 and 5 are no longer supported.

- Update `composer.json`: `silverstripe/framework` changes from `^4.0 || ^5.0` to `^6.0`.
- Projects on SS4/SS5 must stay on the previous module release.

## Class namespace changes

⚠️ BREAKING CHANGE: Update any project code that extends, type-hints or imports these classes.

| Old | New |
|---|---|
| `SilverStripe\ORM\ArrayList` | `SilverStripe\Model\List\ArrayList` |
| `SilverStripe\View\ArrayData` | `SilverStripe\Model\Data\ArrayData` |
| `SilverStripe\View\ViewableData` | `SilverStripe\Model\ModelData` |

Affected module classes:

- `Sunnysideup\BuildDataObject\View\ClassObject` now extends `ModelData` instead of `ViewableData`. ⚠️ BREAKING CHANGE for subclasses and for code relying on its parent type.
- `Sunnysideup\BuildDataObject\View\NewDataObject` still extends `ArrayData`, now from the new namespace.
- `KeyArrayFormData` and `KeyValueArrayFormData` (`Api\FormData\Parts`) now use the new `ArrayList` and `ArrayData`.

## Config

- ⚠️ BREAKING CHANGE: SS6 config requires fully qualified class names. `Config::modify()->set('SSViewer', ...)` becomes `Config::modify()->set(SSViewer::class, ...)`. Apply this to any of your own `Config::modify()` calls that use short class names. In this module it affects `source_file_comments` in `BuildController`.

## Security changes

⚠️ BREAKING CHANGE: `BuildController` now requires the `ADMIN` permission.

- A new `init()` calls `Security::permissionFailure()` for users without `ADMIN`. Before, the controller was publicly accessible.
- Grant `ADMIN` to anyone who needs the generator, or override `init()` in a subclass.
- `loadtemplate` now accepts only `DataObject` subclasses in the `classname` request variable. Before, it instantiated any class. Requests with other class names are now ignored.

**🚨 CRITICAL REVIEW REQUIRED: the `debug` action in `BuildController` still exists and uses `print_r`/`die`. It is now behind `ADMIN`, but remove it before deploying to production.**

## Housekeeping

- `.agents/` is added to `.gitignore`.
- `docs/en/FINAL_REVIEW.md` is added with the review notes for this upgrade.

## Follow-up checklist

- **🚨 CRITICAL REVIEW REQUIRED: the diff contains no SS6 test run or functional verification. Load the controller in a browser as an admin and complete all steps (form, `loadtemplate`, `results`) to confirm the new `ModelData`/`ArrayData` classes work in the templates.**
- **🚨 CRITICAL REVIEW REQUIRED: the automated namespace rewrite left stray blank lines between `use` statements in four files (`KeyArrayFormData`, `KeyValueArrayFormData`, `ClassObject`, `NewDataObject`). Tidy them and re-sort the imports. This does not affect behaviour.**
- Search your own code and templates for `SilverStripe\ORM\ArrayList`, `SilverStripe\View\ArrayData` and `ViewableData`. Replace them as per the table above.
