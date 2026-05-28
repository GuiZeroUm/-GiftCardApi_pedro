<?php

namespace App\Http\Controllers;

use App\Models\GiftCard;
use App\Models\TransactionLog;
use App\Support\AuthUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GiftCardController extends Controller
{
    public function index(Request $request)
    {
        $userId = AuthUsuario::id($request);

        return response()->json(
            GiftCard::where('user_id', $userId)->orderByDesc('created_at')->get()
        );
    }

    public function create(Request $request)
    {
        $request->validate([
            'balance' => 'required|numeric|min:1',
        ]);

        $giftCard = GiftCard::create([
            'user_id' => AuthUsuario::id($request),
            'code' => strtoupper(Str::random(10)),
            'balance' => $request->balance,
        ]);

        return response()->json($giftCard, 201);
    }

    public function show(Request $request, string $code)
    {
        $giftCard = GiftCard::where('code', strtoupper($code))->first();

        if (! $giftCard) {
            return response()->json([
                'message' => 'Gift card não encontrado',
            ], 404);
        }

        return response()->json($giftCard);
    }

    public function redeem(Request $request, string $code)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $giftCard = GiftCard::where('code', strtoupper($code))->first();

        if (! $giftCard) {
            return response()->json([
                'message' => 'Gift card não encontrado',
            ], 404);
        }

        if (! $giftCard->is_active) {
            return response()->json([
                'message' => 'Gift card desativado',
            ], 400);
        }

        if ($giftCard->balance < $request->amount) {
            return response()->json([
                'message' => 'Saldo insuficiente',
            ], 400);
        }

        $previousBalance = $giftCard->balance;
        $giftCard->balance -= $request->amount;
        $giftCard->save();

        TransactionLog::create([
            'gift_card_id' => $giftCard->id,
            'amount' => $request->amount,
            'previous_balance' => $previousBalance,
            'new_balance' => $giftCard->balance,
        ]);

        return response()->json([
            'message' => 'Resgate realizado',
            'remaining_balance' => $giftCard->balance,
            'gift_card' => $giftCard->fresh(),
        ]);
    }
}
