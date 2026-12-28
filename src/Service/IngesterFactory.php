<?php
namespace GaussianSplatViewer\Service;

use Interop\Container\ContainerInterface;
use Laminas\ServiceManager\Factory\FactoryInterface;
use GaussianSplatViewer\Media\Ingester;

class IngesterFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $services, $requestedName, array $options = null)
    {
        return $requestedName === 'gaussian_splat_upload'
            ? new Ingester\Upload($services->get('Omeka\\File\\Uploader'))
            : new Ingester\Url($services->get('Omeka\\File\\Downloader'));
    }
}
