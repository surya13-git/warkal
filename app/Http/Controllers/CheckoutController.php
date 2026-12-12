<?php

namespace App\Http\Controllers;

use App\Enums\OrderType;
use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use App\Services\StoreStatusService;
use App\Support\Rupiah;
use App\Support\StoreProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    private const WHATSAPP_MISSING_MESSAGE = 'Checkout WhatsApp belum tersedia karena nomor WhatsApp kedai belum diatur. Silakan hubungi kedai lewat halaman info.';

    public function __construct(
        private readonly CartService $cart,
        private readonly StoreStatusService $storeStatus,
        private readonly StoreProfile $profile,
    ) {}

    public function create(): View|RedirectResponse
    {
        if (! $this->storeStatus->current()->isOpen()) {
            return redirect()->route('cart.index')
                ->with('error', StoreStatusService::CLOSED_ORDER_MESSAGE);
        }

        if (blank($this->profile->whatsapp)) {
            return redirect()->route('info')
                ->with('error', self::WHATSAPP_MISSING_MESSAGE);
        }

        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $subtotal = (int) $items->sum('line_total');
        $deliveryFee = $this->cart->deliveryFee();

        return view('pages.checkout.create', [
            'items' => $items,
            'subtotal' => $subtotal,
            'deliveryFee' => $deliveryFee,
            'deliveryTotal' => $subtotal + $deliveryFee,
            'pickupTotal' => $subtotal,
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        if (! $this->storeStatus->current()->isOpen()) {
            return back(fallback: route('cart.index'))
                ->with('error', StoreStatusService::CLOSED_ORDER_MESSAGE);
        }

        if (blank($this->profile->whatsapp)) {
            return redirect()->route('info')
                ->with('error', self::WHATSAPP_MISSING_MESSAGE);
        }

        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $data = $request->validated();
        $orderType = OrderType::from($data['order_type']);
        $subtotal = (int) $items->sum('line_total');
        $deliveryFee = $orderType->requiresAddress() ? $this->cart->deliveryFee() : 0;
        $total = $subtotal + $deliveryFee;

        $orderItems = $items
            ->map(fn (array $item): array => [
                'name' => $item['menu']->name,
                'quantity' => $item['quantity'],
                'price' => (int) round((float) $item['menu']->price),
                'line_total' => $item['line_total'],
            ])
            ->values()
            ->all();

        $message = $this->whatsappMessage(
            orderType: $orderType,
            items: $orderItems,
            subtotal: $subtotal,
            deliveryFee: $deliveryFee,
            total: $total,
            customerName: $data['customer_name'],
            customerPhone: $data['customer_phone'] ?? null,
            address: $data['address'] ?? null,
            notes: $data['notes'] ?? null,
        );

        session()->put('checkout.last_order', [
            'items' => $orderItems,
            'subtotal' => $subtotal,
            'delivery_fee' => $deliveryFee,
            'total' => $total,
            'order_type' => $orderType->value,
            'order_type_label' => $orderType->label(),
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'] ?? null,
            'address' => $orderType->requiresAddress() ? ($data['address'] ?? null) : null,
            'notes' => $data['notes'] ?? null,
            'message' => $message,
            'whatsapp_url' => $this->profile->whatsappUrl($message),
        ]);

        $this->cart->clear();

        return redirect()->route('checkout.success');
    }

    public function success(): View|RedirectResponse
    {
        $order = session('checkout.last_order');

        if (! is_array($order) || blank($order['whatsapp_url'] ?? null)) {
            return redirect()->route('cart.index')
                ->with('error', 'Belum ada pesanan untuk ditampilkan.');
        }

        return view('pages.checkout.success', ['order' => $order]);
    }

    /**
     * @param  array<int, array{name: string, quantity: int, price: int, line_total: int}>  $items
     */
    private function whatsappMessage(
        OrderType $orderType,
        array $items,
        int $subtotal,
        int $deliveryFee,
        int $total,
        string $customerName,
        ?string $customerPhone,
        ?string $address,
        ?string $notes,
    ): string {
        $lines = ["Halo {$this->profile->name}, saya mau pesan:", ''];

        foreach ($items as $index => $item) {
            $lines[] = sprintf(
                '%d. %s x%d — %s',
                $index + 1,
                $item['name'],
                $item['quantity'],
                Rupiah::format($item['line_total']),
            );
        }

        $lines[] = '';
        $lines[] = 'Subtotal: '.Rupiah::format($subtotal);

        if ($orderType->requiresAddress()) {
            $lines[] = 'Ongkir: '.Rupiah::deliveryFee($deliveryFee);
        }

        $lines[] = 'Total: '.Rupiah::format($total);
        $lines[] = 'Pembayaran: '.$orderType->paymentLabel();
        $lines[] = '';
        $lines[] = 'Tipe pesanan: '.$orderType->label();
        $lines[] = 'Nama: '.$customerName;

        if (filled($customerPhone)) {
            $lines[] = 'WhatsApp: '.$customerPhone;
        }

        if ($orderType->requiresAddress() && filled($address)) {
            $lines[] = 'Alamat: '.$address;
        }

        if (filled($notes)) {
            $lines[] = 'Catatan: '.$notes;
        }

        return implode("\n", $lines);
    }
}
