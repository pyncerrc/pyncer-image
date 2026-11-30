<?php
namespace Pyncer\Image\Driver\GD;

use Pyncer\Image\Color;
use Pyncer\Image\Driver;
use Pyncer\Image\IccProfile;
use Pyncer\Image\Exception\UnsupportedFormatException;
use Pyncer\Image\AbstractImage;
use Pyncer\Image\ImageFormat;

class Image extends AbstractImage
{
    private ?IccProfile $iccProfile = null;

    public function __construct(protected Driver $driver)
    {
        parent::__construct($driver);

        $this->iccProfile = new IccProfile(
            $driver->getString('exiftool', 'exiftool')
        );
    }

    public function new(
        int $width,
        int $height,
        ?Color $background = null,
    ): static
    {
        $image = imagecreatetruecolor($width, $height);

        if ($background === null) {
            $background = new Color();
        }

        if ($background->getBitrate() != 32) {
            $background = $background->withBitrate(32);
        }

        $color = imagecolorallocatealpha(
            $image,
            $background->getRed(),
            $background->getGreen(),
            $background->getBlue(),
            127 - floor($background->getAlpha() / 2)
        );

        imagefill($image, 0, 0, $color);

        $this->setHandle($image);
        $this->setImageFormat(ImageFormat::PNG);

        return $this;
    }

    public function open(string $file): static
    {
        parent::open($file);

        $this->iccProfile->loadProfile($this->getFile());

        return $this;
    }

    public function save(?string $file = null): static
    {
        parent::save($file);

        if ($this->iccProfile->getProfile() !== null) {
            $this->iccProfile->saveProfile($this->getFile());
        }

        return $this;
    }

    protected function initializeHandle(
        string $file,
        ImageFormat $imageFormat
    ): mixed
    {
        switch ($imageFormat) {
            case ImageFormat::JPEG:
                return imagecreatefromjpeg($file);
            case ImageFormat::PNG:
                return imagecreatefrompng($file);
            case ImageFormat::GIF:
                return imagecreatefromgif($file);
            case ImageFormat::WEBP:
                return imagecreatefromwebp($file);
            case ImageFormat::AVIF:
                return imagecreatefromavif($file);
        }

        throw new UnsupportedFormatException($imageFormat->getMediaType());
    }

    protected function encode(ImageFormat $imageFormat): mixed
    {
        switch ($imageFormat) {
            case ImageFormat::JPEG:
                return $this->encodeJpeg();
            case ImageFormat::PNG:
                return $this->encodePng();
            case ImageFormat::GIF:
                return $this->encodeGif();
            case ImageFormat::WEBP:
                return $this->encodeWebp();
            case ImageFormat::AVIF:
                return $this->encodeAvif();
        }

        throw new UnsupportedFormatException($imageFormat->getMediaType());
    }

    protected function encodeJpeg(): mixed
    {
        $quality = $this->getDriver()->getInt(
            'gd_jpeg_quality',
            $this->getQuality()
        );

        ob_start();
        imagejpeg(
            $this->getHandle(),
            null,
            $quality
        );
        return ob_get_clean();
    }
    protected function encodePng(): mixed
    {
        $handle = $this->getHandle();
        imagealphablending($handle, false);
        imagesavealpha($handle, true);

        $quality = $this->getDriver()->getInt(
            'gd_png_quality',
            9
        );

        ob_start();
        imagepng($handle, null, $quality);
        return ob_get_clean();
    }
    protected function encodeGif(): mixed
    {
        ob_start();
        imagegif($this->getHandle());
        return ob_get_clean();
    }
    protected function encodeWebp(): mixed
    {
        $handle = $this->getHandle();
        imagealphablending($handle, false);
        imagesavealpha($handle, true);

        $quality = $this->getDriver()->getInt(
            'gd_webp_quality',
            $this->getQuality()
        );

        ob_start();
        imagewebp(
            $handle,
            null,
            $quality,
        );
        return ob_get_clean();
    }
    protected function encodeAvif(): mixed
    {
        $handle = $this->getHandle();
        imagealphablending($handle, false);
        imagesavealpha($handle, true);

        $quality = $this->getDriver()->getInt(
            'gd_avif_quality',
            $this->getQuality()
        );

        $speed = $this->getDriver()->getInt(
            'gd_avif_speed',
            $this->getSpeed()
        );

        ob_start();
        imageavif(
            $handle,
            null,
            $quality,
            $speed
        );
        return ob_get_clean();
    }

    public function getSize(): array
    {
        $handle = $this->getHandle();

        return [
            imagesx($handle),
            imagesy($handle)
        ];
    }
}
