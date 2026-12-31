
<?php
declare(strict_types=1);

class StoryModel
{
    private string $filePath;

    public function __construct()
    {
        $this->filePath = dirname(__DIR__, 2)
            . DIRECTORY_SEPARATOR . 'storage'
            . DIRECTORY_SEPARATOR . 'cerita.json';
    }

    /**
     * Mengambil seluruh data cerita.
     *
     * @return array
     */
    public function getAll(): array
    {
        if (!file_exists($this->filePath)) {
            return [];
        }

        $handle = fopen($this->filePath, 'rb');

        if ($handle === false) {
            throw new RuntimeException('File cerita tidak dapat dibuka.');
        }

        try {
            if (!flock($handle, LOCK_SH)) {
                throw new RuntimeException('Data cerita tidak dapat dikunci.');
            }

            $contents = stream_get_contents($handle);

            if ($contents === false) {
                throw new RuntimeException('Data cerita tidak dapat dibaca.');
            }

            $stories = trim($contents) === ''
                ? []
                : json_decode($contents, true, 512, JSON_THROW_ON_ERROR);

            if (!is_array($stories)) {
                throw new RuntimeException('Format data cerita tidak valid.');
            }

        } catch (JsonException $exception) {
            throw new RuntimeException('Data cerita JSON tidak valid.', 0, $exception);
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }

        usort($stories, static function ($a, $b) {
            return strtotime($b['tanggal'] ?? '')
                <=> strtotime($a['tanggal'] ?? '');
        });

        return $stories;
    }

    /**
     * Menyimpan satu cerita baru.
     */
    public function save(array $story): void
    {
        $directory = dirname($this->filePath);

        if (!is_dir($directory)) {
            throw new RuntimeException('Folder storage tidak ditemukan.');
        }

        $handle = fopen($this->filePath, 'c+');

        if ($handle === false) {
            throw new RuntimeException('File cerita tidak dapat dibuka.');
        }

        try {
            if (!flock($handle, LOCK_EX)) {
                throw new RuntimeException('File cerita tidak dapat dikunci.');
            }

            rewind($handle);

            $contents = stream_get_contents($handle);

            if ($contents === false) {
                throw new RuntimeException('Data cerita tidak dapat dibaca.');
            }

            try {
                $stories = trim($contents) === ''
                    ? []
                    : json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException $exception) {
                throw new RuntimeException('Data cerita JSON tidak valid.', 0, $exception);
            }

            if (!is_array($stories)) {
                throw new RuntimeException('Format data cerita tidak valid.');
            }

            $stories[] = $story;

            $json = json_encode(
                $stories,
                JSON_PRETTY_PRINT
                | JSON_UNESCAPED_UNICODE
                | JSON_THROW_ON_ERROR
            );

            rewind($handle);

            if (!ftruncate($handle, 0)) {
                throw new RuntimeException('Data cerita lama tidak dapat dihapus.');
            }

            if (fwrite($handle, $json) === false) {
                throw new RuntimeException('Data cerita gagal disimpan.');
            }

            fflush($handle);

        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }
}
