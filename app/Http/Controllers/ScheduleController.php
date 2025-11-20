<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use App\Models\cinema;
use App\Models\movie;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cinemas = cinema::all();
        $movies = movie::all();
        // with(): mengambil fungsi relasi dari model, untuk mengakses detail relasiz
        $schedules = Schedule::with('cinema', 'movie')->get();
        return view('staff.schedule.index', compact('cinemas', 'movies', 'schedules'));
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
        //
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'hours.*' => 'required', // setiap array harus ada isinya
            'price' => 'required|numeric',
            //karena hours array, jadi yang harus divalidasi itemnya -> "hours"
        ], [
            'cinema_id.required' => 'Bioskop harus diisi',
            'movie_id.required' => 'Film harus diisi',
            'hours.*.required' => 'Jam tayang tidak boleh kosong',
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus berupa angka',
        ]);

        // ambil data jika sudah ada berdasarkan bioskop dan film yg sama
        $schedule = Schedule::where('cinema_id', $request->cinema_id)
            ->where('movie_id', $request->movie_id)->first();
            // jika ada data jam yang sebelumnya
            if($schedule){
                $hours = $schedule['hours'];
            } else {
                $hours = [];
                // kalau blm ada data, hours harus dibuat kosong dulu
            }
            // gabungkan data jam lama dengan yg baru dr input ($request->hours)
            $mergeHours = array_merge($hours, $request->hours);
            // jika ada data duplikat, hapus data duplikat
            $newHours = array_unique($mergeHours);

            // updateOrCreate: update jika ada, create jika tidak ada
        $createSchedule = Schedule::updateOrCreate([
            // acuan update berdasarkan data bioskop dan film yang sama
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
            // 'actived' => 1,
        ],[
            'hours' => $newHours, // simpan yg sudah digabung dan dihapus duplikatnya
            'price' => $request->price,
        ]);

        if ($createSchedule) {
            return redirect()->route('staff.schedules.index')->with('success','Berhasil menambah data jadwal');
        } else {
            return redirect()->back()->with('failed','Gagal menambah data jadwal');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule, $id)
{
    $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
    return view('staff.schedule.edit', compact('schedule'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        //
        $request->validate([
            'hours.*' => 'required|date_format:H:i', // setiap array harus ada isinya
            'price' => 'required',
            //karena hours array, jadi yang harus divalidasi itemnya -> "hours"
        ], [
            'hours.*.required' => 'Jam tayang tidak boleh kosong',
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus berupa angka',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan jam dan menit',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'hours' => $request->hours,
            'price' => $request->price,
        ]);

        if ($updateData){
            return redirect()->route('staff.schedules.index')->with('success','Berhasil mengubah data jadwal');
        } else {
            return redirect()->back()->with('failed','Gagal mengubah data jadwal');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        Schedule::where('id', $id)->delete();
               return redirect()->route('staff.schedules.index')->with('success','Berhasil menghapus data jadwal');
    }

    public function trash(){

        // ORM yang digunakan terkait soft deletes
        // onlyTrashed() -> filter data yang sudah dihapus, delete_at BUKAN NULL
        // restore() -> mengembalikan data yang sudah dihapus (menghapus nilai tanggal paa deleted)_at
        // forceDelete() -> menghappus data secata oernaban, data dihilangkan bahkn dari databasenya
        $scheduleTrash = Schedule::with(['cinema', 'movie'])->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id){
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)  {
        $schedule = Schedule::onlyTrashed()->find($id);
        $schedule->forceDelete();
        return redirect()->back()->with('success', 'data berhasil dihapus permanen');
    }

    public function datatables(){
        $schedules = Schedule::with('cinema', 'movie');
        return DataTables::of($schedules)
        ->addIndexColumn()
        ->addColumn('cinema_name', function($schedule){
            return $schedule->cinema->name;
        })
        ->addColumn('movie_title', function($schedule){
            return $schedule->movie->title;
        })
        ->addColumn('hours_display', function($schedule){
            return implode(', ', $schedule->hours);
        })
        ->addColumn('action', function($schedule){
            $btnEdit = '<a href="'. route('staff.schedules.edit', $schedule->id) .'" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = '
            <form action="'. route('staff.schedules.delete', $schedule->id) .'" method="POST" class="display:inline-block">
                '. csrf_field() .'
                '. method_field("DELETE") .'
                <button type="submit" class="btn btn-danger">Hapus</button>
                </form>';
                return '<div class="d-flex justify-content-center align-items-center gap-2">'. $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['action'])
        ->filter(function ($query) {
            if (request()->has('search') && !empty(request()->search['value'])) {
                $search = request()->search['value'];
                $query->whereHas('cinema', function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                })->orWhereHas('movie', function($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%');
                });
            }
        })
        ->make(true);
    }
}
