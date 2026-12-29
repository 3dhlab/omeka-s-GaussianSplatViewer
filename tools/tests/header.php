<?php
require dirname(__DIR__, 2) . '/src/SplatHeader.php';
use GaussianSplatViewer\SplatHeader;
$names = ['x','y','z','opacity','f_dc_0','f_dc_1','f_dc_2','scale_0','scale_1','scale_2','rot_0','rot_1','rot_2','rot_3'];
$header = "ply\nformat binary_little_endian 1.0\nelement vertex 1\n";
foreach ($names as $name) $header .= "property float $name\n";
$valid = $header . "end_header\n" . str_repeat(pack('g', 1.0), count($names));
$path = tempnam(sys_get_temp_dir(), 'splat-test-');
try {
    file_put_contents($path, $valid);
    if (SplatHeader::inspect($path)['vertices'] !== 1) throw new RuntimeException('Valid Gaussian rejected');
    foreach ([substr($valid, 0, -4), "ply\nformat binary_little_endian 1.0\nelement vertex 1\nproperty float x\nproperty float y\nproperty float z\nend_header\n".str_repeat(pack('g', 1.0), 3), 'not a PLY'] as $bad) {
        file_put_contents($path, $bad);
        try { SplatHeader::inspect($path); throw new LogicException('Invalid input accepted'); }
        catch (RuntimeException $expected) {}
    }
    echo "Gaussian, ordinary point-cloud, truncated-file and non-PLY checks passed.\n";
} finally { unlink($path); }
