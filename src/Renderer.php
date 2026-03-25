<?php

class Renderer
{
    private $basePath;

    public function __construct()
    {
        $this->basePath = dirname(__DIR__);
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    public function renderForm(array $data = []): string
    {
        ob_start();
        include $this->basePath . '/views/form.php';
        return ob_get_clean();
    }

    public function renderResults(array $numbers, array $stats, array $previousInput = []): string
    {
        ob_start();
        include $this->basePath . '/views/results.php';
        return ob_get_clean();
    }
}
