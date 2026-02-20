<?php

namespace App\Jobs;

use App\Models\DocumentTemplate;
use App\Models\GeneratedDocument;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;

class GenerateDocumentJob implements ShouldQueue
{
    use Queueable;

    private DocumentTemplate $documentTemplate;
    private array $data;

    /**
     * Create a new job instance.
     */
    public function __construct(DocumentTemplate $documentTemplate, array $data)
    {
        $this->documentTemplate = $documentTemplate;
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $template = $this->documentTemplate;
        $data = $this->data;

        $templatePath = Storage::disk('template')->path($template->file_path);
        $dealId = $data['proposal_number'] ?? 'UNKNOWN';
        $fileName = "Proposal_{$dealId}.docx";
        $savePath =Storage::disk('public')->path($fileName);

        $templateProcessor = new TemplateProcessor($templatePath);

        $simpleData = array_filter($data, function ($value) {
            return !is_array($value);
        });

        $templateProcessor->setValues($simpleData);

        if (isset($data['services']) && is_array($data['services'])) {
            $templateProcessor->cloneRowAndSetValues('service_name', $data['services']);
        }

        $templateProcessor->saveAs($savePath);

        GeneratedDocument::create([
            'client_name' => $data['client_name'] ?? 'Unknown',
            'deal_id' => $dealId,
            'file_path' => $fileName,
            'document_template_id' => $template->id,
        ]);

    }
}
