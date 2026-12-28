<?php
namespace GaussianSplatViewer;

return [
    'media_ingesters' => [
        'factories' => [
            'gaussian_splat_upload' => Service\IngesterFactory::class,
            'gaussian_splat_url' => Service\IngesterFactory::class,
        ],
    ],
    'media_renderers' => [
        'invokables' => ['gaussian_splat' => Media\Renderer\Splat::class],
    ],
];
