<?php

namespace Sentinal\Scanners;

use Sentinal\Scanners\Vulnerabilities\SqlInjectionScanner;
use Sentinal\Scanners\Vulnerabilities\XssScanner;
use Sentinal\Scanners\Vulnerabilities\CsrfScanner;
use Sentinal\Scanners\Vulnerabilities\AuthenticationScanner;
use Sentinal\Scanners\Vulnerabilities\FileUploadScanner;
use Sentinal\Scanners\Vulnerabilities\ConfigurationScanner;
use Sentinal\Utils\FileFinder;
use Sentinal\Models\ScanResult;

class SecurityScanner
{
    private string $projectPath;
    private array $vulnerabilityTypes = [];
    private array $excludePatterns = ['vendor', 'node_modules', 'storage/logs'];
    private array $scanners = [];

    public function __construct(string $projectPath)
    {
        $this->projectPath = $projectPath;
        $this->initializeScanners();
    }

    private function initializeScanners(): void
    {
        $this->scanners = [
            'sql-injection' => new SqlInjectionScanner(),
            'xss' => new XssScanner(),
            'csrf' => new CsrfScanner(),
            'authentication' => new AuthenticationScanner(),
            'file-upload' => new FileUploadScanner(),
            'configuration' => new ConfigurationScanner(),
        ];
    }

    public function setVulnerabilityTypes(array $types): void
    {
        $this->vulnerabilityTypes = $types;
    }

    public function setExcludePatterns(array $patterns): void
    {
        $this->excludePatterns = array_merge($this->excludePatterns, $patterns);
    }

    public function scan(): ScanResult
    {
        $result = new ScanResult();
        $result->setProjectPath($this->projectPath);
        $result->setScanTime(new \DateTime());

        $fileFinder = new FileFinder($this->projectPath, $this->excludePatterns);
        $files = $fileFinder->findPhpFiles();

        $result->setTotalFiles(count($files));

        foreach ($this->scanners as $type => $scanner) {
            if (empty($this->vulnerabilityTypes) || in_array($type, $this->vulnerabilityTypes)) {
                $vulnerabilities = $scanner->scan($files);
                $result->addVulnerabilities($type, $vulnerabilities);
            }
        }

        return $result;
    }

    public function getSupportedVulnerabilityTypes(): array
    {
        return array_keys($this->scanners);
    }
}
