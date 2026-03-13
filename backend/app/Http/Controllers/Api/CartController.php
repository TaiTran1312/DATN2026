<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartController extends Controller
{
    /**
     * Lấy danh sách giỏ hàng của user hiện tại (hoặc guest với user_id = 1)
     */
    public function index(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

<<<<<<< HEAD
=======
        // Lấy user_id từ header hoặc query param (cho guest = 1)
        $guestUserId = $request->header('X-Guest-User-Id') ?? $request->query('guest_user_id');

>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
        if ($user) {
            // User đã đăng nhập: lấy theo user_id
            $items = CartItem::with(['product', 'variant'])
                ->where('user_id', $user->id)
                ->get();
<<<<<<< HEAD
        } else {
            // Guest: luôn dùng user_id = 1, không tin vào header
            $items = CartItem::with(['product', 'variant'])
                ->where('user_id', 1)
=======
        } elseif ($guestUserId) {
            // Guest với user_id = 1: lấy theo user_id
            $items = CartItem::with(['product', 'variant'])
                ->where('user_id', $guestUserId)
                ->get();
        } else {
            // Fallback: lấy theo session_id
            $sessionId = $request->session()->getId();
            $items = CartItem::with(['product', 'variant'])
                ->where('session_id', $sessionId)
                ->whereNull('user_id')
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
                ->get();
        }

        $subtotal = $items->sum(function ($item) {
<<<<<<< HEAD
            // Giá gốc = discount_price nếu có, không thì base_price
            $basePrice = $item->product->discount_price ?? $item->product->base_price;
            // Cộng thêm price_extra từ variant nếu có
            $extra = ($item->variant && $item->variant->price_extra > 0) ? $item->variant->price_extra : 0;
            return ($basePrice + $extra) * $item->quantity;
=======
            $price = $item->variant ? $item->variant->final_price : $item->product->base_price;
            return $price * $item->quantity;
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
        });

        return response()->json([
            'items' => $items,
            'subtotal' => $subtotal,
            'total_items' => $items->count(),
        ]);
    }

    /**
     * Thêm sản phẩm vào giỏ (hỗ trợ cả user và guest với user_id = 1)
     */
    public function add(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => 'required|exists:product_variants,variant_id',
<<<<<<< HEAD
            'quantity' => 'required|integer|min:1',
=======
            'quantity'   => 'required|integer|min:1',
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
        ]);

        $variant = ProductVariant::findOrFail($validated['variant_id']);

        // Kiểm tra tồn kho
        if ($validated['quantity'] > $variant->stock) {
            return response()->json(['message' => 'Số lượng vượt quá tồn kho'], 422);
        }

        // Xác định user_id
        $user = Auth::guard('sanctum')->user();
<<<<<<< HEAD

        // Sử dụng user_id từ auth hoặc guest (mặc định = 1, không tin header)
        $userId = $user ? $user->id : 1;

        CartItem::create([
            'user_id' => $userId,
            'product_id' => $variant->product_id,
            'variant_id' => $validated['variant_id'],
            'quantity' => $validated['quantity'],
=======
        $guestUserId = $request->header('X-Guest-User-Id') ?? $request->query('guest_user_id');

        // Sử dụng user_id từ auth hoặc guest (mặc định = 1)
        $userId = $user ? $user->id : ($guestUserId ?? 1);

        CartItem::create([
            'user_id'    => $userId,
            'product_id' => $variant->product_id,
            'variant_id' => $validated['variant_id'],
            'quantity'   => $validated['quantity'],
            'price'      => $variant->price,
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
        ]);

        return response()->json(['message' => 'Đã thêm vào giỏ hàng']);
    }

    /**
     * Cập nhật số lượng sản phẩm trong giỏ
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
<<<<<<< HEAD
            'id' => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:1',
=======
            'id'         => 'required|exists:cart_items,id',
            'quantity'   => 'required|integer|min:1',
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
            'variant_id' => 'nullable|exists:product_variants,variant_id',
        ]);

        $cartItem = CartItem::findOrFail($validated['id']);

<<<<<<< HEAD
        // Kiểm tra ownership
        $user = Auth::guard('sanctum')->user();
        $ownerId = $user ? $user->id : 1;
        if ($cartItem->user_id != $ownerId) {
            return response()->json(['message' => 'Không có quyền cập nhật sản phẩm này'], 403);
        }

        // Cập nhật số lượng và variant_id (nếu gửi)
        $cartItem->update([
            'quantity' => $validated['quantity'],
=======
        // Cập nhật số lượng và variant_id (nếu gửi)
        $cartItem->update([
            'quantity'   => $validated['quantity'],
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
            'variant_id' => $validated['variant_id'] ?? $cartItem->variant_id,
        ]);

        // Tùy chọn: reload item với quan hệ để trả về thông tin đầy đủ
        $cartItem->load(['variant', 'variant.product']);

        return response()->json([
            'message' => 'Cập nhật số lượng thành công',
<<<<<<< HEAD
            'item' => $cartItem,
=======
            'item'    => $cartItem,
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
        ]);
    }

    /**
     * Xóa một sản phẩm khỏi giỏ
     */
<<<<<<< HEAD
    public function remove(Request $request, $id)
    {
        $cartItem = CartItem::findOrFail($id);

        // Kiểm tra ownership
        $user = Auth::guard('sanctum')->user();
        $ownerId = $user ? $user->id : 1;
        if ($cartItem->user_id != $ownerId) {
            return response()->json(['message' => 'Không có quyền xóa sản phẩm này'], 403);
        }

=======
    public function remove($id)
    {
        $cartItem = CartItem::findOrFail($id);

>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
        $cartItem->delete();

        return response()->json(['message' => 'Xóa sản phẩm thành công'], 200);
    }
    /**
     * Xóa toàn bộ giỏ hàng
     */
    public function clear(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        if ($user) {
            CartItem::where('user_id', $user->id)->delete();
        } else {
            CartItem::where('session_id', $request->session()->getId())
<<<<<<< HEAD
                ->whereNull('user_id')
                ->delete();
=======
                    ->whereNull('user_id')
                    ->delete();
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
        }

        return response()->json(['message' => 'Đã xóa toàn bộ giỏ hàng']);
    }

    /**
     * Tính tổng số lượng và giá trị giỏ hàng
     */
    public function total(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        $query = CartItem::query();

        if ($user) {
            $query->where('user_id', $user->id);
        } else {
            $query->where('session_id', $request->session()->getId())
<<<<<<< HEAD
                ->whereNull('user_id');
=======
                  ->whereNull('user_id');
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
        }

        $totalQuantity = $query->sum('quantity');
        $totalPrice = $query->get()->sum(function ($item) {
<<<<<<< HEAD
            $basePrice = $item->product->discount_price ?? $item->product->base_price;
            $extra = ($item->variant && $item->variant->price_extra > 0) ? $item->variant->price_extra : 0;
            return ($basePrice + $extra) * $item->quantity;
=======
            $price = $item->variant ? $item->variant->final_price : $item->product->base_price;
            return $price * $item->quantity;
>>>>>>> eacf7d2fbefbab66df6df9950ecc76f1cc018cb5
        });

        return response()->json([
            'total_quantity' => $totalQuantity,
            'total_price' => $totalPrice,
        ]);
    }
}
