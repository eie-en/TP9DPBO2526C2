<?php

require_once __DIR__.'/KontrakView.php';

class ViewJadwal implements KontrakView
{
    private string $skinPath;
    private string $formPath;

    public function __construct(string $skinPath = '', string $formPath = '')
    {
        $this->skinPath = $skinPath ?: __DIR__.'/../template/skinJadwal.html';
        $this->formPath = $formPath ?: __DIR__.'/../template/formJadwal.html';
    }

    public function renderDaftar(string $tableRowsHtml, int $totalData): string
    {
        $template = file_get_contents($this->skinPath);

        $tokens = [
            '{{TABLE_ROWS}}' => $tableRowsHtml,
            '{{TOTAL_DATA}}' => (string) $totalData,
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }

    public function renderForm(string $title, string $action, array $formData = []): string
    {
        $template = file_get_contents($this->formPath);

        $tokens = [
            '{{FORM_TITLE}}' => htmlspecialchars($title),
            '{{ACTION}}' => htmlspecialchars($action),
            '{{ID}}' => htmlspecialchars((string) ($formData['id'] ?? '')),
            '{{KANDIDAT_OPTIONS}}' => $formData['kandidatOptions'] ?? '',
            '{{TANGGAL}}' => htmlspecialchars($formData['tanggal'] ?? ''),
            '{{WAKTU}}' => htmlspecialchars($formData['waktu'] ?? ''),
        ];

        return str_replace(array_keys($tokens), array_values($tokens), $template);
    }
}
