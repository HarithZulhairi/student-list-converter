<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Exports\StudentListExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class DocumentConverter extends Component
{
    use WithFileUploads;

    public $title = '';
    public $description = '';
    public $generatedDate;
    public $generatedInputDate;
    public $file;
    
    public $previewData = [];
    public $isHaltedForPreview = false;

    public function mount()
    {
        $this->generatedDate = now()->format('d/m/Y');
        $this->generatedInputDate = now()->format('Y-m-d');
    }

    public function parseAndPreview()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:txt',
        ]);

        $contents = file_get_contents($this->file->getRealPath());
        $lines = explode("\n", $contents);
        $this->previewData = [];

        foreach ($lines as $line) {
            $line = trim($line);
            
            if ($line !== '' && str_contains($line, '%')) {
                $parts = explode('%', $line);
                
                if (isset($parts[0]) && is_numeric($parts[0])) {
                    $this->previewData[] = [
                        'no' => $parts[0] ?? '',
                        'name' => $parts[1] ?? '',
                        'ic' => $parts[2] ?? '',
                        'matric' => $parts[3] ?? '',
                        'course' => $parts[4] ?? '',
                        'faculty' => $parts[5] ?? '',
                    ];
                }
            }
        }

        $this->isHaltedForPreview = true;
    }

    public function returnToEdit()
    {
        $this->isHaltedForPreview = false;
        $this->file = null; 
    }

    private function getFileName()
    {
        return str_replace(' ', '_', $this->title) . '_' . now()->format('Ymd_His');
    }

    public function exportToExcel()
    {
        if (empty($this->previewData)) return;
        return Excel::download(new StudentListExport($this->previewData), $this->getFileName() . '.xlsx');
    }

    public function exportToCsv()
    {
        if (empty($this->previewData)) return;
        return Excel::download(new StudentListExport($this->previewData), $this->getFileName() . '.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    public function exportToPdf()
    {
        if (empty($this->previewData)) return;

        $pdf = Pdf::loadView('pdf.student-list', [
            'data' => $this->previewData,
            'title' => $this->title,
            'description' => $this->description,
            'generatedDate' => $this->generatedDate
        ])->setPaper('a4', 'landscape'); 

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $this->getFileName() . '.pdf');
    }

    public function render()
    {
        // Notice we are pointing to the clean 'livewire' folder now
        return view('components.document-converter');
    }
}