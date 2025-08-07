<?php

namespace Sentinal\Console;

use Symfony\Component\Console\Application as BaseApplication;

class Application extends BaseApplication
{
    public function __construct(string $name = 'UNKNOWN', string $version = 'UNKNOWN')
    {
        parent::__construct($name, $version);
        
        $this->setCatchExceptions(true);
        $this->setAutoExit(true);
    }
}
