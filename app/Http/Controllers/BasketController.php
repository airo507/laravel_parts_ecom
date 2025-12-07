<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\SparePart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BasketController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        if ($userId) {
            $cartItems = CartItem::query()
                ->where('user_id', $userId)
                ->with('sparePart')
                ->get();
        } else {
            $sessionId = session()->getId();

            $cartItems = CartItem::query()
                ->where('session_id', $sessionId)
                ->with('sparePart')
                ->get();
        }

        $total = $cartItems->sum(function ($item) {
            return $item->quantity * ($item->sparePart->price ?? 0);
        });


        return view('basket.index', compact('cartItems', 'total'));
    }

    public function addToCart(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'spare_part_id' => 'required|integer|exists:spare_parts,id',
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        $userId = Auth::id();
        $sessionId = $userId ? null : session()->getId();
        $sparePartId = $validated['spare_part_id'];
        $quantity = (int)($validated['quantity'] ?? 1);

        $sparePart = SparePart::findOrFail($validated['spare_part_id']);

        // ищем строку корзины для этого owner'а и товара
        $cartItem = CartItem::query()
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->when(!$userId, fn ($q) => $q->where('session_id', $sessionId))
            ->where('spare_part_id', $sparePart->id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            $cartItem = CartItem::create([
            'user_id'       => $userId,
            'session_id'    => $sessionId,
            'spare_part_id' => $sparePart->id,
            'quantity'      => $quantity,
        ]);
        }

        return response()->json([
            'success'  => true,
            'message'  => 'Товар добавлен в корзину',
            'quantity' => $cartItem->quantity,
        ]);
    }

    public function updateQuantity(Request $request, $cartItemId)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        $userId = Auth::id();
        $sessionId = !$userId ? session()->getId() : null;

        // Находим товар в корзине
        $cartItem = CartItem::query()
            ->where('id', $cartItemId)
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when($sessionId, fn($q) => $q->where('session_id', $sessionId))
            ->with('sparePart')
            ->first();

        if (!$cartItem) {
            return response()->json([
                                        'success' => false,
                                        'message' => 'Товар не найден в корзине'
                                    ], 404);
        }

        // Проверяем наличие на складе (ошибка 422 для валидации)
        if ($cartItem->sparePart->quantity < $validated['quantity']) {
            return response()->json([
                                        'success' => false,
                                        'message' => 'Недостаточно товара на складе. Доступно: ' . $cartItem->sparePart->quantity
                                    ], 422);
        }

        // Обновляем количество
        $cartItem->quantity = $validated['quantity'];
        $cartItem->save();

        // Считаем суммы (в копейках, если price в копейках)
        $itemTotal = $cartItem->quantity * ($cartItem->sparePart->price ?? 0);
        $cartTotal = CartItem::query()
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when($sessionId, fn($q) => $q->where('session_id', $sessionId))
            ->with('sparePart')
            ->get()
            ->sum(function($item) {
                return $item->quantity * ($item->sparePart->price ?? 0);
            });

        return response()->json([
                                    'success' => true,
                                    'message' => 'Количество обновлено',
                                    'item_total' => $itemTotal,     // в копейках
                                    'cart_total' => $cartTotal,     // в копейках
                                    'quantity' => $cartItem->quantity
                                ]);
    }


    public function removeFromCart($cartItemId)
    {
        $userId = Auth::id();
        $sessionId = !$userId ? session()->getId() : null;

        $cartItem = CartItem::query()
            ->where('id', $cartItemId)
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when($sessionId, fn($q) => $q->where('session_id', $sessionId))
            ->first();

        if (!$cartItem) {
            return response()->json([
                                        'success' => false,
                                        'message' => 'Товар не найден в корзине'
                                    ], 404);
        }

        $cartItem->delete();

        // Считаем новую общую сумму
        $cartTotal = CartItem::query()
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->when($sessionId, fn($q) => $q->where('session_id', $sessionId))
            ->with('sparePart')
            ->get()
            ->sum(function($item) {
                return $item->quantity * ($item->sparePart->price ?? 0);
            });

        return response()->json([
                                    'success' => true,
                                    'message' => 'Товар удалён из корзины',
                                    'cart_total' => $cartTotal
                                ]);
    }

}
