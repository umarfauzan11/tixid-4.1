<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\support\Str;
use illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Movieexport;
use App\Models\Schedule;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies'));
    }

    public function chartData() {
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();
        $data = [$movieActive, $movieNonActive];
        return response()->json([
            'data' => $data
        ]);
    }
    /**
     * Show the form for creating a new resource.
     */

    public function home(){
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'desc')->take(4)->get();
        return view('home', compact('movies'));
    }

    public function homeAllMovies(Request $request){
        $title = $request->search_movie;
        if($title != ""){
            $movies = Movie::where('title','LIKE','%'.$title.'%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }else{
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }

        return view('home_movies', compact('movies'));
    }

    public function movieSchedules($movie_id, Request $request)
    {
        // $q mewakilan model schedule
        // use $priceSort menggunakan variabel dalam function
        $priceSort = $request->price;
        if ($priceSort){
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function ($q) use ($priceSort){
                $q->orderBy('price', $priceSort);
            }, 'schedules.cinema'])->first();
        } else {
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        };

        return view('schedule.detail-film', compact('movie'));

    }

    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'required',
            'genre' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'age_rating' => 'required|string|max:10',
            'poster' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'required|min:10'
        ], [
            'title.required' => 'Judul wajib diisi',
            'duration.required' => 'Durasi wajib diisi',
            'genre.required' => 'Genre wajib diisi',
            'director.required' => 'Sutradara wajib diisi',
            'age_rating.required' => 'Rating usia wajib diisi',
            'age_rating.numeric' => 'Rating usia harus berupa angka',
            'poster.required' => 'Poster wajib diunggah',
            'poster.mimes' => 'Poster harus berupa file gambar (jpeg, png, jpg, gif, svg)',
            'description.required' => 'Deskripsi wajib diisi',
            'description.min' => 'Deskripsi minimal 10 karakter'
        ]);
        $gambar = $request->file('poster');
        $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
        $path = $gambar->storeAs('poster', $namaGambar, 'public');

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);
        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil ditambahkan');
        } else {
            return redirect()->route('admin.movies.create')->with('error', 'Data film gagal ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $movie = Movie::findOrFail($id);
        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'required',
            'genre' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'age_rating' => 'required|string|max:10',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'required|min:10'
        ], [
            'title.required' => 'Judul wajib diisi',
            'duration.required' => 'Durasi wajib diisi',
            'genre.required' => 'Genre wajib diisi',
            'director.required' => 'Sutradara wajib diisi',
            'age_rating.required' => 'Rating usia wajib diisi',
            'age_rating.numeric' => 'Rating usia harus berupa angka',
            'poster.mimes' => 'Poster harus berupa file gambar (jpeg, png, jpg, gif, svg)',
            'description.required' => 'Deskripsi wajib diisi',
            'description.min' => 'Deskripsi minimal 10 karakter'
        ]);

        $movie = Movie::findOrFail($id);

        if ($request->file('poster')) {
            //hapus gambar lama
            $fileSebelumnya = storage_path('app/public/' . $movie->poster);
            if (file_exists($fileSebelumnya)) {
                unlink($fileSebelumnya);
            }

            $gambar = $request->file('poster');
            $namaGambar = Str::random(5) . "-poster." . $gambar->getClientOriginalExtension();
            $path = $gambar->storeAs('poster', $namaGambar, 'public');
        } else {
            $path = $movie->poster;
        }

        $updateData = $movie->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);

        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', 'Data film berhasil diubah');
        } else {
            return redirect()->route('admin.movies.edit', $movie->id)->with('error', 'Data film gagal diubah');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedules = Schedule::where('movie_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.movies.index')
            ->with('error', 'Data film gagal dihapus karena memiliki jadwal tayang aktif');
        }

        $movie = Movie::findOrFail($id);

        // Hapus data film dari database
        $deleteData = $movie->delete();

        if ($deleteData) {
            return redirect()->route('admin.movies.index')->with('success', 'Data Film berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Data film gagal dihapus');
        }
    }

    /**
     * Toggle the active status of the movie.
     */
    public function toggleActive($id)
    {
        try {
            $movie = Movie::findOrFail($id);

            // Since button is only shown for active movies, always set to inactive (0)
            $movie->update(['actived' => 0]);

            return response()->json(['success' => true, 'actived' => $movie->actived]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function deactivate($id)
{
    $movie = Movie::findOrFail($id);

    $movie->actived = 0; // sesuaikan field
    $movie->save();

    return redirect()->back()->with('success', 'Film berhasil dinonaktifkan.');
}


    public function export() {
        // file yg diunduh
        $fileName = 'data-film.xlsx';
        // proses unduh
        return Excel::download(new Movieexport, $fileName);
    }

    public function trash()
    {
        $movieTrash = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movieTrash'));
    }

    public function restore($id)
    {
        $movie = Movie::onlyTrashed()->findOrFail($id);
        $movie->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Film berhasil dikembalikan');
    }

    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->findOrFail($id);

        // Hapus file poster dari storage jika ada
        if (!empty($movie->poster) && \Storage::disk('public')->exists($movie->poster)) {
            \Storage::disk('public')->delete($movie->poster);
        }
        $movie->forceDelete();
        return redirect()->back()->with('success', 'Film berhasil dihapus permanen');
    }

    public function datatables() {
        $movies = Movie::query();

        return DataTables::of($movies)
        ->addIndexColumn()
        ->addColumn('poster_img', function ($movie) {
            $url = asset('storage/' . $movie->poster);
            return '<img src="' . $url . '" width="70"/>';
        })
        ->addColumn('actived_badge', function($movie) {
            if ($movie->actived) {
                return '<span class="badge badge-success">Aktif</span>';
            } else {
                return '<span class="badge badge-danger">Nonaktif</span>';
            }
        })
        ->addColumn('action', function($movie) {
            $btnDetail = '<button type="button" class="btn btn-secondary" onclick=\'showModal(' . json_encode($movie) .')\'>Detail</button>';
            $btnEdit = '<a href="' . route('admin.movies.edit', $movie->id) . '" class="btn btn-primary">Edit</a>';
            $btnDelete = '<form action="' . route('admin.movies.delete', $movie->id) . '" method="POST" style="display:inline-block">
                ' . csrf_field() . ' ' . method_field('DELETE') . '
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>';

            $btnNonAktif = '';
            if ($movie->actived) {
                $btnNonAktif = '<form action="' . route('admin.movies.deactivate', $movie->id) . '" method="POST" style="display:inline-block;">
                    ' . csrf_field() . method_field('PATCH') . '
                    <button type="submit" class="btn btn-warning">Nonaktifkan</button>
                </form>';
                return '<div class="d-flex justify-content-center align-item-center gap-2">
                '. $btnDetail . $btnEdit . $btnDelete . $btnNonAktif . '</div>';
                }
        })
    ->rawColumns(['poster_img', 'actived_badge','action'])
    ->make(true);
    }
}