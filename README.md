# GaussianSplatViewer for Omeka S

Experimental Omeka S 4.x module for standard binary Gaussian PLY media. It uses Spark 2.3.1 and Three.js 0.180.0, with local dependencies and an isolated iframe, and offers saved viewpoints, reset, fullscreen and compact help.

## Status

Version 0.1.1-beta.1 is a private test build. URL ingestion, stored-file checksums, viewpoint selection, fullscreen and help were verified in Omeka S 4.2.1. The upload ingester uses Omeka’s uploader. Test the administrative form and device compatibility before deployment. This is not a measurement tool.

## Installation

Copy this folder to `modules/GaussianSplatViewer`, then install it in Omeka's Modules administration. Installation and upgrade leave global file policies unchanged. Review PLY handling with the administrator before ingest. Keep validation enabled. Avoid enabling generic binary uploads across the installation.

When editing an item, add media using **Gaussian splat (PLY upload)** or **Gaussian splat (PLY URL)**. Ordinary Upload media keep their existing renderer. The custom ingesters explicitly select this module, so it does not intercept all generic binary media or other viewers' PLY files.

The initial importer may supply a `viewpoints` array when using the URL ingester. Each view has `position`, `forward`, `up` (three finite numbers each), `distance`, `fov`, and an optional `label`. Without saved viewpoints the viewer frames the model bounds. A human-facing viewpoint editor is planned.

## Supported input

The prototype validates binary little-endian PLY containing one float32 Gaussian vertex element, position, opacity, scale, quaternion rotation and DC color attributes. It checks file size and rejects ordinary point clouds, mesh PLY and truncated payloads. Compressed PLY, SPLAT, SPZ and SOG are not accepted by these ingesters yet, even though Spark supports additional formats.

Model files must be served from the same origin as the viewer. A remote URL is an **ingest source**: Omeka downloads and stores the file before viewing. Every displayed scene therefore uses Omeka's stored copy. Dependencies do not require a runtime CDN.

## Verification

```sh
php tests/header.php
```

The checks cover a valid Gaussian file, an ordinary point cloud, a truncated Gaussian payload and a non-PLY file. For browser acceptance, check loading, viewpoint selection, orbit/pan/zoom, reset, fullscreen, keyboard help, a denied/missing file, and a browser without WebGL2.

## Access and preservation

Resource visibility follows Omeka. Protect original files at the web-server/file-delivery layer when hosting a private installation: a private resource flag alone does not secure a direct static-file URL. This module does not implement that authentication layer.

Maintain original capture datasets and training projects in managed research storage. Catalog source manifests, software/settings, scale evidence and output versions separately from the viewer. All sample fixtures in this module are synthetic. Private captures, source correspondence, site locations and catalog records belong outside this code repository.

## Contribution direction

A standalone 3DH Lab module repository can support installers, bug reports and format/device compatibility work. Initial release priorities are complete upload testing, viewpoint editing, loading progress, compressed viewing derivatives and accessible error fallbacks. Large-scene streaming and comparison interfaces should follow measured user needs.

## License and dependencies

Module code is MIT licensed. Spark and Three.js are MIT licensed; their license notices are preserved in `asset/vendor/`. `vendor-manifest.json` records dependency origins, versions and checksums.


## Private testing and rollback

Use Omeka S 4.2.1 with PHP 8.3 for the initial rehearsal. Verify the installation ZIP checksum and extract the named folder under modules. Back up the database, module directory, files and validation settings as a consistent set before upgrading. Replace the module directory and use the Modules screen to install or upgrade. Verify the original and thumbnail paths with an anonymous client. Private catalog visibility alone does not restrict static files. Keep restricted originals off any unprotected web root. Use trusted source URLs only.

To roll back, pause writes and restore the matched database and module snapshot. Restore file storage if media changed. Recheck existing renderers and file policies. Deactivation alone does not undo an import. Keep working copies of source media elsewhere.

## Checks

Run each PHP file under tests with PHP CLI, then run python3 package.py twice and compare SHA-256 digests. Only module runtime files, notices and documentation enter the install ZIP.

Upgrading from 0.1.0 leaves any earlier file-policy additions in place. Review them against a pre-installation backup before making changes. A generic MIME type may be detected on valid PLY files. Keep the import disabled if the file policy cannot accommodate it safely.
