<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

// Khusus admin: kelola petugas
class UserController extends Controller {
    private function rules($id = null) {
        return ['name'=>'required','email'=>'required|email|unique:users,email'.($id?",$id":''),
                'unit'=>'required|in:'.implode(',',array_keys(config('kopdes.units'))),'password'=>($id?'nullable':'required').'|min:8'];
    }
    public function index() { return view('users.index', ['users'=>User::where('role','petugas')->get()]); }
    public function store(Request $r) {
        $d = $r->validate($this->rules()); $d['password']=Hash::make($d['password']); $d['role']='petugas';
        User::forceCreate($d); return back()->with('ok','Petugas ditambahkan.');
    }
    public function update(Request $r, User $user) {
        $d = $r->validate($this->rules($user->id));
        if ($d['password'] ?? null) $d['password']=Hash::make($d['password']); else unset($d['password']);
        $user->forceFill($d)->save(); return back()->with('ok','Petugas diperbarui.');
    }
    public function destroy(User $user) { abort_if($user->role==='admin',403); $user->delete(); return back()->with('ok','Petugas dihapus.'); }
}
