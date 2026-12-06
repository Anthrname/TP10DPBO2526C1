<?php
abstract class BaseViewModel {
    protected function escape(mixed $value): string {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    protected function loadTemplate(string $filename): string {
        $path = __DIR__ . '/../Views/' . $filename;
        if (!file_exists($path)) {
            return "<p>Template {$this->escape($filename)} tidak ditemukan.</p>";
        }
        return file_get_contents($path);
    }

    protected function bind(string $template, array $placeholders): string {
        return str_replace(array_keys($placeholders), array_values($placeholders), $template);
    }

    protected function renderLayout(string $title, string $activeEntity, string $contentHtml): string {
        $layout = $this->loadTemplate('layout.html');
        return $this->bind($layout, [
            '{{title}}' => $this->escape($title),
            '{{active_pendaftaran}}' => $activeEntity === 'pendaftaran' ? 'active' : '',
            '{{active_event}}' => $activeEntity === 'event' ? 'active' : '',
            '{{active_peserta}}' => $activeEntity === 'peserta' ? 'active' : '',
            '{{active_kategori}}' => $activeEntity === 'kategori' ? 'active' : '',
            '{{content}}' => $contentHtml,
        ]);
    }
}
