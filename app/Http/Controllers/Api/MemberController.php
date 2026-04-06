<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    /**
     * Menampilkan semua daftar member.
     */
    public function index()
    {
        $members = Member::all();
        return response()->json([
            'success' => true,
            'data'    => $members
        ], 200);
    }

    /**
     * Menyimpan member baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'member_code' => 'required|string|unique:members,member_code',
            'email'       => 'required|email|unique:members,email',
            'phone'       => 'nullable|string',
            'address'     => 'nullable|string',
            'status'      => 'required|string',
            'joined_at'   => 'required|date',
        ]);

        $member = Member::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Member berhasil ditambahkan!',
            'data'    => $member
        ], 201);
    }

    /**
     * Menampilkan detail satu member.
     */
    public function show(string $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'Member tidak ditemukan'], 404);
        }

        return response()->json(['success' => true, 'data' => $member], 200);
    }

    /**
     * Mengubah data member.
     */
    public function update(Request $request, string $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'Member tidak ditemukan'], 404);
        }

        $member->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data member berhasil diperbarui!',
            'data'    => $member
        ], 200);
    }

    /**
     * Menghapus member.
     */
    public function destroy(string $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'Member tidak ditemukan'], 404);
        }

        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Member berhasil dihapus!'
        ], 200);
    }
}