<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Exports\PromoExport;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $promos = Promo::all();
        return view('staff.promo.index', compact('promos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('staff.promo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi
        $request->validate([
            'discount' => 'required|numeric',
            'type' => 'required',
        ], [
            'discount.required' => 'Jumlah Promo harus diisi',
            'discount.numeric' => 'Jumlah promo wajib pakai angka',
            'type.required' => ' Promo harus diisi',
        ]);

        $promoCode = "HUT23" . Str::random(7);
        // kirim data
        $createPromo = Promo::create([
            'promo_code'=> $promoCode,
            'discount' => $request->discount,
            'type' => $request->type,
            'actived'=> 1,
        ]);

        // redirect / perpindahan halaman
        if ($createPromo) {
            return redirect()->route('staff.promos.index')->with('success','Berhasil membuat data Promo');
        } else {
            return redirect()->back()->with('failed','Gagal membuat data Promo');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $promo = Promo::find($id);
        return view('staff.promo.edit', compact('promo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $request->validate([
            'discount' => 'required|numeric',
            'type' => 'required',
        ], [
            'discount.required' => 'Jumlah Promo harus diisi',
            'discount.numeric' => 'Jumlah promo wajib pakai angka',
            'type.required' => ' Promo harus diisi',
        ]);

        // kirim data
        $findPromo = Promo::find($id);

        $updatePromo = Promo::where('id',$id)->update([
            'promo_code'=> $findPromo->promo_code,
            'discount' => $request->discount,
            'type' => $request->type,
            'actived'=> 1,
        ]);

        // redirect / perpindahan halaman
        if ($updatePromo) {
            return redirect()->route('staff.promos.index')->with('success','Berhasil mengubah data Promo');
        } else {
            return redirect()->back()->with('failed','Gagal mengubah data Promo');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $deleteData = Promo::where('id', $id)->delete();
        if ($deleteData) {
            return redirect()->route('staff.promos.index')->with('success','Berhasil menghapus data promo');
        } else {
            return redirect()->back()->with('failed','Gagal menghapus data promo');
        }
    }

    public function inactive($id)
    {
        $promo = Promo::find($id);
        if ($promo->actived) {
            $promo->actived = 0;
            $message = 'Berhasil non-aktifkan promo';
        } else {
            $promo->actived = 1;
            $message = 'Berhasil aktifkan promo';
        }
        if ($promo->save()) {
            return redirect()->route('staff.promos.index')->with('success', $message);
        } else {
            return redirect()->back()->with('failed', 'Gagal mengubah status promo');
        }
    }

    public function export()
    {
        $fileName = 'data-promo.xlsx';
        return Excel::download(new PromoExport, $fileName);
    }

    public function trash()
    {
        $promoTrash = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promoTrash'));
    }

    public function restore($id)
    {
        $restorePromo = Promo::onlyTrashed()->find($id);
        $restorePromo->restore();
        return redirect()->route('staff.promos.index')->with('success', 'Data promo berhasil dikembalikan.');
    }

    public function deletePermanent($id)
    {
        $deletePromo = Promo::onlyTrashed()->find($id);
        $deletePromo->forceDelete();
        return redirect()->back()->with('success', 'data berhasil dihapus permanen');
    }

    public function datatables(){
        $promos = Promo::query();
        return DataTables::of($promos)
        ->addIndexColumn()
        ->addColumn('promo_code_badge', function($promo){
            return '<span class="badge bg-primary">' . $promo->promo_code . '</span>';
        })
        ->addColumn('discount_display', function($promo){
            if ($promo->type == 'percentage'){
                return $promo->discount . '%';
            } else {
                return 'Rp ' . number_format($promo->discount, 0, ',', '.');
            }
        })
        ->addColumn('actived_badge', function($promo){
            if ($promo->actived){
                return '<span class="badge bg-success">Aktif</span>';
            } else {
                return '<span class="badge bg-danger">Non-Aktif</span>';
            }
        })
        ->addColumn('action', function($promo){
            $btnEdit = '<a href="'. route('staff.promos.edit', $promo->id) .'" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = '
            <form action="'. route('staff.promos.delete', $promo->id) .'" method="POST" class="display:inline-block">
                '. csrf_field() .'
                '. method_field("DELETE") .'
                <button type="submit" class="btn btn-danger">Hapus</button>
                </form>';
                $btnStatus = '';
                if($promo->actived){
                    $btnStatus = '
                    <form action="'. route('staff.promos.inactive', $promo->id) .'" method="POST" class="display:inline-block">
                '. csrf_field() .'
                '. method_field('PATCH') .'
                <button type="submit" class="btn btn-warning">Non-Aktif</button>
                </form>';
                } else {
                    $btnStatus = '
                    <form action="'. route('staff.promos.inactive', $promo->id) .'" method="POST" class="display:inline-block">
                '. csrf_field() .'
                '. method_field('PATCH') .'
                <button type="submit" class="btn btn-success">Aktifkan</button>
                </form>';
                }
                return '<div class="d-flex justify-content-center align-items-center gap-2">'. $btnEdit . $btnDelete . $btnStatus . '</div>';
        })
        ->rawColumns(['promo_code_badge', 'actived_badge', 'action'])
        ->make(true);
    }
}
