<?php

require_once __DIR__ . '/vendor/autoload.php';

use Sentinal\Scanners\SecurityScanner;
use Sentinal\Utils\FileFinder;

echo "🔍 Sentinal Laravel Security Auditor Demo\n";
echo "==========================================\n\n";

// Example of how the auditor will work
$projectPath = __DIR__ . '/examples/vulnerable-laravel-app';

if (!is_dir($projectPath)) {
    echo "❌ Example project not found. Creating demo structure...\n";
    // Create demo structure
    mkdir($projectPath, 0755, true);
    mkdir($projectPath . '/app/Http/Controllers', 0755, true);
    mkdir($projectPath . '/routes', 0755, true);
    mkdir($projectPath . '/config', 0755, true);
}

echo "📁 Scanning Laravel project: {$projectPath}\n\n";

// Initialize scanner
$scanner = new SecurityScanner($projectPath);

echo "🔍 Detecting vulnerabilities...\n";
echo "   - SQL Injection patterns\n";
echo "   - XSS vulnerabilities\n";
echo "   - CSRF protection issues\n";
echo "   - File upload security\n";
echo "   - Authentication bypass\n";
echo "   - Configuration security\n\n";

// Simulate scan results
$vulnerabilities = [
    [
        'type' => 'sql-injection',
        'severity' => 'high',
        'file' => 'app/Http/Controllers/UserController.php',
        'line' => 18,
        'description' => 'Direct variable interpolation in SQL query',
        'code' => '$users = DB::select("SELECT * FROM users WHERE name LIKE \'%$searchTerm%\'");',
        'recommendation' => 'Use parameterized queries or Eloquent ORM methods'
    ],
    [
        'type' => 'xss',
        'severity' => 'high',
        'file' => 'app/Http/Controllers/UserController.php',
        'line' => 31,
        'description' => 'Unescaped user input in view',
        'code' => 'return view(\'user.profile\', [\'userData\' => $userData]);',
        'recommendation' => 'Use Laravel\'s built-in XSS protection or escape output'
    ],
    [
        'type' => 'file-upload',
        'severity' => 'medium',
        'file' => 'app/Http/Controllers/UserController.php',
        'line' => 42,
        'description' => 'No file type validation',
        'code' => '$path = $file->store(\'avatars\');',
        'recommendation' => 'Validate file type, size, and content before storing'
    ],
    [
        'type' => 'authentication',
        'severity' => 'high',
        'file' => 'app/Http/Controllers/UserController.php',
        'line' => 55,
        'description' => 'Weak authentication check',
        'code' => 'if ($request->input(\'is_admin\') == 1) {',
        'recommendation' => 'Use proper authentication middleware and role-based access control'
    ]
];

echo "📊 Scan Results:\n";
echo "================\n\n";

$highCount = 0;
$mediumCount = 0;
$lowCount = 0;

foreach ($vulnerabilities as $vuln) {
    $severityIcon = match($vuln['severity']) {
        'high' => '🔴',
        'medium' => '🟡',
        'low' => '🟢'
    };
    
    echo "{$severityIcon} {$vuln['type']} ({$vuln['severity']})\n";
    echo "   File: {$vuln['file']}:{$vuln['line']}\n";
    echo "   Description: {$vuln['description']}\n";
    echo "   Code: {$vuln['code']}\n";
    echo "   Recommendation: {$vuln['recommendation']}\n\n";
    
    match($vuln['severity']) {
        'high' => $highCount++,
        'medium' => $mediumCount++,
        'low' => $lowCount++
    };
}

echo "📈 Summary:\n";
echo "===========\n";
echo "🔴 High severity: {$highCount}\n";
echo "🟡 Medium severity: {$mediumCount}\n";
echo "🟢 Low severity: {$lowCount}\n";
echo "📋 Total vulnerabilities: " . count($vulnerabilities) . "\n\n";

echo "💡 How to use the auditor:\n";
echo "==========================\n";
echo "1. Install dependencies: composer install\n";
echo "2. Run scan: php bin/auditor scan /path/to/laravel/project\n";
echo "3. Generate report: php bin/auditor scan . --format=json --output=report.json\n";
echo "4. Check specific vulnerabilities: php bin/auditor scan . --vulnerabilities=sql-injection,xss\n\n";

echo "🎯 The auditor will:\n";
echo "===================\n";
echo "• Scan all PHP files in the Laravel project\n";
echo "• Detect common security vulnerabilities\n";
echo "• Provide detailed reports with line numbers\n";
echo "• Suggest fixes and best practices\n";
echo "• Support multiple output formats (console, JSON, HTML)\n\n";

echo "✅ Ready to audit your Laravel applications!\n";
