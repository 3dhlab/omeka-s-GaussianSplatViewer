<?php
namespace GaussianSplatViewer\Media\Ingester;

use Omeka\Api\Request;
use Omeka\Entity\Media;
use Omeka\Stdlib\ErrorStore;
use Laminas\Uri\Http;
use GaussianSplatViewer\SplatHeader;

class Url extends \Omeka\Media\Ingester\Url
{
    public function getLabel() { return 'Gaussian splat (PLY URL)'; }
    public function getRenderer() { return 'gaussian_splat'; }

    public function ingest(Media $media, Request $request, ErrorStore $errors)
    {
        $data = $request->getContent();
        $uri = new Http($data['ingest_url'] ?? '');
        if (!$uri->isValid() || !$uri->isAbsolute() || !in_array($uri->getScheme(), ['http','https'], true)) {
            $errors->addError('error', 'A valid HTTP(S) Gaussian PLY URL is required.');
            return;
        }
        try {
            $views = \GaussianSplatViewer\Viewpoints::validate($data['viewpoints'] ?? []);
        } catch (\InvalidArgumentException $e) {
            $errors->addError('error', $e->getMessage());
            return;
        }
        $file = $this->downloader->download($uri, $errors);
        if (!$file) return;
        try {
            $metadata = SplatHeader::inspect($file->getTempPath());
        } catch (\RuntimeException $e) {
            $file->delete();
            $errors->addError('error', $e->getMessage());
            return;
        }
        $file->setSourceName($uri->getPath());
        $media->setSource($data['o:source'] ?? basename($uri->getPath()));
        $file->mediaIngestFile($media, $request, $errors, true, false, true);
        if ($errors->hasErrors()) { return; }
        $media->setData(['gaussian_splat' => $metadata, 'viewpoints' => $views]);
    }
}
