# Change Log

## 1.2.0 - 2026-11-30

### Added

- Added IccProfile preservation to GD driver. (Requires ExifTool to be installed.)
- Added Strip and orientation function to GD driver to match Imagick.
- Added Background function.
- Added getFile() and setFile() methods to ImageInterface.

### Changed

- MimeType methods have been renamed to MediaType.
- Crop method can now take null values for X and Y.

### Fixed

- Fixed errors that arose in functions from null background color.
- Fixed bad Driver getParam calls.
- Fixed PHP deprecation issues.
- Fixed GD resize function not using Fit and Scale enum values.
- Fixed Imagick not updating page size after crop and rotate operations.

## 1.1.0 - 2025-08-08

### Added

- Added getImage() function to Image as shortcut to getDriver()-\>getImage().
- Added close() function to Image as shortcut to setHandle(null).
- Added more image param override options for each driver image format.
- Driver now extends AbstractDriver utility class.

### Fixed

- Fixed PNG compression level option in Imagick driver.

## 1.0.1 - 2023-07-15

### Fixed

- Fixed missing semicolon in use statement of Imagick GrayscaleFunction.

## 1.0.0 - 2023-04-22

Initial release.
