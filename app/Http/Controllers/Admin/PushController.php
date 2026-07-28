<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirebaseMessagingService;
use Illuminate\Support\Facades\Auth;
use App\Models\PushToken;
use App\Services\WebPushService;
use Illuminate\Support\Facades\Log;

class PushController extends Controller
{
    protected $firebase;
    protected $webPush;

    public function __construct(FirebaseMessagingService $firebase)
    {
        $this->firebase = $firebase;
    }

    /**
     * Send test push to a specific token (admin only).
     * POST body: token, title, body, data (optional)
     */
    public function sendTest(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'title' => 'required|string',
            'body' => 'required|string',
            'data' => 'array',
        ]);

        $token = $request->input('token');
        $title = $request->input('title');
        $body = $request->input('body');
        $data = $request->input('data', []);
        try {
            $result = $this->firebase->sendToToken($token, $title, $body, $data);
            return response()->json($result);
        } catch (\Throwable $e) {
            // Catch unexpected exceptions so the admin UI gets a JSON error response
            \Log::error('Admin PushController sendTest error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['ok' => false, 'error' => 'Internal server error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Admin push index - list registered tokens
     */
    public function index(Request $request, WebPushService $webPush)
    {
        $this->webPush = $webPush;
        $perPage = 10;
        // allow optional platform filter
        $platform = $request->query('platform');
        $query = PushToken::with('user')->orderBy('last_seen_at', 'desc');
        if ($platform) {
            $query->where('platform', $platform);
        }
        $tokens = $query->paginate($perPage)->appends($request->query());
        return view('admin.push.index', compact('tokens', 'platform'));
    }

    /**
     * Send bulk notifications to selected token ids.
     * body: { ids: [1,2], title, body, data }
     */
    public function sendBulk(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'title' => 'required|string',
            'body' => 'required|string',
            'data' => 'array',
        ]);

        $ids = $request->input('ids', []);
        $title = $request->input('title');
        $body = $request->input('body');
        $data = $request->input('data', []);

        $results = [];
        $rows = PushToken::whereIn('id', $ids)->get();
        foreach ($rows as $row) {
            $token = $row->token;
            $res = $this->sendByTokenString($token, $title, $body, $data);
            $results[$row->id] = $res;
        }

        return response()->json(['ok' => true, 'results' => $results]);
    }

    /**
     * Send single notification to a token (by id or raw token)
     */
    public function sendSingle(Request $request)
    {
        $request->validate([
            'id' => 'nullable|integer',
            'token' => 'nullable|string',
            'title' => 'required|string',
            'body' => 'required|string',
            'data' => 'array',
        ]);

        $title = $request->input('title');
        $body = $request->input('body');
        $data = $request->input('data', []);

        $token = $request->input('token');
        if (!$token && $request->filled('id')) {
            $row = PushToken::find($request->input('id'));
            if (!$row) return response()->json(['ok' => false, 'error' => 'token not found'], 404);
            $token = $row->token;
        }

        if (!$token) return response()->json(['ok' => false, 'error' => 'no token provided'], 400);

        $res = $this->sendByTokenString($token, $title, $body, $data);
        return response()->json($res);
    }

    protected function sendByTokenString(string $token, string $title, string $body, array $data = []): array
    {
        // If token looks like JSON -> web-push
        $trim = ltrim($token);
        if ($trim !== '' && ($trim[0] === '{' || $trim[0] === '[')) {
            // web push
            $web = app(WebPushService::class);
            return $web->sendToSubscription($token, $title, $body, $data);
        }

        // else assume FCM token
        return $this->firebase->sendToToken($token, $title, $body, $data);
    }
}

