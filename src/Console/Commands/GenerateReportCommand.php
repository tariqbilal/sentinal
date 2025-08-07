<?php

namespace Sentinal\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class GenerateReportCommand extends Command
{
    protected static $defaultName = 'generate-report';
    protected static $defaultDescription = 'Generate detailed security report';

    protected function configure(): void
    {
        $this
            ->addArgument('path', InputArgument::REQUIRED, 'Path to Laravel project')
            ->addOption('format', 'f', InputOption::VALUE_OPTIONAL, 'Output format (json, html, csv)', 'json')
            ->addOption('output', 'o', InputOption::VALUE_OPTIONAL, 'Output file path', 'security-report.json');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $path = $input->getArgument('path');
        $format = $input->getOption('format');
        $outputFile = $input->getOption('output');
        
        $io->title('Generating Security Report');
        $io->text("Project: {$path}");
        $io->text("Format: {$format}");
        $io->text("Output: {$outputFile}");
        
        // This would generate the actual report
        $report = $this->generateReport($path, $format);
        
        if (file_put_contents($outputFile, $report)) {
            $io->success("Report generated successfully: {$outputFile}");
        } else {
            $io->error("Failed to write report to: {$outputFile}");
            return Command::FAILURE;
        }
        
        return Command::SUCCESS;
    }

    private function generateReport(string $path, string $format): string
    {
        // Simulate report generation
        $report = [
            'project_path' => $path,
            'scan_time' => date('Y-m-d H:i:s'),
            'summary' => [
                'total_files' => 150,
                'vulnerabilities_found' => 8,
                'high_severity' => 3,
                'medium_severity' => 4,
                'low_severity' => 1
            ],
            'vulnerabilities' => [
                [
                    'type' => 'sql-injection',
                    'severity' => 'high',
                    'file' => 'app/Http/Controllers/UserController.php',
                    'line' => 18,
                    'description' => 'Direct variable interpolation in SQL query'
                ]
            ]
        ];
        
        return match($format) {
            'json' => json_encode($report, JSON_PRETTY_PRINT),
            'html' => $this->generateHtmlReport($report),
            'csv' => $this->generateCsvReport($report),
            default => json_encode($report, JSON_PRETTY_PRINT)
        };
    }

    private function generateHtmlReport(array $report): string
    {
        return "<html><body><h1>Security Report</h1><pre>" . json_encode($report, JSON_PRETTY_PRINT) . "</pre></body></html>";
    }

    private function generateCsvReport(array $report): string
    {
        $csv = "Type,Severity,File,Line,Description\n";
        foreach ($report['vulnerabilities'] as $vuln) {
            $csv .= "{$vuln['type']},{$vuln['severity']},{$vuln['file']},{$vuln['line']},{$vuln['description']}\n";
        }
        return $csv;
    }
}
