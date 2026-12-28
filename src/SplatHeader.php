<?php
namespace GaussianSplatViewer;

/** Accept standard float32 Gaussian PLY; ordinary point clouds require another viewer. */
class SplatHeader
{
    public static function inspect($filename)
    {
        $handle = fopen($filename, 'rb');
        if (!$handle) throw new \RuntimeException('Cannot read the uploaded file.');
        try {
            $raw = fread($handle, 65536);
        } finally {
            fclose($handle);
        }
        if (!preg_match('/\Aply\r?\n/', $raw)) throw new \RuntimeException('Expected a Gaussian PLY file.');
        if (!preg_match('/^end_header\r?$/m', $raw, $end, PREG_OFFSET_CAPTURE)) {
            throw new \RuntimeException('PLY header is missing or exceeds 64 KiB.');
        }
        $headerEnd = $end[0][1] + strlen($end[0][0]) + 1;
        $header = substr($raw, 0, $headerEnd);
        if (!preg_match('/^format binary_little_endian 1\.0\r?$/m', $header)) {
            throw new \RuntimeException('This prototype accepts standard binary little-endian Gaussian PLY only.');
        }
        if (!preg_match('/^element vertex ([1-9][0-9]*)\r?$/m', $header, $count)) {
            throw new \RuntimeException('PLY has no nonempty Gaussian vertex element.');
        }
        preg_match_all('/^element /m', $header, $elements);
        if (count($elements[0]) !== 1 || preg_match('/^property list /m', $header)) {
            throw new \RuntimeException('Expected one Gaussian vertex element without mesh faces.');
        }
        preg_match_all('/^property (\S+) (\S+)\r?$/m', $header, $properties, PREG_SET_ORDER);
        $names = [];
        foreach ($properties as $property) {
            if (!in_array($property[1], ['float','float32'], true)) {
                throw new \RuntimeException('This prototype expects float32 Gaussian attributes.');
            }
            $names[] = trim($property[2]);
        }
        $required = ['x','y','z','opacity','f_dc_0','f_dc_1','f_dc_2','scale_0','scale_1','scale_2','rot_0','rot_1','rot_2','rot_3'];
        if (array_diff($required, $names) || count($names) !== count(array_unique($names))) {
            throw new \RuntimeException('The PLY does not contain standard Gaussian attributes; it may be an ordinary point cloud.');
        }
        $vertices = (int) $count[1];
        if ($vertices > 20000000 || filesize($filename) !== $headerEnd + $vertices * count($names) * 4) {
            throw new \RuntimeException('Gaussian PLY payload size is invalid or exceeds the prototype limit.');
        }
        return ['schema' => 'gaussian-ply/1', 'vertices' => $vertices, 'properties' => count($names)];
    }
}
