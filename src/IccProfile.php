<?php
namespace Pyncer\Image;

use Pyncer\Exception\FileNotFoundException;
use Pyncer\Exception\RuntimeException;

class IccProfile
{
    private ?string $profile = null;
    private ?string $error = null;

    public function __construct(
        protected string $exifTool = 'exiftool'
    ) {}

    /**
     * Get the currently loaded ICC profile.
     */
    public function getProfile(): ?string
    {
        return $this->profile;
    }

    public function getError(): ?string
    {
        return $this->error;
    }

    /**
     * Load ICC profile from an image.
     */
    public function loadProfile(string $file): bool
    {
        if (!is_file($file)) {
            throw new FileNotFoundException($file);
        }

        $this->error = null;

        [$exitCode, $output, $error] = $this->execute([
            $this->exifTool,
            '-q',
            '-q',
            '-b',
            '-ICC_Profile',
            $file
        ]);

        if ($exitCode !== 0 || $output === '') {
            $this->profile = null;
            $this->error = $error ?: null;

            return false;
        }

        $this->profile = $output;

        return true;
    }

    /**
     * Save ICC profile to an image.
     */
    public function saveProfile(string $file): bool
    {
        if ($this->profile === null) {
            throw new RuntimeException('No ICC profile has been loaded.');
        }

        if (!is_file($file)) {
            throw new FileNotFoundException($file);
        } elseif (!is_writable($file)) {
            throw new RuntimeException(
                'Destination image is not writable. (' . $file . ')'
            );
        }

        $handle = tmpfile();

        if ($handle === false) {
            throw new RuntimeException('Could not create temporary file.');
        }

        try {
            fwrite($handle, $profile);

            $profileFile = stream_get_meta_data($temp)['uri'];

            $this->error = null;

            [$exitCode, $output, $error] = $this->execute([
                $this->exifTool,
                '-q',
                '-q',
                '-overwrite_original',
                '-ICC_Profile<=' . $profileFile,
                $file
            ]);

            if ($exitCode !== 0) {
                $this->error = $error ?: null;
                return false;
            }

            return true;

        } finally {
            fclose($handle);
        }
    }

    /**
     * Copy ICC profile from one image to another.
     */
    public function copyProfile(
        string $sourceFile,
        string $destinationFile
    ): bool {
        if (!$this->loadProfile($sourceFile)) {
            return false;
        }

        return $this->saveProfile($destinationFile);
    }

    /**
     * Execute ExifTool.
     */
    private function execute(array $command): array
    {
        $process = @proc_open(
            $command,
            [
                0 => ['pipe', 'r'],
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w']
            ],
            $pipes
        );

        if (!is_resource($process)) {
            return [0, '', 'Could not execute command. (' . $command[0] . ')'];
        }

        fclose($pipes[0]);

        $output = stream_get_contents($pipes[1]);
        fclose($pipes[1]);

        $error = stream_get_contents($pipes[2]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);

        return [$exitCode, $output, $error];
    }
}
