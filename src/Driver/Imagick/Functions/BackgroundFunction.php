<?php
namespace Pyncer\Image\Driver\Imagick\Functions;

use Imagick;
use ImagickPixel;
use Pyncer\Image\FunctionInterface;
use Pyncer\Image\ImageInterface;

/**
 * Set a background color
 */
class BackgroundFunction implements FunctionInterface
{
    public function execute(ImageInterface $image, mixed ...$arguments): mixed
    {
        $background = $arguments[0] ?? null;

        if ($background === null || $background->getAlpha() === 0) {
            return $image;
        }

        $imageHandle = $image->getHandle();

        $bg = new ImagickPixel($background->getHex());
        $imageHandle->setImageBackgroundColor($bg);

        $imageHandle = $imageHandle->mergeImageLayers(Imagick::LAYERMETHOD_FLATTEN);

        $image->setHandle($imageHandle);

        return $image;
    }
}
