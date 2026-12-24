<?php

namespace App\Http\Controllers;

use App\Exports\MasterItemsExport;
use App\Models\KategoriItem;
use App\Models\MasterItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::with('kategoriItems:id,nama')->orderBy('id');

        if (! empty($kode)) {
            $data_search->where('kode', $kode);
        }
        if (! empty($nama)) {
            $data_search->where('nama', 'LIKE', '%'.$nama.'%');
        }
        if ($hargamin !== null && $hargamin !== '') {
            $data_search->where('harga_beli', '>=', $hargamin);
        }
        if ($hargamax !== null && $hargamax !== '') {
            $data_search->where('harga_beli', '<=', $hargamax);
        }

        $data = $data_search->get([
            'id', 'kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier', 'foto',
        ])->map(function (MasterItem $item) {
            return [
                'kode' => $item->kode,
                'nama' => $item->nama,
                'jenis' => $item->jenis,
                'harga_beli' => $item->harga_beli,
                'laba' => $item->laba,
                'supplier' => $item->supplier,
                'foto' => $item->foto,
                'kategori' => $item->kategoriItems->pluck('nama')->implode(', '),
            ];
        });

        return response()->json([
            'status' => 200,
            'data' => $data,
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = null;
        } else {
            $item = MasterItem::with('kategoriItems')->findOrFail($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        $data['kategori_items'] = KategoriItem::orderBy('kode')->get();

        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::with('kategoriItems')->where('kode', $kode)->firstOrFail();

        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga_beli' => 'required|numeric|min:0',
            'laba' => 'required|numeric|min:0',
            'supplier' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'kategori_items' => 'nullable|array',
            'kategori_items.*' => Rule::exists('kategori_items', 'id')->whereNull('deleted_at'),
        ]);

        if ($method == 'new') {
            $data_item = new MasterItem;
            $kode = MasterItem::withTrashed()->max('id') + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
        } else {
            $data_item = MasterItem::findOrFail($id);
            $kode = $data_item->kode;
        }

        $fotoLama = $data_item->foto;

        if ($request->hasFile('foto')) {
            $data_item->foto = $request->file('foto')->store('master-items', 'public');
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;

        try {
            DB::transaction(function () use ($data_item, $request) {
                $data_item->save();
                $data_item->kategoriItems()->sync($request->input('kategori_items', []));
            });
        } catch (\Throwable $e) {
            if ($request->hasFile('foto')) {
                Storage::disk('public')->delete($data_item->foto);
            }
            throw $e;
        }

        if ($request->hasFile('foto') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect('master-items');
    }

    public function delete($id)
    {
        MasterItem::findOrFail($id)->delete();

        return redirect('master-items');
    }

    public function exportExcel()
    {
        return Excel::download(new MasterItemsExport, 'master-items.xlsx');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach ($data as $item) {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'];
        $random = rand(0, 4);

        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'];
        $random = rand(0, 4);

        return $array[$random];
    }
}
