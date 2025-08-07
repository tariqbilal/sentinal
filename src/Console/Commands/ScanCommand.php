<?php

namespace Sentinal\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Sentinal\Scanners\SecurityScanner;
use Sentinal\Reporters\ConsoleReporter;

class ScanCommand extends Command
{
    protected static $defaultName = 'scan';
    protected static $defaultDescription = 'Scan a Laravel project for security vulnerabilities';

    protected function configure(): void
    {
        $this
            ->addArgument('path', InputArgument::REQUIRED, 'Path to Laravel project')
            ->addOption('format', 'f', InputOption::VALUE_OPTIONAL, 'Output format (console, json, html)', 'console')
            ->addOption('output', 'o', InputOption::VALUE_OPTIONAL, 'Output file path')
            ->addOption('vulnerabilities', 'v', InputOption::VALUE_OPTIONAL, 'Comma-separated list of vulnerability types to scan')
            ->addOption('exclude', 'e', InputOption::VALUE_OPTIONAL, 'Comma-separated list of directories to exclude')
            ->addOption('report', 'r', InputOption::VALUE_OPTIONAL, 'Report type (summary, detailed)', 'summary');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $path = $input->getArgument('path');
        
        $io->title('Sentinal Laravel Security Auditor');
        $io->text("Scanning: {$path}");
        
        if (!is_dir($path)) {
            $io->error("Directory not found: {$path}");
            return Command::FAILURE;
        }

        // Initialize scanner
        $scanner = new SecurityScanner($path);
        
        // Configure scanner options
        if ($vulnerabilities = $input->getOption('vulnerabilities')) {
            $scanner->setVulnerabilityTypes(explode(',', $vulnerabilities));
        }
        
        if ($exclude = $input->getOption('exclude')) {
            $scanner->setExcludePatterns(explode(',', $exclude));
        }

        $io->section('Starting Security Scan...');
        
        try {
            // Perform the scan
            $results = $scanner->scan();
            
            // Generate report
            $reporter = new ConsoleReporter($io);
            $reporter->generate($results, $input->getOption('report'));
            
            $io->success('Security scan completed!');
            
            if ($input->getOption('output')) {
                // Save report to file
                $this->saveReport($results, $input->getOption('output'), $input->getOption('format'));
                $io->text("Report saved to: {$input->getOption('output')}");
            }
            
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $io->error("Scan failed: {$e->getMessage()}");
            return Command::FAILURE;
        }
    }

    private function saveReport(array $results, string $outputPath, string $format): void
    {
        // Implementation for saving reports
        // This will be implemented in the Reporters namespace
    }
}
