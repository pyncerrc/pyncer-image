<?php
namespace Pyncer\Image\Driver\Imagick\Functions;

use Imagick;
use Pyncer\Image\FunctionInterface;
use Pyncer\Image\ImageInterface;
use Pyncer\Image\Direction;

class OrientateFunction implements FunctionInterface
{
    public function execute(ImageInterface $image, mixed ...$arguments): mixed
    {
        $imageHandle = $image->getHandle();

        $orientation = $imageHandle->getImageOrientation();

        switch ($orientation) {
            case Imagick::ORIENTATION_TOPRIGHT:
                $image = $image->flip(Direction::HORIZONTAL);
                break;
            case Imagick::ORIENTATION_BOTTOMRIGHT:
                $image = $image->rotate(180);
                break;
            case Imagick::ORIENTATION_BOTTOMLEFT:
                $image = $image->rotate(180)->flip(Direction::HORIZONTAL);
                break;
            case Imagick::ORIENTATION_LEFTTOP:
                $image = $image->rotate(90)->flip(Direction::HORIZONTAL);
                break;
            case Imagick::ORIENTATION_RIGHTTOP:
                $image = $image->rotate(90);
                break;
            case Imagick::ORIENTATION_RIGHTBOTTOM:
                $image = $image->rotate(-90)->flip(Direction::HORIZONTAL);
                break;
            case Imagick::ORIENTATION_LEFTBOTTOM:
                $image = $image->rotate(-90);
                break;
        }

        $imageHandle->setImageOrientation(Imagick::ORIENTATION_TOPLEFT);

        return $image;
    }
}
