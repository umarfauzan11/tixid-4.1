<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use Illuminate\Http\Request;
use App\Exports\CinemaExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Schedule;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cinemas = Cinema::all();
        return view('admin.cinema.index', compact('cinemas'));
        // compact-> argumen pada fungsi yang akan sama dengan nama varieabel yang akana dikirim ke blade
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validasi
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10',
        ], [
            'name.required' => 'Nama bioskop harus diisi.',
            'name.min' => 'Nama bioskop minimal 3 karakter.',
            'location.required' => 'Detail lokasi harus diisi.',
            'location.min' => 'Detail lokasi minimal 10 karakter.',
        ]);
        //kirim data
        $createCinema = Cinema::create([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        //redirect / perpindahan halaman
        if($createCinema){
            return redirect()->route('admin.cinemas.index')->
            with('success', 'Data bioskop berhasil ditambahkan.');
        }else{
            return redirect()->back()->
            with('error', 'Data bioskop gagal ditambahkan.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $cinema = Cinema::find($id);
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //validasi
        $request->validate([
            'name' => 'required|min:3',
            'location' => 'required|min:10'
        ],[
            'name.required' => 'Nama bioskop harus diisi.',
            'name.min' => 'Nama bioskop minimal 3 karakter.',
            'location.required' => 'Detail lokasi harus diisi.',
            'location.min' => 'Detail lokasi minimal 10 karakter.',
        ]);
        // kirim data
        $updateCinema = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location,
        ]);
        if($updateCinema){
            return redirect()->route('admin.cinemas.index')->with('success', 'Data bioskop berhasil diupdate.');

        }else{
            return redirect()->back()->with('error', 'Data bioskop gagal diupdate.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        $schedules = Schedule::where('cinema_id', $id)->count();
        if($schedules){
            return redirect()->route('admin.cinemas.index')->with('failed','Tidak dapat menghapus data! Data tertaut dengan jadwal tayang');
        }
        //
        $deleteData = Cinema::where('id',$id)->delete();
        if($deleteData){
            return redirect()->route('admin.cinemas.index')->with('success', 'Data bioskop berhasil dihapus.');
        }else{
            return redirect()->back()->with('error', 'Data bioskop gagal dihapus.');
        }
    }

    public function export()
    {
        $fileName = 'data-cinema.xlsx';
        return Excel::download(new CinemaExport, $fileName);
    }

    public function trash(){
        $cinemaTrash = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemaTrash'));
    }

    public function restore($id){
        $restoreCinema = Cinema::onlyTrashed()->find($id);
        $restoreCinema->restore();
        return redirect()->route('admin.cinemas.index')->with('success', 'Data bioskop berhasil dikembalikan.');
    }

    public function deletePermanent($id)  {
        $deleteCinema = Cinema::onlyTrashed()->find($id);
        $deleteCinema->forceDelete();
        return redirect()->back()->with('success', 'Data bioskop berhasil dihapus permanen.');
    }

    public function datatables(){
        $cinemas = Cinema::query();
        return DataTables::of($cinemas)
        ->addIndexColumn()
        ->addColumn('action', function($cinema){
            $btnEdit = '<a href="'. route('admin.cinemas.edit', $cinema->id) .'" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = '
            <form action="'. route('admin.cinemas.delete', $cinema->id) .'" method="POST" class="display:inline-block">
                '. csrf_field() .'
                '. method_field("DELETE") .'
                <button type="submit" class="btn btn-danger">Hapus</button>
                </form>';
                return '<div class="d-flex justify-content-center align-items-center gap-2">'. $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view('schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        // whereHas('namarelasi', function($q) {...}) : argumen 1 (nama relasi di model), argumen 2 (query untuk filter data relasi) (optional)
        // whereHas('namarelasi') -> Movie::whereHas('schedules') -> ambil movie yang punya jadwal
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie',function($q){
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinema-schedules', compact('schedules'));
    }
}
