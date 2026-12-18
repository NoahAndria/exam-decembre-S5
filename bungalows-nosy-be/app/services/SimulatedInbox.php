<?php

namespace app\services;

class SimulatedInbox
{
    public function __construct(private string $directory)
    {
    }

    public function write(string $mail, string $html): bool
    {
        if (!is_dir($this->directory)) {
            return false;
        }
        $name = str_replace(['@', '.'], '', strtolower($mail));
        $name = preg_replace_callback('/[^a-z0-9_+-]/', static fn (array $match): string => rawurlencode($match[0]), $name);
        $target = $this->directory . '/' . $name . '.html';

        $temporary = @tempnam($this->directory, '.reset-');
        if ($temporary === false) {
            return false;
        }
        try {
            return @file_put_contents($temporary, $html, LOCK_EX) === strlen($html) && @rename($temporary, $target);
        } finally {
            if (is_file($temporary)) {
                @unlink($temporary);
            }
        }
    }
}
