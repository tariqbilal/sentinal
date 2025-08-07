<?php

namespace Sentinal\Utils;

use Symfony\Component\Finder\Finder;

class FileFinder
{
    private string $projectPath;
    private array $excludePatterns;

    public function __construct(string $projectPath, array $excludePatterns = [])
    {
        $this->projectPath = $projectPath;
        $this->excludePatterns = array_merge([
            'vendor',
            'node_modules',
            'storage/logs',
            'storage/framework/cache',
            'storage/framework/sessions',
            'storage/framework/views',
            'bootstrap/cache',
            '.git',
            'tests',
            'database/migrations',
            'database/seeders'
        ], $excludePatterns);
    }

    public function findPhpFiles(): array
    {
        $finder = new Finder();
        $finder->files()
               ->in($this->projectPath)
               ->name('*.php')
               ->notPath($this->excludePatterns);

        $files = [];
        foreach ($finder as $file) {
            $files[] = $file->getRealPath();
        }

        return $files;
    }

    public function findLaravelSpecificFiles(): array
    {
        $files = [];
        
        // Controllers
        $files = array_merge($files, $this->findFilesInDirectory('app/Http/Controllers'));
        
        // Models
        $files = array_merge($files, $this->findFilesInDirectory('app/Models'));
        
        // Middleware
        $files = array_merge($files, $this->findFilesInDirectory('app/Http/Middleware'));
        
        // Routes
        $files = array_merge($files, $this->findFilesInDirectory('routes'));
        
        // Config files
        $files = array_merge($files, $this->findFilesInDirectory('config'));
        
        return $files;
    }

    private function findFilesInDirectory(string $relativePath): array
    {
        $fullPath = $this->projectPath . '/' . $relativePath;
        
        if (!is_dir($fullPath)) {
            return [];
        }

        $finder = new Finder();
        $finder->files()
               ->in($fullPath)
               ->name('*.php');

        $files = [];
        foreach ($finder as $file) {
            $files[] = $file->getRealPath();
        }

        return $files;
    }

    public function findConfigurationFiles(): array
    {
        $configFiles = [];
        $configPath = $this->projectPath . '/config';
        
        if (is_dir($configPath)) {
            $finder = new Finder();
            $finder->files()
                   ->in($configPath)
                   ->name('*.php');

            foreach ($finder as $file) {
                $configFiles[] = $file->getRealPath();
            }
        }

        return $configFiles;
    }

    public function findRouteFiles(): array
    {
        $routeFiles = [];
        $routesPath = $this->projectPath . '/routes';
        
        if (is_dir($routesPath)) {
            $finder = new Finder();
            $finder->files()
                   ->in($routesPath)
                   ->name('*.php');

            foreach ($finder as $file) {
                $routeFiles[] = $file->getRealPath();
            }
        }

        return $routeFiles;
    }

    public function findEnvironmentFile(): ?string
    {
        $envFile = $this->projectPath . '/.env';
        return file_exists($envFile) ? $envFile : null;
    }

    public function findComposerFile(): ?string
    {
        $composerFile = $this->projectPath . '/composer.json';
        return file_exists($composerFile) ? $composerFile : null;
    }

    public function isLaravelProject(): bool
    {
        $laravelIndicators = [
            'app/Http/Controllers',
            'app/Models',
            'routes/web.php',
            'config/app.php',
            'bootstrap/app.php'
        ];

        foreach ($laravelIndicators as $indicator) {
            if (!file_exists($this->projectPath . '/' . $indicator)) {
                return false;
            }
        }

        return true;
    }
}
