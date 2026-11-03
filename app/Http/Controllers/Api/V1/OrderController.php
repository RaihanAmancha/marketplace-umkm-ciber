<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends Controller
{
    public function __construct(private readonly OrderRepositoryInterface $orders) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return OrderResource::collection(
            $this->orders->paginateForUser(
                userId: $request->user()->id,
                status: OrderStatus::tryFrom($request->string('status')->toString()),
                perPage: min(50, max(1, $request->integer('per_page', 10))),
            )
        );
    }

    public function show(Request $request, Order $order): OrderResource
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        $order->load(['items', 'invoice']);

        return new OrderResource($order);
    }
}
