<?php

namespace App\Http\Controllers;

use App\Models\Kotonoha;
use App\Models\Speaker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $query = Kotonoha::where('user_id', Auth::id())
            ->with(['interviewer', 'interviewee'])
            ->orderBy('created_at', 'desc');

        // フィルタ: 話者 (主役のみ)
        if ($request->filled('speaker_id')) {
            $query->where('interviewee_id', $request->speaker_id);
        }

        // フィルタ: 部屋タイプ
        if ($request->filled('room_type')) {
            $query->where('room_type', $request->room_type);
        }

        $items = $query->get();
        $speakers = Speaker::where('user_id', Auth::id())->get();

        return view('album.index', compact('items', 'speakers'));
    }

    public function toggleFavorite(Kotonoha $kotonoha)
    {
        if ($kotonoha->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $kotonoha->is_favorite = !$kotonoha->is_favorite;
        $kotonoha->save();

        return response()->json([
            'success' => true,
            'is_favorite' => $kotonoha->is_favorite
        ]);
    }
}
