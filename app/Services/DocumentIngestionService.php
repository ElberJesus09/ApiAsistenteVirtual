<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use RuntimeException;
use Smalot\PdfParser\Parser;

class DocumentIngestionService
{
    public function __construct(
        private readonly OpenAiService $openAi,
        private readonly SupabaseVectorStore $vectorStore,
    ) {}

    public function ingestText(string $title, string $text, array $metadata = []): array
    {
        $chunks = $this->chunkText($text);

        if ($chunks === []) {
            throw new RuntimeException('The document does not contain readable text.');
        }

        $saved = [];

        foreach ($chunks as $index => $chunk) {
            $embedding = $this->openAi->createSmallEmbedding($chunk);
            $saved[] = $this->vectorStore->insertDocumentChunk(
                $title,
                $chunk,
                $index,
                $embedding,
                $metadata,
            );
        }

        return [
            'title' => $title,
            'chunks' => count($chunks),
            'saved' => $saved,
        ];
    }

    public function textFromUpload(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if ($extension === 'pdf') {
            return $this->textFromPdf($file);
        }

        if (! in_array($extension, ['txt', 'md', 'csv', 'json', 'log'], true)) {
            throw new RuntimeException('Solo se soportan archivos pdf, txt, md, csv, json y log.');
        }

        return trim((string) file_get_contents($file->getRealPath()));
    }

    private function textFromPdf(UploadedFile $file): string
    {
        $text = trim((new Parser())->parseFile($file->getRealPath())->getText());

        if ($text === '') {
            throw new RuntimeException('No se pudo extraer texto del PDF. Si es un PDF escaneado como imagen, primero necesita OCR.');
        }

        return $text;
    }

    private function chunkText(string $text): array
    {
        $clean = preg_replace("/[ \t]+/", ' ', trim($text));
        $clean = preg_replace("/(\r?\n){3,}/", "\n\n", (string) $clean);

        if ($clean === '') {
            return [];
        }

        $chunkSize = 5000;
        $overlap = 500;
        $chunks = [];
        $length = strlen($clean);

        for ($start = 0; $start < $length; $start += ($chunkSize - $overlap)) {
            $chunk = trim(substr($clean, $start, $chunkSize));

            if ($chunk !== '') {
                $chunks[] = $chunk;
            }
        }

        return $chunks;
    }
}
