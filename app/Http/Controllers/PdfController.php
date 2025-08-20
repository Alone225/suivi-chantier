<?php

namespace App\Http\Controllers;

use App\Enums\ExpenseStatus;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function downloadProjectReport(Project $project)
    {
        // Eager load all the necessary data for the report to avoid performance issues.
        $project->load([
            'expenses' => fn($query) => $query->where('status', ExpenseStatus::Approuve),
            'paymentSchedules.payments',
            'tasks'
        ]);

        // Share data with the view and load it into the PDF generator.
        $pdf = Pdf::loadView('reports.project-summary', ['project' => $project]);

        // Stream the generated PDF back to the user for download.
        return $pdf->stream('rapport-projet-' . $project->name . '.pdf');
    }
}
