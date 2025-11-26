<?php

namespace App\Http\Controllers;

use App\Models\Is;
use App\Models\Teklif;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\TeknikData;
use Illuminate\Support\Facades\Storage;
use App\Models\File;
use App\Http\Requests\StoreTeklifRequest;
use App\Http\Requests\UpdateTeklifRequest;

class TeklifController extends Controller
{
public function index(Is $isler)
{
    $teklifler = $isler->teklifler()->latest()->get();
    return view('teklifler.index', compact('isler', 'teklifler'));
}

public function create(Is $isler)
{
    return view('teklifler.create', compact('isler'));
}

public function store(StoreTeklifRequest $request, Is $isler)
{
    try {
        $isler->teklifler()->create($request->only('teklif_no', 'aciklama', 'tutar', 'alis_tutar'));

        return redirect()->route('isler.teklifler.index', $isler->id)->with('success', 'Teklif başarıyla eklendi!');
    } catch (\Exception $e) {
        return redirect()->back()->withInput()->with('error', 'Teklif eklenirken bir hata oluştu: ' . $e->getMessage());
    }
}

public function edit(Is $isler, Teklif $teklif)
{
    return view('teklifler.edit', compact('isler', 'teklif'));
}

public function update(UpdateTeklifRequest $request, Is $isler, Teklif $teklif)
{
    try {
        $teklif->update($request->only('teklif_no', 'aciklama', 'tutar', 'alis_tutar'));

        return redirect()->route('isler.teklifler.index', $isler->id)->with('success', 'Teklif başarıyla güncellendi!');
    } catch (\Exception $e) {
        return redirect()->back()->withInput()->with('error', 'Teklif güncellenirken bir hata oluştu: ' . $e->getMessage());
    }
}

    public function destroy(Is $isler, Teklif $teklif)
    {
        try {
            $teklif->delete();

            return redirect()->route('isler.teklifler.index', $isler->id)->with('success', 'Teklif başarıyla silindi!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Teklif silinirken bir hata oluştu: ' . $e->getMessage());
        }
    }

    public function pdf(Is $isler, Teklif $teklif, TeknikData $teknikdata)
    {
        try {
            $teknikdata = TeknikData::where('is_id', $isler->id)->first();

            Pdf::setOptions([
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true,
            ]);

            $pdf = Pdf::loadView('teklifler.pdf', compact('isler', 'teklif', 'teknikdata'));

            $dosyaAdi = 'Teklif_' . $isler->is_no . '_' . now()->format('Ymd_His') . '.pdf';
            $dosyaPath = 'dosyalar/' . $dosyaAdi;

            Storage::disk('public')->put($dosyaPath, $pdf->output());

            File::create([
                'is_id' => $isler->id,
                'dosya_adi' => $dosyaAdi,
                'dosya_yolu' => $dosyaPath,
            ]);

            return $pdf->download($dosyaAdi);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'PDF oluşturulurken bir hata oluştu: ' . $e->getMessage());
        }
    }

}