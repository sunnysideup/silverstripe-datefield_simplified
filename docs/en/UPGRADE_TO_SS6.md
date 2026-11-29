# Upgrade to Silverstripe CMS 6

## Manual follow-up required

**🚨 CRITICAL REVIEW REQUIRED: `SimpleDateField_Editable::Icon()` points at a userforms image path that may not exist in userforms 7. Check that the icon resolves, otherwise the field shows a broken image in the UserForms editor.**

**🚨 CRITICAL REVIEW REQUIRED: `SimpleDateField_Editable::getFieldConfiguration()` has not been checked against the userforms 7 `EditableFormField` API. Verify it still works and returns the expected fields.**

**🚨 CRITICAL REVIEW REQUIRED: `tests/DatefieldSimplifiedTest.php` has not been reviewed in depth. Run and update the tests before relying on this upgrade.**

## Requirements

⚠️ BREAKING CHANGE: `composer.json` no longer requires `silverstripe/recipe-cms` (`^4.0 || ^5.0`). It now requires:

- `silverstripe/framework: ^6.0`
- `silverstripe/userforms: ^7.0`

Projects must be on Silverstripe 6 and UserForms 7. SS4/SS5 are no longer supported by this version. If your project relied on this module to pull in the rest of the CMS, require `silverstripe/cms` (or your recipe) explicitly.

## API changes

### `SimpleDateField_Editable`: `Config::modify()->update()` replaced with `->set()`

`update()` was removed in SS6. The module now uses `set()` for `SimpleDateField` settings: `placeholder_value`, `default_fancy_date_format` and `month_before_day`.

- Replace `Config::modify()->update(SimpleDateField::class, ...)` with `->set(...)` in any project code that subclasses or copies this behaviour.
- `set()` overwrites rather than merges. These are scalar values, so there is no change in behaviour for them. Check any custom array-type config you migrate in the same way.

## Security

### `SimpleDateFieldController::ajaxvalidation()` no longer reflects raw input as HTML

The previous version echoed user input from `$_GET['value']` with no content type, which allowed XSS. Now:

- The `value` parameter is read via `$request->getVar('value')`. Non-string values (e.g. `?value[]=x`) are treated as empty.
- The response is sent with `Content-Type: application/json; charset=utf-8` and `X-Content-Type-Options: nosniff`.

⚠️ BREAKING CHANGE: Any custom JavaScript or integration that consumed this endpoint as HTML or plain text must handle `application/json`.

**🚨 CRITICAL REVIEW REQUIRED: the method still returns the raw result of `ConverToFancyDate()`. Confirm that this is valid JSON (e.g. a quoted string). If it is a bare string, JSON parsers on the client will fail, and the endpoint should return `json_encode()` output.**

## Housekeeping

- `.agents/` added to `.gitignore`.
- `docs/en/FINAL_REVIEW.md` added with the upgrade review notes. Delete it once the follow-up items above are resolved.
