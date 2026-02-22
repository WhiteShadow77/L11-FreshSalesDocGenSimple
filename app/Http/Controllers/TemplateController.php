<?php

namespace App\Http\Controllers;

use App\Services\ResponseService;
use App\Services\TemplateService;

class TemplateController extends Controller
{
    public function delete(TemplateService $templateService, ResponseService $responseService)
    {
        return $templateService->delete($responseService);
    }
}
