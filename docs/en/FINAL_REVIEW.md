# Final review

## Fixed
- src/Control/BuildController.php: `Config::modify()->set('SSViewer', ...)` now uses `SSViewer::class` (SS6 config requires the FQCN).
- src/Control/BuildController.php: added `init()` requiring ADMIN permission (the controller, including the `debug` action, was publicly accessible).
- src/Control/BuildController.php: `loadtemplate` now only instantiates DataObject subclasses (was any class from a request var).

## ⚠️ Upgrade work still to do
- src/Control/BuildController.php: `debug` action (print_r/die) remains; consider removing. 
