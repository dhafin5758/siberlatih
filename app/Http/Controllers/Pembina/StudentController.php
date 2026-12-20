<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __invoke(Request $request): View
    {
        $jurusan = $request->query('jurusan');
        $jurusan = in_array($jurusan, ['TKJ', 'RPL'], true) ? $jurusan : null;

        $students = User::query()->where('role', 'siswa')
            ->whereHas('studentProfile', function (Builder $query) use ($jurusan): void {
                if ($jurusan !== null) {
                    $query->where('jurusan', $jurusan);
                }
            })
            ->with('studentProfile')->withCount('solves')
            ->orderBy('name')->orderBy('id')
            ->paginate(15)->appends(['jurusan' => $jurusan]);

        return view('pembina.siswa.index', ['students' => $students, 'jurusan' => $jurusan]);
    }
}
