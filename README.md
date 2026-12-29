# GaussianSplatViewer for Omeka S

Explore reconstructed scenes inside Omeka S. Orbit, pan and zoom, return to a saved viewpoint or open the scene in fullscreen. The viewer uses WebGL2 and loads the full scene into memory.

**0.1.1-beta.1** · MIT · Tested with Omeka S 4.2.1, PHP 8.3 and desktop Chrome

## Install

Use the module ZIP from [Releases](https://github.com/3dhlab/omeka-s-GaussianSplatViewer/releases) when available, or run `python3 package.py` from a source checkout. Verify the checksum and extract the folder so `modules/GaussianSplatViewer/Module.php` exists. In **Admin → Modules**, choose **Install** or **Upgrade**. Back up the database, files, settings and modules together before upgrading.

## Add a scene

1. Confirm your administrator permits Gaussian PLY files. Keep upload validation enabled.
2. Choose **Media → Gaussian splat (PLY upload)** or **Gaussian splat (PLY URL)**. Add one file at a time. Ordinary Upload keeps the standard file renderer.
3. Save and open the media page. Drag to orbit, right-drag to pan, scroll to zoom and select **Reset view** to return to the initial camera.

Use a binary little-endian Gaussian PLY with float32 attributes. Meshes, ordinary point clouds and compressed formats are unsupported. Verify scale independently.

## Before sharing

The viewer uses bundled libraries and same-origin media. Use trusted sources for URL ingestion. Protect storage separately and check that signed-out requests for private originals and thumbnails fail, including byte ranges.

[Technical guide](docs/guide.md) · [Contributing](CONTRIBUTING.md) · [Security](SECURITY.md) · [Changes](CHANGELOG.md) · [License](LICENSE)
