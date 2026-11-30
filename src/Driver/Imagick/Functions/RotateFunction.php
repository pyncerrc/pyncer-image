<?php
namespace Pyncer\Image\Driver\Imagick\Functions;

use Pyncer\Image\Color;
use Pyncer\Image\FunctionInterface;
use Pyncer\Image\ImageInterface;

class RotateFunction implements FunctionInterface
{
    public function execute(ImageInterface $image, mixed ...$arguments): mixed
    {
        $angle = max(-360, min(360, intval($arguments[0])));

        $background = $arguments[1] ?? null;

        if ($background === null) {
            $background = new Color();
        }

        if ($angle !== 0) {
            $imageHandle = $image->getHandle();

            $imageHandle->rotateImage($background->getHex(), $angle);
            $imageHandle->setImagePage(0, 0, 0, 0);
        }

        return $image;
    }
}
