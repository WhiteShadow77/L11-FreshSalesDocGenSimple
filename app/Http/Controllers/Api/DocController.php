<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentResource;
use App\Jobs\GenerateDocumentJob;
use App\Models\DocumentTemplate;
use App\Models\GeneratedDocument;
use App\Services\DocService;
use App\Services\ResponseService;
use Illuminate\Http\Request;
use PhpParser\Comment\Doc;

class DocController extends Controller
{
    public function __construct(private DocService $docService)
    {
    }

    public function getAll(ResponseService $responseService)
    {
        $generatedDocuments = $this->docService->getAll()['docs'];
        $paginationData = $this->docService->getAll()['data'];

        $currentPage = $paginationData['paginator']->currentPage();

        $paginationData = [
            'pagination' => [
                'current_page' => $currentPage,
                'per_page' => $paginationData['paginator']->perPage(),
                'last_page' => $paginationData['paginator']->lastPage(),
                'path_url' => $paginationData['paginator']->path(),
                'pages' => $paginationData['paginator']->total(),
                'next_page_url' => $paginationData['paginator']->nextPageUrl(),
            ]
        ];

        if ($currentPage > 1) {
            $prevPageUrl = route('api.docs.all', [
                'page' => $currentPage - 1]);

            $paginationData['pagination']['previous_page_url'] = $prevPageUrl;;
        } else {
            $paginationData['pagination']['previous_page_url'] = null;;
        }

        return $responseService->successResponseWithResourceCollection(
            'All generated documents',
            DocumentResource::class,
            $generatedDocuments,
            $paginationData
        );
    }

    public function generate(Request $request, ResponseService $responseService)
    {
        $result = $this->docService->generate($request, $errorMessage, $code);

        if (!$result) {
            return $responseService->errorResponseWithKeyValueData([
                'message' => $errorMessage
            ], code: $code);
        }
        return $responseService->successResponse("Document processed from JSON successfully!");
    }
}
