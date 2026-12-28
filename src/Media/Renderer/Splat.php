<?php
namespace GaussianSplatViewer\Media\Renderer;

use Omeka\Media\Renderer\RendererInterface;
use Omeka\Api\Representation\MediaRepresentation;
use Laminas\View\Renderer\PhpRenderer;

class Splat implements RendererInterface
{
    public function render(PhpRenderer $view, MediaRepresentation $media, array $options = [])
    {
        if (!$media->userIsAllowed('read') || !$media->hasOriginal()) {
            return '';
        }
        $data = $media->mediaData();
        $config = ['url' => $media->originalUrl(), 'title' => $media->displayTitle(), 'viewpoints' => $data['viewpoints'] ?? []];
        $url = $view->assetUrl('viewer.html', 'GaussianSplatViewer') . '#' . rawurlencode(json_encode($config));
        return '<iframe src="' . $view->escapeHtmlAttr($url) . '" title="' . $view->escapeHtmlAttr($media->displayTitle())
            . '" loading="lazy" allow="fullscreen" allowfullscreen style="width:100%;height:560px;border:0;border-radius:8px;background:#172027"></iframe>';
    }
}
