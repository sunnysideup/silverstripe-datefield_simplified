## Fixed
- composer.json: require `silverstripe/framework ^6.0` and `silverstripe/userforms ^7.0` (userforms is used but was only implied by the recipe).
- src/SimpleDateField_Editable.php: `Config::modify()->update()` replaced with `->set()` (update removed in SS6).
- src/SimpleDateFieldController.php: ajaxvalidation reflected user input as HTML (XSS); now sent as `application/json` with nosniff, and reads input via the request.

## ⚠️ Upgrade work still to do
- src/SimpleDateField_Editable.php: `Icon()` points at a userforms image path that may not exist in userforms 7; `getFieldConfiguration()` should be checked against the userforms 7 API.
- tests/DatefieldSimplifiedTest.php: not reviewed in depth.
