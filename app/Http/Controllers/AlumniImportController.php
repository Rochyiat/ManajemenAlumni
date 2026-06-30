<?php

namespace App\Http\Controllers;

use App\Services\ImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlumniImportController extends Controller
{
    public function __construct(
        protected ImportService $importService,
    ) {}

    public function index(): View
    {
        return view('alumni-management.import');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ]);

        $file = $request->file('csv_file');
        $filePath = $file->store('imports', 'local');

        $result = $this->importService->importCsv(storage_path("app/{$filePath}"));

        return redirect()->route('alumni-management.index')
            ->with('import_result', $result);
    }
}
