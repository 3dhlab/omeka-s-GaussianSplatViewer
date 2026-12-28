<?php
namespace GaussianSplatViewer;

final class Viewpoints
{
    private static function check($ok)
    {
        if (!$ok) {
            throw new \InvalidArgumentException('Check the camera directions, distance, field of view and label.');
        }
    }

    private static function number($n)
    {
        self::check((is_float($n) || is_int($n)) && is_finite($n) && abs($n) <= 1e9);
        return (float) $n;
    }

    public static function validate($views)
    {
        self::check(is_array($views) && count($views) <= 64 && array_values($views) === $views);
        $clean = [];
        foreach ($views as $view) {
            self::check(is_array($view));
            $v = [];
            foreach (['position', 'forward', 'up'] as $key) {
                $a = $view[$key] ?? null;
                self::check(is_array($a) && array_keys($a) === [0, 1, 2]);
                $v[$key] = array_map([self::class, 'number'], $a);
                if ($key !== 'position') {
                    $length = sqrt(array_sum(array_map(function ($n) { return $n * $n; }, $v[$key])));
                    self::check($length > 1e-9);
                    foreach ($v[$key] as $i => $n) {
                        $v[$key][$i] = $n / $length;
                    }
                }
            }
            $dot = array_sum(array_map(function ($a, $b) { return $a * $b; }, $v['up'], $v['forward']));
            self::check(abs($dot) < 0.999999);
            $v['distance'] = self::number($view['distance'] ?? null);
            $v['fov'] = self::number($view['fov'] ?? null);
            self::check($v['distance'] > 0 && $v['fov'] > 0 && $v['fov'] < 180);
            $v['label'] = $view['label'] ?? '';
            self::check(is_string($v['label']) && strlen($v['label']) <= 256);
            $clean[] = $v;
        }
        return $clean;
    }
}
