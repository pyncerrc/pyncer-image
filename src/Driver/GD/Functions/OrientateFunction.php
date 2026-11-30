<?php
namespace Pyncer\Image\Driver\GD\Functions;

use Imagick;
use Pyncer\Image\FunctionInterface;
use Pyncer\Image\ImageInterface;
use Pyncer\Image\ImageFormat;
use Pyncer\Image\Direction;

class OrientateFunction implements FunctionInterface
{
    public function execute(ImageInterface $image, mixed ...$arguments): mixed
    {
        if ($image->getImageFormat() !== ImageFormat::JPEG) {
            return $image;
        }

        if ($image->getFile() === null) {
            return $image;
        }

        $exif = exif_read_data($image->getFile());

        if ($exif === false) {
            return $image;
        }

        $orientation = $exif['Orientation'] ?? 0;

        switch ($exif['Orientation']) {
            case 2:
                $image = $image->flip(Direction::HORIZONTAL);
                break;
            case 3:
                $image = $image->rotate(180);
                break;
            case 4:
                $image = $image->rotate(180)->flip(Direction::HORIZONTAL);
                break;
            case 5:
                $image = $image->rotate(90)->flip(Direction::HORIZONTAL);
                break;
            case 6:
                $image = $image->rotate(90);
                break;
            case 7:
                $image = $image->rotate(-90)->flip(Direction::HORIZONTAL);
                break;
            case 8:
                $image = $image->rotate(-90);
                break;
        }

        return $image;
    }
}
