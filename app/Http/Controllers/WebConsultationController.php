<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\ForumPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class WebConsultationController extends Controller
{
    public function adminDashboard()
    {
        $total      = Consultation::count();
        $answered   = Consultation::where('status', 'answered')->count();
        $pending    = $total - $answered;
        $recent     = Consultation::with('user')->latest()->take(5)->get();
        $forumTotal = ForumPost::count();
        return view('admin.dashboard', compact('total', 'answered', 'pending', 'recent', 'forumTotal'));
    }

    public function adminIndex(Request $request)
    {
        $query = Consultation::with('user')->latest();
        if ($request->filled('status'))   $query->where('status', $request->status);
        if ($request->filled('category')) $query->where('category', $request->category);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('question', 'like', "%$s%")
                ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$s%")));
        }
        $consultations = $query->paginate(20);
        return view('admin.consultations', compact('consultations'));
    }

    public function answer(Request $request, $id)
    {
        $request->validate(['answer' => 'required|string|min:5']);
        Consultation::findOrFail($id)->update([
            'answer'      => $request->answer,
            'status'      => 'answered',
            'answered_at' => now(),
        ]);
        return back()->with('success', 'Jawaban berhasil disimpan.');
    }

    public function destroy($id)
    {
        $c = Consultation::findOrFail($id);
        // Hapus file lampiran jika ada
        if ($c->file_path && Storage::disk('public')->exists($c->file_path)) {
            Storage::disk('public')->delete($c->file_path);
        }
        $c->delete();
        return back()->with('success', 'Konsultasi berhasil dihapus.');
    }

    public function exportForm()
    {
        $totalAll      = Consultation::count();
        $totalAnswered = Consultation::where('status', 'answered')->count();
        $totalPending  = $totalAll - $totalAnswered;
        $firstDate     = Consultation::min('created_at');
        $lastDate      = Consultation::max('created_at');
        return view('admin.export', compact('totalAll', 'totalAnswered', 'totalPending', 'firstDate', 'lastDate'));
    }

    public function export(Request $request)
    {
        $request->validate([
            'date_from' => 'nullable|date',
            'date_to'   => 'nullable|date|after_or_equal:date_from',
        ], ['date_to.after_or_equal' => 'Tanggal akhir harus setelah tanggal awal.']);

        $query = Consultation::with('user')->orderBy('created_at', 'asc');
        if ($request->filled('date_from')) $query->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to'))   $query->whereDate('created_at', '<=', $request->date_to);
        if ($request->filled('status'))    $query->where('status', $request->status);
        if ($request->filled('category'))  $query->where('category', $request->category);
        $data = $query->get();

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Konsultasi');

        // Title
        $sheet->mergeCells('A1:J1');
        $sheet->setCellValue('A1', 'REKAP KONSULTASI — SIGINJAI');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '1A3A5C'], 'name' => 'Arial'],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Sub info
        $sheet->mergeCells('A2:J2');
        $rangeText = 'Semua Data';
        if ($request->date_from && $request->date_to) {
            $rangeText = 'Periode: ' . \Carbon\Carbon::parse($request->date_from)->format('d/m/Y')
                       . ' s/d ' . \Carbon\Carbon::parse($request->date_to)->format('d/m/Y');
        } elseif ($request->date_from) {
            $rangeText = 'Dari: ' . \Carbon\Carbon::parse($request->date_from)->format('d/m/Y');
        } elseif ($request->date_to) {
            $rangeText = 'Sampai: ' . \Carbon\Carbon::parse($request->date_to)->format('d/m/Y');
        }
        $sheet->setCellValue('A2', $rangeText . '  |  Diekspor: ' . now()->format('d/m/Y H:i') . '  |  Total: ' . $data->count() . ' data');
        $sheet->getStyle('A2')->applyFromArray([
            'font'      => ['size' => 10, 'color' => ['rgb' => '6B7D94'], 'name' => 'Arial'],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(18);
        $sheet->getRowDimension(3)->setRowHeight(6);

        // Header kolom
        $headers = ['No','Nama','Email','Tanggal','Kategori','Pertanyaan','Lampiran','Status','Jawaban','Tanggal Dijawab'];
        $cols    = ['A','B','C','D','E','F','G','H','I','J'];
        foreach ($headers as $i => $h) $sheet->setCellValue($cols[$i].'4', $h);
        $sheet->getStyle('A4:J4')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10, 'name' => 'Arial'],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1A3A5C']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '2D5F8A']]],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(20);

        // Data
        $row = 5;
        foreach ($data as $no => $c) {
            $isAnswered = $c->status === 'answered';
            $sheet->setCellValue('A'.$row, $no + 1);
            $sheet->setCellValue('B'.$row, $c->user->name  ?? '-');
            $sheet->setCellValue('C'.$row, $c->user->email ?? '-');
            $sheet->setCellValue('D'.$row, $c->created_at->format('d/m/Y H:i'));
            $sheet->setCellValue('E'.$row, $c->category);
            $sheet->setCellValue('F'.$row, $c->question);
            if ($c->file_url) {
                $displayName = $c->file_name ?? 'Lihat Lampiran';
                // Pastikan URL absolut
                $fullUrl = $c->file_url;
                if (!str_starts_with($fullUrl, 'http')) {
                    $fullUrl = rtrim(config('app.url'), '/') . '/' . ltrim($fullUrl, '/');
                }
                $sheet->setCellValue('G'.$row, $displayName);
                $sheet->getCell('G'.$row)->getHyperlink()->setUrl($fullUrl);
                $sheet->getStyle('G'.$row)->applyFromArray([
                    'font' => ['color' => ['rgb' => '1A3A5C'], 'underline' => true],
                ]);
            } else {
                $sheet->setCellValue('G'.$row, '-');
            }
            $sheet->setCellValue('H'.$row, $isAnswered ? 'Terjawab' : 'Belum Dijawab');
            $sheet->setCellValue('I'.$row, $c->answer ?? '-');
            $sheet->setCellValue('J'.$row, $c->answered_at ? $c->answered_at->format('d/m/Y H:i') : '-');

            $bg = ($no % 2 === 0) ? 'FFFFFF' : 'F4F7FB';
            $sheet->getStyle('A'.$row.':J'.$row)->applyFromArray([
                'font'      => ['name' => 'Arial', 'size' => 10],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
                'alignment' => ['vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E8EEF6']]],
            ]);
            foreach (['A','D','H','J'] as $col) {
                $sheet->getStyle($col.$row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }
            $sheet->getStyle('H'.$row)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => $isAnswered ? '1E8A5E' : 'E67E22']],
            ]);
            $row++;
        }

        // Summary
        if ($data->count() > 0) {
            $sheet->mergeCells('A'.$row.':G'.$row);
            $answeredCount = $data->where('status', 'answered')->count();
            $sheet->setCellValue('A'.$row, 'TOTAL: ' . $data->count() . ' data');
            $sheet->setCellValue('H'.$row, $answeredCount . ' Terjawab');
            $sheet->mergeCells('I'.$row.':J'.$row);
            $sheet->setCellValue('I'.$row, ($data->count() - $answeredCount) . ' Belum Dijawab');
            $sheet->getStyle('A'.$row.':J'.$row)->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'name' => 'Arial', 'size' => 10],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2D5F8A']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(18);
        }

        // Lebar kolom
        foreach (['A'=>6,'B'=>22,'C'=>28,'D'=>16,'E'=>18,'F'=>48,'G'=>18,'H'=>14,'I'=>55,'J'=>16] as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }
        $sheet->freezePane('A5');

        // Nama file
        $suffix = '_semua';
        if ($request->date_from && $request->date_to)
            $suffix = '_'.str_replace('-','',$request->date_from).'-'.str_replace('-','',$request->date_to);
        elseif ($request->date_from)
            $suffix = '_dari_'.str_replace('-','',$request->date_from);
        elseif ($request->date_to)
            $suffix = '_sampai_'.str_replace('-','',$request->date_to);

        // Nama file tetap rekap_konsultasi_...
        $fileName = 'rekap_konsultasi'.$suffix.'.xlsx';
        $writer   = new Xlsx($spreadsheet);

        // ── FIX: Gunakan file temp lalu stream, hindari masalah output buffer ──
        $tempFile = tempnam(sys_get_temp_dir(), 'siginjai_');
        $writer->save($tempFile);

        return response()->download($tempFile, $fileName, [
            'Content-Type'              => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition'       => 'attachment; filename="' . $fileName . '"',
            'Cache-Control'             => 'max-age=0, no-cache, no-store, must-revalidate',
            'Pragma'                    => 'no-cache',
            'Expires'                   => '0',
        ])->deleteFileAfterSend(true);
    }

    public function userIndex()
    {
        return view('user.consultation');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'question' => 'required|string|min:10',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ], [
            'question.min'   => 'Pertanyaan minimal 10 karakter.',
            'lampiran.mimes' => 'Format file tidak didukung. Gunakan PDF, DOC, DOCX, JPG, atau PNG.',
            'lampiran.max'   => 'Ukuran file maksimal 5MB.',
        ]);

        $fileName = $fileUrl = $filePath = null;

        if ($request->hasFile('lampiran') && $request->file('lampiran')->isValid()) {
            $file = $request->file('lampiran');

            // Sanitasi nama file: hilangkan karakter berbahaya
            $originalName = $file->getClientOriginalName();
            $safeName     = preg_replace('/[^a-zA-Z0-9.\-_]/', '_', $originalName);
            $uniqueName   = time() . '_' . $safeName;

            // Simpan ke storage/app/public/lampiran
            $filePath = $file->storeAs('lampiran', $uniqueName, 'public');

            if ($filePath) {
                $fileName = $originalName; // nama asli untuk tampilan
                $fileUrl  = asset('storage/' . $filePath); // URL absolut agar bisa dibuka dari mana saja
            }
        }

        Consultation::create([
            'user_id'   => session('user.id'),
            'category'  => $request->category,
            'question'  => $request->question,
            'status'    => 'pending',
            'file_name' => $fileName,
            'file_url'  => $fileUrl,   // simpan URL absolut agar portabel
            'file_path' => $filePath,
        ]);

        return redirect()->route('user.history')->with('success', 'Pertanyaan berhasil dikirim!');
    }

    public function history()
    {
        $consultations = Consultation::where('user_id', session('user.id'))->latest()->get();
        return view('user.history', compact('consultations'));
    }

    public function update(Request $request, $id)
    {
        $c = Consultation::findOrFail($id);

        // Hanya pemilik yang bisa edit
        if ($c->user_id !== session('user.id')) abort(403);

        // Tidak bisa edit jika sudah dijawab
        if ($c->status === 'answered') {
            return back()->with('error', 'Konsultasi yang sudah dijawab tidak dapat diedit.');
        }

        $request->validate([
            'category' => 'required|string',
            'question' => 'required|string|min:10',
            'lampiran' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ], [
            'question.min'   => 'Pertanyaan minimal 10 karakter.',
            'lampiran.mimes' => 'Format file tidak didukung. Gunakan PDF, DOC, DOCX, JPG, atau PNG.',
            'lampiran.max'   => 'Ukuran file maksimal 5MB.',
        ]);

        $data = [
            'category' => $request->category,
            'question' => $request->question,
        ];

        // Ganti file jika ada upload baru
        if ($request->hasFile('lampiran') && $request->file('lampiran')->isValid()) {
            // Hapus file lama
            if ($c->file_path && Storage::disk('public')->exists($c->file_path)) {
                Storage::disk('public')->delete($c->file_path);
            }

            $file         = $request->file('lampiran');
            $originalName = $file->getClientOriginalName();
            $safeName     = preg_replace('/[^a-zA-Z0-9.\-_]/', '_', $originalName);
            $uniqueName   = time() . '_' . $safeName;
            $filePath     = $file->storeAs('lampiran', $uniqueName, 'public');

            if ($filePath) {
                $data['file_name'] = $originalName;
                $data['file_url']  = asset('storage/' . $filePath);
                $data['file_path'] = $filePath;
            }
        }

        $c->update($data);

        return back()->with('success', 'Konsultasi berhasil diperbarui.');
    }
}