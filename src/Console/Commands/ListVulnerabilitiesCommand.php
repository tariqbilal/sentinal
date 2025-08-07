<?php

namespace Sentinal\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class ListVulnerabilitiesCommand extends Command
{
    protected static $defaultName = 'list-vulnerabilities';
    protected static $defaultDescription = 'List all supported vulnerability types';

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        
        $io->title('Supported Vulnerability Types');
        
        $vulnerabilities = [
            'sql-injection' => [
                'description' => 'SQL injection vulnerabilities in database queries',
                'severity' => 'High',
                'examples' => ['Raw SQL with user input', 'Unescaped variables in queries']
            ],
            'xss' => [
                'description' => 'Cross-site scripting vulnerabilities',
                'severity' => 'High',
                'examples' => ['Unescaped output', 'Direct user input in views']
            ],
            'csrf' => [
                'description' => 'Cross-site request forgery protection issues',
                'severity' => 'High',
                'examples' => ['Missing CSRF tokens', 'Unprotected forms']
            ],
            'authentication' => [
                'description' => 'Authentication and authorization vulnerabilities',
                'severity' => 'High',
                'examples' => ['Weak auth checks', 'Missing middleware']
            ],
            'file-upload' => [
                'description' => 'Unsafe file upload practices',
                'severity' => 'Medium',
                'examples' => ['No file validation', 'Unsafe file storage']
            ],
            'configuration' => [
                'description' => 'Security configuration issues',
                'severity' => 'Medium',
                'examples' => ['Debug mode enabled', 'Weak encryption keys']
            ]
        ];
        
        foreach ($vulnerabilities as $type => $info) {
            $io->section(strtoupper($type));
            $io->text("Description: {$info['description']}");
            $io->text("Severity: {$info['severity']}");
            $io->text("Examples:");
            foreach ($info['examples'] as $example) {
                $io->text("  • {$example}");
            }
            $io->newLine();
        }
        
        return Command::SUCCESS;
    }
}
