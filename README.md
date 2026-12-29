# GaussianSplatViewer for Omeka S

Explore reconstructed scenes inside Omeka S. Orbit, pan and zoom, return to a saved viewpoint or open the scene in fullscreen. The viewer uses WebGL2 and loads the full scene into memory.

[**0.1.1-beta.1**](https://github.com/3dhlab/omeka-s-GaussianSplatViewer/releases/tag/0.1.1-beta.1) · Omeka S 4.2.1 · PHP 8.3 · Desktop Chrome · [MIT](LICENSE)

## Install

1. [Download the module ZIP](https://github.com/3dhlab/omeka-s-GaussianSplatViewer/releases/download/0.1.1-beta.1/GaussianSplatViewer-0.1.1-beta.1.zip) and verify its [checksum](https://github.com/3dhlab/omeka-s-GaussianSplatViewer/releases/download/0.1.1-beta.1/SHA256SUMS).
2. Extract it so `modules/GaussianSplatViewer/Module.php` exists. Back up the installation before replacing an existing module.
3. Open **Admin → Modules** and choose **Install** or **Upgrade**.

## Add a scene

1. Confirm your administrator permits Gaussian PLY files. Keep upload validation enabled.
2. Choose **Media → Gaussian splat (PLY upload)** or **Gaussian splat (PLY URL)**. Add one file at a time. Ordinary Upload keeps the standard file renderer.
3. Save and open the media page. Drag to orbit, right-drag to pan, scroll to zoom and select **Reset view** to return to the initial camera.

Use a binary little-endian Gaussian PLY with float32 attributes. Meshes, ordinary point clouds and compressed formats are unsupported. Verify scale independently.

## Private collections

The viewer uses bundled libraries and same-origin media. Use trusted sources for URL ingestion. Protect storage separately and check that signed-out requests for private originals and thumbnails fail, including byte ranges.

[Technical guide](docs/guide.md) · [Contributing](docs/CONTRIBUTING.md) · [Security](docs/SECURITY.md) · [Changes](docs/CHANGELOG.md)
