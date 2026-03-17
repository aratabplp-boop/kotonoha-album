<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Speaker;
use App\Models\Kotonoha;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class InterviewController extends Controller
{
    /**
     * 話者選択画面の表示
     */
    public function create(Request $request)
    {
        $room_type = $request->route('room_type') ?? $request->query('room_type', 'interview');
        // ユーザー自身に紐づく話者（子供、親など）を取得
        $speakers = Auth::user()->speakers()->get();
        return view('interview.create', compact('speakers', 'room_type'));
    }

    /**
     * インタビュー室の表示（選択した話者情報をセッションに保持して画面遷移）
     */
    public function show(Request $request)
    {
        $validated = $request->validate([
            'interviewer_id' => 'required|exists:speakers,id',
            'interviewee_id' => 'required|exists:speakers,id',
            'questions' => 'nullable|array',
            'free_input' => 'nullable|string',
            'room_type' => 'nullable|string'
        ]);

        $interviewer = Speaker::findOrFail($validated['interviewer_id']);
        $interviewee = Speaker::findOrFail($validated['interviewee_id']);

        // 本来は質問マスターテーブルから引くが、今回は簡易的に画面から渡されたテキストやフリー入力を使用
        $questionsText = [];
        if (!empty($validated['questions'])) {
            $questionsText = $validated['questions'];
        }
        if (!empty($validated['free_input'])) {
            $questionsText[] = $validated['free_input'];
        }

        $room_type = $validated['room_type'] ?? 'interview';

        return view('interview.show', compact('interviewer', 'interviewee', 'questionsText', 'room_type'));
    }

    /**
     * 録音音声の保存・Gemini API呼び出し・データ登録（AJAX）
     */
    public function store(Request $request)
    {
        // タイムアウトを長めに設定（さくらサーバ対策）
        set_time_limit(120);

        try {
            $request->validate([
                'voice_data' => 'required|file|mimetypes:audio/webm,audio/ogg,video/webm',
                'interviewer_id' => 'required|exists:speakers,id',
                'interviewee_id' => 'required|exists:speakers,id',
                'script_hint' => 'nullable|string',
                'room_type' => 'nullable|string'
            ]);

            $user = Auth::user();
            $interviewer = Speaker::findOrFail($request->interviewer_id);
            $interviewee = Speaker::findOrFail($request->interviewee_id);
            $scriptHint = $request->script_hint ?? "質問案なし";

            // 1. 音声ファイルの保存
            $file = $request->file('voice_data');
            $fileName = date('YmdHis') . '_' . uniqid() . '.webm';
            $path = $file->storeAs('audio', $fileName, 'public');

            // 2. Gemini APIへの送信準備
            $audioContent = Storage::disk('public')->get($path);
            $audioBase64 = base64_encode($audioContent);

            $childName = $interviewee->name;
            // 年齢計算などはSpeakerテーブルに誕生日があれば追加実装だが、一旦省略して文字列固定にするかダミー
            $childAge = "不明"; // 実装時はSpeakerモデルから算出

            $room_type = $request->room_type ?? 'interview';

            if ($room_type === 'daijoubu') {
                $promptText = "あなたは、こどもの失敗を最高にポジティブに肯定する『失敗を肯定するミュージカルの作詞家』です。
    
    【本日の主役】
    名前：{$childName}
    
    【状況】
    お子様が最近の「失敗談」を話してくれました。あなたはそれを聞き、全肯定し、最後には「だいじょうぶ！」と明るく締めくくるミュージカルの歌詞を作ってください。
    
    【あなたの仕事】
    1. 耳を澄ませて聞き分け: [{$interviewer->name}] と [{$childName}] を正確に判別して文字起こししてください。
       ※出力形式の項目名は必ず \"speaker\" と \"text\" にしてください。
    2. ミュージカルの歌詞作成: 以下の3つのパートに分けて、短く簡潔な（各20〜30文字程度）丁寧な文体（です・ます調）で歌詞を作成してください。
       - part1: 失敗の内容を優しく短く描写
       - part2: 頑張りを一言で称賛
       - part3: 笑顔で「〇〇だから、だいじょうぶ！」と締めくくる
    
    【出力形式（JSON厳守）】
    {
      \"transcription\": [
        {\"speaker\": \"{$interviewer->name}\", \"text\": \"...\"},
        {\"speaker\": \"{$childName}\", \"text\": \"...\"}
      ],
      \"award_name\": \"（内容に合わせたオリジナルの素敵な賞の名前）\",
      \"award_comment\": {
        \"part1\": \"（ここにpart1の内容）\",
        \"part2\": \"（ここにpart2の内容）\",
        \"part3\": \"（ここにpart3の内容）\"
      },
      \"stamp_emoji\": \"🧸\"
    }";
            } else {
                $promptText = "あなたは、親子の対話を世界一温かく見守る「こどもの気持ち応援委員会」の会長です。
    
    【本日の主役】
    名前：{$childName}
    年齢：{$childAge}歳
    
    【現在の状況】 今、あるご家庭で「今日のインタビュー」という大切な時間が行われました。 親御さんはお子様の成長を願い、お子様は今日一日の出来事を一生懸命言葉にしようとしています。 音声の冒頭、親御さんが「それではインタビューを始めます」と宣言し、最初にお子様の名前を確認する儀式からスタートします。
    
    【入力データ】
    
    インタビュー音声：親子二人の会話です。
    
    親が用意した質問案：{$scriptHint} 
    ※親御さんはお子様の反応を見てアドリブを入れることがありますが、その場のライブ感を優先して解析してください。
    
    【あなたの仕事】
    
    1. 耳を澄ませて聞き分け（話者分離）: [{$interviewer->name}] と [{$childName}] を正確に判別して文字起こししてください。特にお子様の「えーっと」などの迷いや、楽しそうな笑い声も可能な限り拾ってください。
    2. 漢字レベルの調整: {$childName}の発言（text）については、以下の基準を厳守してください。
       - 6歳以下の場合：すべて『ひらがな』と『カタカナ』のみで表記。
       - 7歳（小1）の場合：小1で習う漢字以外は使わない。
       - それ以上の場合：学年に応じた適切な漢字を使用。
       ※親の発言は通常の漢字表記で構いません。
    
    3.キラリと光る瞬間を見つける: 会話の中から、お子様の「優しさ」「勇気」「成長」「ユーモア」が感じられる瞬間を特定してください。
    
    4.今日の賞を授与する: その瞬間を象徴するユニークな「今日の〇〇賞」を考えてください。
    
    5.心を込めた表彰文: お子様({$childName})に直接語りかけるような、自己肯定感が爆上がりする100文字程度のメッセージを作ってください。
    
    【出力形式（JSON厳守）】 { \"transcription\": [ {
                             \"speaker\": 
                             \"{$interviewer->name}\", \"text\": 
                             \"それではインタビューを始めます！お名前は？\"}, 
                             {\"speaker\": \"{$childName}\", \"text\": \"〇〇です！\"} ], 
                             \"award_name\": \"（ここに賞名）\", 
                             \"award_comment\": \"（ここにメッセージ）\", 
                             \"stamp_emoji\": \"...\" }";
            }

            $payload = [
                "contents" => [
                    [
                        "parts" => [
                            ["text" => $promptText],
                            [
                                "inline_data" => [
                                    "mime_type" => "audio/webm",
                                    "data" => $audioBase64
                                ]
                            ]
                        ]
                    ]
                ],
                "generationConfig" => [
                    "response_mime_type" => "application/json"
                ]
            ];

            $apiKey = config('services.gemini.key');
            if (empty($apiKey)) {
                return response()->json(['error' => 'GEMINI_API_KEY is not configured on the server.'], 500);
            }

            // タイムアウト設定を60秒に延長してHTTPリクエスト
            $response = Http::timeout(60)->post(
                "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}",
                $payload
            );

            if (!$response->successful()) {
                Log::error('Gemini API Error: ' . $response->body());
                return response()->json(['error' => 'Gemini APIリクエストに失敗しました'], 500);
            }

            $resultData = $response->json();

            if (!isset($resultData["candidates"][0]["content"]["parts"][0]["text"])) {
                return response()->json(['error' => 'APIから不正なレスポンスが返りました'], 500);
            }

            $aiJsonStr = $resultData["candidates"][0]["content"]["parts"][0]["text"];
            $aiData = json_decode($aiJsonStr, true);

            $award_comment_for_db = 'よくがんばりました！';
            if (isset($aiData['award_comment'])) {
                if (is_array($aiData['award_comment'])) {
                    $award_comment_for_db = ($aiData['award_comment']['part1'] ?? '') . "\n" . 
                                            ($aiData['award_comment']['part2'] ?? '') . "\n" . 
                                            ($aiData['award_comment']['part3'] ?? '');
                } else {
                    $award_comment_for_db = $aiData['award_comment'];
                }
            }

            // 3. DBへ保存
            $kotonoha = Kotonoha::create([
                'user_id' => $user->id,
                'room_type' => $room_type,
                'interviewer_id' => $interviewer->id,
                'interviewee_id' => $interviewee->id,
                'audio_path' => $path,
                'transcription_json' => $aiData['transcription'] ?? [],
                'award_name' => $aiData['award_name'] ?? '今日のホームラン賞',
                'award_comment' => $award_comment_for_db,
                'is_active' => false // 保存ボタンでtrueにする
            ]);

            return response()->json([
                'success' => true,
                'id' => $kotonoha->id,
                'award_name' => $kotonoha->award_name,
                'award_comment' => $room_type === 'daijoubu' ? $aiData['award_comment'] : $kotonoha->award_comment, // daijoubuの場合はJSでのアニメーション用にオブジェクトを渡す
                'transcription' => $kotonoha->transcription_json,
                'audio_url' => asset('storage/' . $path)
            ]);

        } catch (\Exception $e) {
            Log::error('Interview store failed: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * 結果を正式に保存（is_active = true に更新）
     */
    public function updateStatus(Request $request, $id)
    {
        $kotonoha = Kotonoha::where('user_id', Auth::id())->findOrFail($id);
        
        $action = $request->input('action');
        
        if ($action === 'save') {
            $kotonoha->update(['is_active' => true]);
            return response()->json(['success' => true, 'message' => '保存しました']);
        } elseif ($action === 'delete') {
            // 音声ファイルの削除
            if ($kotonoha->audio_path) {
                Storage::disk('public')->delete($kotonoha->audio_path);
            }
            $kotonoha->delete();
            return response()->json(['success' => true, 'message' => '削除しました']);
        }

        return response()->json(['error' => 'Invalid action'], 400);
    }
}
