<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\SparePart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BasketController extends Controller
{
    private function getOwnerData(): array
    {
        return [
            'user_id' => Auth::id(),
            'session_id' => Auth::check() ? null : session()->getId()
        ];
    }

    public function index()
    {
        ['user_id' => $userId, 'session_id' => $sessionId] = $this->getOwnerData();

        $cartItems = CartItem::query()
            ->forOwner($userId, $sessionId)
            ->with('sparePart')
            ->get();

        $total = $cartItems->sum(fn ($item) => $item->quantity * ($item->sparePart->price ?? 0));

        return view('basket.index', compact('cartItems', 'total'));
    }


    public function addToCart(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'spare_part_id' => 'required|integer|exists:spare_parts,id',
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        ['user_id' => $userId, 'session_id' => $sessionId] = $this->getOwnerData();
        $sparePartId = $validated['spare_part_id'];
        $quantity = (int) $validated['quantity'];

        $cartItem = CartItem::query()
            ->forOwner($userId, $sessionId)
            ->where('spare_part_id', $sparePartId)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $quantity);
        } else {
            CartItem::create([
                'user_id'       => $userId,
                'session_id'    => $sessionId,
                'spare_part_id' => $sparePartId,
                'quantity'      => $quantity,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Товар добавлен в корзину',
            'quantity' => $cartItem->quantity ?? $quantity,
        ]);
    }

    public function updateQuantity(Request $request, $cartItemId)
    {
        $validated = $request->validate(['quantity' => 'required|integer|min:1|max:10']);
        ['user_id' => $userId, 'session_id' => $sessionId] = $this->getOwnerData();

        $cartItem = CartItem::query()
            ->forOwner($userId, $sessionId)
            ->where('id', $cartItemId)
            ->with('sparePart')
            ->firstOrFail();

        // Проверка склада
        if ($cartItem->sparePart->quantity < $validated['quantity']) {
            return response()->json([
                'success' => false,
                'message' => 'Недостаточно товара на складе. Доступно: ' . $cartItem->sparePart->quantity
            ], 422);
        }

        $cartItem->update(['quantity' => $validated['quantity']]);

        $itemTotal = $cartItem->quantity * ($cartItem->sparePart->price ?? 0);

        $cartTotal = CartItem::query()
            ->forOwner($userId, $sessionId)
            ->with('sparePart')
            ->get()
            ->sum(fn($item) => $item->quantity * ($item->sparePart->price ?? 0));

        return response()->json([
            'success' => true,
            'item_total' => $itemTotal,
            'cart_total' => $cartTotal,
            'quantity' => $cartItem->quantity
        ]);
    }

    public function removeFromCart($cartItemId)
    {
        ['user_id' => $userId, 'session_id' => $sessionId] = $this->getOwnerData();

        $cartItem = CartItem::query()
            ->forOwner($userId, $sessionId)
            ->where('id', $cartItemId)
            ->firstOrFail();

        $cartItem->delete();

        $cartTotal = CartItem::query()
            ->forOwner($userId, $sessionId)
            ->with('sparePart')
            ->get()
            ->sum(fn($item) => $item->quantity * ($item->sparePart->price ?? 0));

        return response()->json([
            'success' => true,
            'message' => 'Товар удалён',
            'cart_total' => $cartTotal
        ]);
    }

}
