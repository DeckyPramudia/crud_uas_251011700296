<?php

namespace Database\Seeders;

use App\Models\DataSaranaPrasarana;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SaranaGambarSeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('sarana');

        DataSaranaPrasarana::query()->get()->each(function (DataSaranaPrasarana $sarana) {
            $slug = Str::slug($sarana->nama_sarana);
            $sourceExtensions = ['jpg', 'jpeg', 'png', 'webp', 'JPG', 'JPEG', 'PNG', 'WEBP'];
            $sourceNames = [$slug];

            if ($slug === 'laboratorium-komputer') {
                $sourceNames[] = 'laboratorium';
            }

            if ($slug === 'lapangan-olahraga') {
                $sourceNames[] = 'Lapangan';
                $sourceNames[] = 'lapangan';
                $sourceExtensions = ['jpg', 'jpeg', 'png', 'webp', 'JPG', 'JPEG', 'PNG', 'WEBP'];
            }

            if ($slug === 'ruang-kelas-a101') {
                $sourceNames[] = 'ruang-kelas';
            }

            if ($slug === 'ruang-kelas-03sife003') {
                $sourceNames[] = 'ruang-kelas';
            }

            if ($slug === 'kendaraan-operasional') {
                $sourceNames[] = 'kendarran operasional';
            }

            $source = null;

            foreach ($sourceNames as $sourceName) {
                foreach ($sourceExtensions as $extension) {
                    $candidate = database_path('seeders/images/'.$sourceName.'.'.$extension);
                    if (is_file($candidate)) {
                        $source = $candidate;
                        break 2;
                    }
                }
            }

            $extension = $source ? strtolower(pathinfo($source, PATHINFO_EXTENSION)) : null;
            $seedPath = $extension ? 'sarana/'.$slug.'.'.$extension : null;
            $fallbackPath = 'sarana/'.$slug.'.png';
            $current = trim((string) $sarana->gambar);
            $isSeederImage = $current === 'sarana/placeholder.svg'
                || $current === $fallbackPath
                || in_array($current, [
                    'sarana/'.$slug.'.jpg',
                    'sarana/'.$slug.'.jpeg',
                    'sarana/'.$slug.'.png',
                    'sarana/'.$slug.'.webp',
                ], true);

            $hasValidAdminUpload = $current !== ''
                && ! $isSeederImage
                && Storage::disk('public')->exists($current);

            if ($hasValidAdminUpload) {
                return;
            }

            if ($source && $seedPath) {
                Storage::disk('public')->put(
                    $seedPath,
                    file_get_contents($source)
                );

                $sarana->update(['gambar' => $seedPath]);

                return;
            }

            if (! Storage::disk('public')->exists($fallbackPath)) {
                $this->createFallbackImage($fallbackPath, $sarana->nama_sarana, $sarana->jenis);
            }

            $sarana->update(['gambar' => $fallbackPath]);
        });
    }

    private function createFallbackImage(string $path, string $name, ?string $jenis): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            Storage::disk('public')->put($path, '');

            return;
        }

        $image = imagecreatetruecolor(800, 600);

        $palettes = [
            'Gedung' => [219, 234, 254, 30, 64, 175],
            'Ruang' => [224, 231, 255, 67, 56, 202],
            'Lapangan' => [220, 252, 231, 21, 128, 61],
            'Kendaraan' => [254, 243, 199, 180, 83, 9],
        ];

        $palette = $palettes[$jenis] ?? [226, 232, 240, 51, 65, 85];
        [$r1, $g1, $b1, $r2, $g2, $b2] = $palette;

        $background = imagecolorallocate($image, $r1, $g1, $b1);
        $foreground = imagecolorallocate($image, $r2, $g2, $b2);
        $muted = imagecolorallocate($image, 100, 116, 139);

        imagefilledrectangle($image, 0, 0, 800, 600, $background);
        imagefilledrectangle($image, 100, 125, 700, 475, imagecolorallocate($image, 248, 250, 252));
        imagefilledrectangle($image, 250, 210, 550, 390, imagecolorallocate($image, $r1, $g1, $b1));

        $font = 5;
        $lineHeight = 18;
        $lines = $this->wrapText($name, 50);
        $blockHeight = count($lines) * $lineHeight;
        $y = (600 - $blockHeight) / 2;

        foreach ($lines as $line) {
            $textWidth = imagefontwidth($font) * strlen($line);
            $x = (800 - $textWidth) / 2;
            imagestring($image, $font, (int) $x, (int) $y, $line, $foreground);
            $y += $lineHeight;
        }

        imagestring($image, 3, 310, 520, 'SARANA PRASARANA', $muted);

        ob_start();
        imagepng($image);
        $png = ob_get_clean();
        imagedestroy($image);

        if ($png !== false) {
            Storage::disk('public')->put($path, $png);
        }
    }

    private function wrapText(string $text, int $maxCharacters): array
    {
        $words = preg_split('/\s+/', trim($text)) ?: [];
        $lines = [];
        $line = '';

        foreach ($words as $word) {
            $candidate = $line === '' ? $word : $line.' '.$word;
            if (strlen($candidate) > $maxCharacters && $line !== '') {
                $lines[] = $line;
                $line = $word;
            } else {
                $line = $candidate;
            }
        }

        if ($line !== '') {
            $lines[] = $line;
        }

        return $lines ?: ['Sarana Prasarana'];
    }
}
