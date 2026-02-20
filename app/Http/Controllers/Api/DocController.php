<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentResource;
use App\Jobs\GenerateDocumentJob;
use App\Models\DocumentTemplate;
use App\Models\GeneratedDocument;
use App\Services\ResponseService;
use Illuminate\Http\Request;
use PhpParser\Comment\Doc;

class DocController extends Controller
{
    public function getAll(ResponseService $responseService)
    {
        $generatedDocuments = GeneratedDocument::all();

        return $responseService->successResponseWithResourceCollection(
            'All generated documents',
            DocumentResource::class,
            $generatedDocuments
        );
    }

    public function generate(Request $request, ResponseService $responseService)
    {
        $data = $request->all();

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $responseService->errorResponseWithKeyValueData([
                'message' => 'Invalid JSON: ' . json_last_error_msg()
            ], code: 400);
        }

        $template = DocumentTemplate::latest()->first();
        if (!$template) {
            return $responseService->errorResponseWithKeyValueData([
                'message' => 'Please upload a template first.'
            ], code: 409);
        }

        GenerateDocumentJob::dispatch($template, $data);
        return $responseService->successResponse("Document processed from JSON successfully!");
    }
}
