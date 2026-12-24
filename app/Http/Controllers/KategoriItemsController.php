<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KategoriItemsController extends Controller
{
    public function index()
    {
        return view('kategori_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;

        $data_search = KategoriItem::with('masterItems:id,kode,nama')
            ->withCount('masterItems')
            ->orderBy('id');

        if (!empty($kode)) {
            $data_search->where('kode', $kode);
        }
        if (!empty($nama)) {
            $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        }

        $data_search = $data_search->get(['id', 'kode', 'nama']);

        return response()->json([
            'status' => 200,
            'data' => $data_search,
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = null;
        } else {
            $item = KategoriItem::findOrFail($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        return view('kategori_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = KategoriItem::with('masterItems')
            ->where('kode', $kode)
            ->firstOrFail();
        return view('kategori_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $rules = [
            'kode' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
        ];

        if ($method == 'new') {
            $rules['kode'] .= '|unique:kategori_items,kode';
            $data_item = new KategoriItem;
        } else {
            $rules['kode'] .= '|unique:kategori_items,kode,' . $id;
            $data_item = KategoriItem::findOrFail($id);
        }

        $validated = $request->validate($rules);

        $data_item->kode = $validated['kode'];
        $data_item->nama = $validated['nama'];
        $data_item->save();

        return redirect('kategori-items');
    }

    public function delete($id)
    {
        KategoriItem::findOrFail($id)->delete();
        return redirect('kategori-items');
    }

    public function printPdf($kode)
    {
        $kategori = KategoriItem::with('masterItems')
            ->where('kode', $kode)
            ->firstOrFail();

        $printedAt = now()->format('d/m/Y H:i:s');

        $pdf = Pdf::loadView('kategori_items.pdf.index', compact('kategori', 'printedAt'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('kategori-' . $kategori->kode . '.pdf');
    }
}
