<?php
namespace GaussianSplatViewer\Media\Ingester;

use Omeka\Api\Request;
use Omeka\Entity\Media;
use Omeka\Stdlib\ErrorStore;
use GaussianSplatViewer\SplatHeader;

class Upload extends \Omeka\Media\Ingester\Upload
{
    public function getLabel() { return 'Gaussian splat (PLY upload)'; }
    public function getRenderer() { return 'gaussian_splat'; }

    public function ingest(Media $media, Request $request, ErrorStore $errors)
    {
        $data = $request->getContent();
        $files = $request->getFileData();
        $file = $files['file'][$data['file_index'] ?? -1] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $errors->addError('error', 'A complete Gaussian PLY upload is required.');
            return;
        }
        try {
            $metadata = SplatHeader::inspect($file['tmp_name']);
        } catch (\RuntimeException $e) {
            $errors->addError('error', $e->getMessage());
            return;
        }
        parent::ingest($media, $request, $errors);
        if ($errors->hasErrors()) { return; }
        $media->setData(['gaussian_splat' => $metadata, 'viewpoints' => []]);
    }
}
