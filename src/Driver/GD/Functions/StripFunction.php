<?php
namespace Pyncer\Image\Driver\GD\Functions;

use Pyncer\Image\FunctionInterface;
use Pyncer\Image\ImageInterface;
use Pyncer\Image\ImageFormat;
use Pyncer\Image\Direction;

/**
 * Strip exif data without removing icc profile
 */
class StripFunction implements FunctionInterface
{
    public function execute(ImageInterface $image, mixed ...$arguments): mixed
    {
        // GD automatically strips everything so do nothing.
        return $image;
    }
}
