<?php

namespace Sentinal\Models;

use Sentinal\Models\Vulnerability;

class ScanResult
{
    private string $projectPath;
    private \DateTime $scanTime;
    private int $totalFiles = 0;
    private array $vulnerabilities = [];
    private array $summary = [];

    public function setProjectPath(string $path): void
    {
        $this->projectPath = $path;
    }

    public function getProjectPath(): string
    {
        return $this->projectPath;
    }

    public function setScanTime(\DateTime $time): void
    {
        $this->scanTime = $time;
    }

    public function getScanTime(): \DateTime
    {
        return $this->scanTime;
    }

    public function setTotalFiles(int $count): void
    {
        $this->totalFiles = $count;
    }

    public function getTotalFiles(): int
    {
        return $this->totalFiles;
    }

    public function addVulnerabilities(string $type, array $vulnerabilities): void
    {
        $this->vulnerabilities[$type] = $vulnerabilities;
        $this->summary[$type] = count($vulnerabilities);
    }

    public function getVulnerabilities(string $type = null): array
    {
        if ($type === null) {
            return $this->vulnerabilities;
        }
        
        return $this->vulnerabilities[$type] ?? [];
    }

    public function getSummary(): array
    {
        return $this->summary;
    }

    public function getTotalVulnerabilities(): int
    {
        $total = 0;
        foreach ($this->vulnerabilities as $type => $vulns) {
            $total += count($vulns);
        }
        return $total;
    }

    public function getVulnerabilitiesBySeverity(string $severity): array
    {
        $filtered = [];
        foreach ($this->vulnerabilities as $type => $vulns) {
            foreach ($vulns as $vuln) {
                if ($vuln->getSeverity() === $severity) {
                    $filtered[] = $vuln;
                }
            }
        }
        return $filtered;
    }

    public function hasVulnerabilities(): bool
    {
        return $this->getTotalVulnerabilities() > 0;
    }

    public function toArray(): array
    {
        return [
            'project_path' => $this->projectPath,
            'scan_time' => $this->scanTime->format('Y-m-d H:i:s'),
            'total_files' => $this->totalFiles,
            'total_vulnerabilities' => $this->getTotalVulnerabilities(),
            'summary' => $this->summary,
            'vulnerabilities' => $this->vulnerabilities,
        ];
    }
}
