<?php
namespace Pyncer\Image\Driver\GD\Functions;

use Imagick;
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

        $width = $image->getWidth();
        $height = $image->getHeight();

        $newImage = imagecreatetruecolor($width, $height);

        imagealphablending($newImage, false);
        imagesavealpha($newImage, true);

        $color = imagecolorallocatealpha(
            $newImage,
            $background->getRed(),
            $background->getGreen(),
            $background->getBlue(),
            127 - floor($background->getAlpha() / 2)
        );
        imagefill($newImage, 0, 0, $color);

        imagealphablending($newImage, true);
        imagecopy($newImage, $image->getHandle(), 0, 0, 0, 0, $width, $height);

        imagealphablending($newImage, false);
        imagesavealpha($newImage, true);

        $image->setHandle($newImage);

        return $image;
    }
}
