<?php

namespace App\Console\Commands;

use App\Models\Berita;
use App\Models\GaleriAlbum;
use App\Models\Guru;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ExportStaticDemoCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'demo:export-static {--output=dist : Folder output static files}';

    /**
     * The console command description.
     */
    protected $description = 'Export halaman publik Laravel menjadi static HTML untuk demo Netlify';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $outputDir = base_path($this->option('output'));
        $baseUrl = rtrim(config('app.url') ?: 'http://localhost', '/');
        $baseHost = parse_url($baseUrl, PHP_URL_HOST) ?: 'localhost';
        $baseScheme = parse_url($baseUrl, PHP_URL_SCHEME) ?: 'http';

        $this->components->info("Menyiapkan folder export: {$outputDir}");

        if (File::exists($outputDir)) {
            File::deleteDirectory($outputDir);
        }
        File::makeDirectory($outputDir, 0755, true);

        $paths = $this->collectPublicPaths();
        $this->components->info('Total halaman diexport: ' . count($paths));

        /** @var Kernel $kernel */
        $kernel = app(Kernel::class);

        foreach ($paths as $path) {
            $targetPath = $this->targetPathForUrl($outputDir, $path);

            try {
                $server = [
                    'HTTP_HOST' => $baseHost,
                    'HTTPS' => $baseScheme === 'https' ? 'on' : 'off',
                ];

                $request = Request::create($path, 'GET', [], [], [], $server);
                $response = $kernel->handle($request);
                $status = $response->getStatusCode();
                $contentType = $response->headers->get('Content-Type', '');

                if ($status >= 400) {
                    $this->components->warn("Skip {$path}: status {$status}");
                    $kernel->terminate($request, $response);
                    continue;
                }

                if (! Str::contains(Str::lower($contentType), 'text/html')) {
                    $this->components->warn("Skip {$path}: content-type {$contentType}");
                    $kernel->terminate($request, $response);
                    continue;
                }

                $html = $this->normalizeHtml($response->getContent(), $baseUrl);

                File::ensureDirectoryExists(dirname($targetPath));
                File::put($targetPath, $html);

                $kernel->terminate($request, $response);
                $this->line("[OK] {$path} -> " . str_replace(base_path() . DIRECTORY_SEPARATOR, '', $targetPath));
            } catch (\Throwable $e) {
                $this->components->error("Gagal export {$path}: {$e->getMessage()}");
            }
        }

        $this->copyPublicAssets($outputDir);

        $this->newLine();
        $this->components->info('Export static selesai. Folder siap upload: ' . $outputDir);

        return self::SUCCESS;
    }

    /**
     * @return array<int, string>
     */
    private function collectPublicPaths(): array
    {
        $beritaPerPage = 6;
        $galeriPerPage = 9;
        $guruPerPage = 8;

        $paths = [
            '/',
            '/profil',
            '/program',
            '/guru-staff',
            '/info-spmb',
            '/galeri',
            '/berita',
            '/kontak',
            '/pendaftaran',
            '/kebijakan-privasi',
            '/syarat-ketentuan',
        ];

        $publishedBeritaQuery = Berita::query()
            ->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());

        $totalBeritaPages = (int) ceil(((clone $publishedBeritaQuery)->count()) / $beritaPerPage);
        for ($page = 2; $page <= $totalBeritaPages; $page++) {
            $paths[] = '/berita?page=' . $page;
        }

        $beritaCategories = (clone $publishedBeritaQuery)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values();

        foreach ($beritaCategories as $category) {
            $paths[] = '/berita?category=' . urlencode($category);

            $totalCategoryPages = (int) ceil(
                (clone $publishedBeritaQuery)->where('category', $category)->count() / $beritaPerPage
            );

            for ($page = 2; $page <= $totalCategoryPages; $page++) {
                $paths[] = '/berita?category=' . urlencode($category) . '&page=' . $page;
            }
        }

        $activeGaleriQuery = GaleriAlbum::query()->where('is_active', true);

        $totalGaleriPages = (int) ceil(((clone $activeGaleriQuery)->count()) / $galeriPerPage);
        for ($page = 2; $page <= $totalGaleriPages; $page++) {
            $paths[] = '/galeri?page=' . $page;
        }

        $galeriCategories = (clone $activeGaleriQuery)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values();

        foreach ($galeriCategories as $category) {
            $paths[] = '/galeri?category=' . urlencode($category);

            $totalGaleriCategoryPages = (int) ceil(
                (clone $activeGaleriQuery)->where('category', $category)->count() / $galeriPerPage
            );

            for ($page = 2; $page <= $totalGaleriCategoryPages; $page++) {
                $paths[] = '/galeri?category=' . urlencode($category) . '&page=' . $page;
            }
        }

        $totalGuruPages = (int) ceil((Guru::query()->where('is_active', true)->count()) / $guruPerPage);
        for ($page = 2; $page <= $totalGuruPages; $page++) {
            $paths[] = '/guru-staff?page=' . $page;
        }

        $beritaSlugs = (clone $publishedBeritaQuery)
            ->pluck('slug')
            ->filter()
            ->values();

        foreach ($beritaSlugs as $slug) {
            $paths[] = '/berita/' . $slug;
        }

        $albumSlugs = (clone $activeGaleriQuery)
            ->pluck('slug')
            ->filter()
            ->values();

        foreach ($albumSlugs as $slug) {
            $paths[] = '/galeri/' . $slug;
        }

        return array_values(array_unique($paths));
    }

    private function targetPathForUrl(string $outputDir, string $url): string
    {
        $parts = parse_url($url);
        $path = $parts['path'] ?? '/';

        $cleanPath = trim($path, '/');

        if (! empty($parts['query'])) {
            parse_str($parts['query'], $query);
            foreach ($query as $key => $value) {
                $cleanPath .= ($cleanPath !== '' ? '/' : '') . rawurlencode((string) $key) . '/' . rawurlencode((string) $value);
            }
        }

        if ($cleanPath === '') {
            return $outputDir . DIRECTORY_SEPARATOR . 'index.html';
        }

        return $outputDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanPath) . DIRECTORY_SEPARATOR . 'index.html';
    }

    private function normalizeHtml(string $html, string $baseUrl): string
    {
        $baseUrl = rtrim($baseUrl, '/');

        if ($baseUrl !== '') {
            $html = str_replace($baseUrl . '/', '/', $html);
            $html = str_replace($baseUrl, '', $html);
        }

        // Jika masih ada URL localhost hardcoded, fallback ke root-relative.
        $html = preg_replace('#https?://localhost(?::\d+)?/#', '/', $html) ?? $html;
        $html = preg_replace('#https?://127\.0\.0\.1(?::\d+)?/#', '/', $html) ?? $html;

        return $html;
    }

    private function copyPublicAssets(string $outputDir): void
    {
        $publicStorage = public_path('storage');
        $distStorage = $outputDir . DIRECTORY_SEPARATOR . 'storage';

        if (is_dir($publicStorage)) {
            File::copyDirectory($publicStorage, $distStorage);
            $this->components->info('Asset storage dicopy ke dist/storage');
        }

        $publicRootFiles = ['favicon.ico', 'robots.txt'];
        foreach ($publicRootFiles as $file) {
            $source = public_path($file);
            if (is_file($source)) {
                File::copy($source, $outputDir . DIRECTORY_SEPARATOR . $file);
            }
        }

        $publicCss = public_path('css');
        $distCss = $outputDir . DIRECTORY_SEPARATOR . 'css';
        if (is_dir($publicCss)) {
            File::copyDirectory($publicCss, $distCss);
            $this->components->info('Asset CSS dicopy ke dist/css');
        }
    }
}
