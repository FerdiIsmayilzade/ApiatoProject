<?php

namespace App\Containers\AppSection\Resume\UI\WEB\Controllers;

use App\Containers\AppSection\Resume\Tasks\BuildResumeDataTask;
use App\Ship\Parents\Controllers\WebController;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

final class DownloadResumeController extends WebController
{
    public function __invoke(BuildResumeDataTask $resumeData): Response
    {
        $options = new Options();
        $options->setDefaultFont('DejaVu Sans');
        $options->setIsRemoteEnabled(false);

        $pdf = new Dompdf($options);
        $data = $resumeData->run();
        $pdf->loadHtml(view('appSection@authentication::resume-pdf', $data)->render(), 'UTF-8');
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . (Str::slug($data['profile']?->name ?? 'portfolio') ?: 'portfolio') . '-CV.pdf"',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }
}
