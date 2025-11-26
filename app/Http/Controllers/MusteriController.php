<?php

namespace App\Http\Controllers;

use App\Models\Musteri;
use Illuminate\Http\Request;
use App\Http\Requests\StoreMusteriRequest;
use App\Http\Requests\UpdateMusteriRequest;

class MusteriController extends Controller
{
    public function index()
    {
        $musteriler = Musteri::latest()->paginate(15);
        return view('musteriler.index', compact('musteriler'));
    }

    public function create()
    {
        return view('musteriler.create');
    }

    public function store(StoreMusteriRequest $request)
    {
        try {
            Musteri::create($request->only([
                'ad',
                'musteri_unvan',
                'tipi',
                'adres',
                'ilgili_kisi',
                'ilgili_kisi_email'
            ]));

            return redirect()->route('musteriler.index')->with('success', 'Müşteri başarıyla eklendi!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Müşteri eklenirken bir hata oluştu: ' . $e->getMessage());
        }
    }

    public function edit(Musteri $musteri)
    {
        return view('musteriler.edit', compact('musteri'));
    }

    public function update(UpdateMusteriRequest $request, Musteri $musteri)
    {
        try {
            $musteri->update($request->only([
                'ad',
                'musteri_unvan',
                'tipi',
                'adres',
                'ilgili_kisi',
                'ilgili_kisi_email'
            ]));

            return redirect()->route('musteriler.index')->with('success', 'Müşteri başarıyla güncellendi!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Müşteri güncellenirken bir hata oluştu: ' . $e->getMessage());
        }
    }

    public function destroy(Musteri $musteri)
    {
        try {
            $musteri->delete();

            return redirect()->route('musteriler.index')->with('success', 'Müşteri başarıyla silindi!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Müşteri silinirken bir hata oluştu: ' . $e->getMessage());
        }
    }
}