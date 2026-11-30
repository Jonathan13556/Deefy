<?php

declare(strict_types=1);

namespace loader;

class Psr4ClassLoader
{
    private string $prefix;
    private string $baseDir;

    public function __construct(string $prefix, string $baseDir)
    {
        // le préfixe se termine toujours par un antislash, le répertoire par un slash
        $this->prefix = rtrim($prefix, '\\') . '\\';
        $this->baseDir = rtrim($baseDir, '/') . '/';
    }

    public function loadClass(string $className): void
    {
        // la classe n'appartient pas à ce préfixe : un autre autoloader s'en chargera
        if (strpos($className, $this->prefix) !== 0) {
            return;
        }
        $relative = substr($className, strlen($this->prefix));
        $file = $this->baseDir . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require_once $file;
        }
    }

    public function register(): void
    {
        spl_autoload_register([$this, 'loadClass']);
    }
}
