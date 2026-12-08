<?php
namespace App\Http\Controllers;
use App\Models\Ban;
use Illuminate\Http\Request;

class BanController extends Controller
{
    public function index() {
        $bans = Ban::latest()->paginate(10);
        return view('bans.index', compact('bans'));
    }
    public function create() { return view('bans.create'); }
    public function store(Request $request) {
        $request->validate(['kode_ban'=>'required|unique:bans','merek'=>'required','tipe_ban'=>'required','ukuran'=>'required','stok'=>'required|integer','harga'=>'required|numeric']);
        Ban::create($request->all());
        return redirect()->route('bans.index')->with('success', 'Data Ban berhasil ditambahkan!');
    }
    public function edit(Ban $ban) { return view('bans.edit', compact('ban')); }
    public function update(Request $request, Ban $ban) {
        $request->validate(['kode_ban'=>'required|unique:bans,kode_ban,'.$ban->id,'merek'=>'required','tipe_ban'=>'required','ukuran'=>'required','stok'=>'required|integer','harga'=>'required|numeric']);
        $ban->update($request->all());
        return redirect()->route('bans.index')->with('success', 'Data Ban berhasil diperbarui!');
    }
    public function destroy(Ban $ban) {
        $ban->delete();
        return redirect()->route('bans.index')->with('success', 'Data Ban berhasil dihapus!');
    }
}