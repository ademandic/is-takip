<?php

namespace App\Http\Controllers;

use App\Models\Is;
use App\Models\Musteri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreIsRequest;
use App\Http\Requests\UpdateIsRequest;
use App\Services\IsService;

class IsController extends Controller
{
    protected $isService;

    public function __construct(IsService $isService)
    {
        $this->isService = $isService;
    }
    public function index(Request $request)
    {
        $isler = $this->isService->getPaginatedIsler($request->input('arama'));

        return view('isler.index', compact('isler'));
    }

    public function create()
    {
        $yeniIsNo = $this->isService->generateNextIsNo();
        $musteriler = $this->isService->getAllMusteriler();

        return view('isler.create', compact('musteriler', 'yeniIsNo'));
    }

    public function store(StoreIsRequest $request)
    {
        try {
            $this->isService->createIs($request->validated());

            return redirect()->route('isler.index')->with('success', 'İş başarıyla eklendi!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'İş eklenirken bir hata oluştu: ' . $e->getMessage());
        }
    }

    public function edit(Is $is)
    {
        $musteriler = $this->isService->getAllMusteriler();
        return view('isler.edit', compact('is', 'musteriler'));
    }

    public function update(UpdateIsRequest $request, Is $is)
    {
        try {
            $this->isService->updateIs($is, $request->validated());

            return redirect()->route('isler.index')->with('success', 'İş başarıyla güncellendi!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'İş güncellenirken bir hata oluştu: ' . $e->getMessage());
        }
    }

    public function destroy(Is $is)
    {
        try {
            $this->isService->deleteIs($is);

            return redirect()->route('isler.index')->with('success', 'İş başarıyla silindi!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'İş silinirken bir hata oluştu: ' . $e->getMessage());
        }
    }
}