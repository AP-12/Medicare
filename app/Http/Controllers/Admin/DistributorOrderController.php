<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Order;
use App\Models\OrderDistributorAssignment;

class DistributorOrderController extends Controller
{
    

    public function index()
    {
        return view('admin.distributors.orders.index'); // We'll create this view
    }
    public function distributorOrdersData()
    {
        $distributorId = 1; // Or keep static if needed

        $orders = Order::whereHas('assignedDistributor', function($q) use ($distributorId) {
                $q->where('distributor_id', $distributorId);
            })
            ->with(['items.medicine', 'address', 'assignedDistributor'])
            ->select('orders.*');

        return DataTables::of($orders)
            ->addColumn('order_display', fn($o) => "<strong>#ORD-" . str_pad($o->id, 5, '0', STR_PAD_LEFT) . "</strong>")
            ->addColumn('address', fn($o) => optional($o->address)->address_line_1 ?? 'No Address')
            ->addColumn('medicine_names', function ($o) {
                return $o->items->map(fn($item) => $item->medicine->name ?? 'Unknown')->implode(', ');
            })
            ->addColumn('total_quantity', fn($o) => $o->items->sum('quantity'))
            ->addColumn('total_price', fn($o) => '₹' . number_format($o->items->sum('subtotal'), 2))
            
            // ✅ Use status from assignment table instead of order table
            ->addColumn('status', function ($o) {
                return ucfirst(str_replace('_', ' ', $o->status ?? $o->status));
            })

            ->addColumn('action', function ($o) {
                $btns = '';
                $status = $o->assignedDistributor->status ?? $o->status;

                if ($status == 'pending') {
                    $btns .= '<button class="btn btn-success btn-sm accept-order" data-id="'.$o->id.'">Accept</button> ';
                    $btns .= '<button class="btn btn-danger btn-sm reject-order" data-id="'.$o->id.'">Reject</button>';
                } elseif ($status == 'in_progress') {
                    $btns .= '<button class="btn btn-primary btn-sm mark-delivery" data-id="'.$o->id.'">Mark as Out for Delivery</button>';
                } elseif ($status == 'out_for_delivery') {
                    $btns .= '<span class="badge bg-info">On the way</span>';
                } else {
                    $btns .= '<span class="badge bg-secondary">Completed/Cancelled</span>';
                }

                return $btns;
            })

            ->rawColumns(['order_display', 'medicine_names', 'action'])
            ->make(true);
    }



        public function acceptOrder($id)
        {
            $distributorId = 1;

            // Find the assignment for this order and distributor
            $assignment = OrderDistributorAssignment::where('order_id', $id)
                ->where('distributor_id', $distributorId)
                ->first();

            if (!$assignment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized action. This order is not assigned to you.'
                ], 403);
            }

            // Update order status
            $order = Order::findOrFail($id);
            $order->status = 'in_progress';
            $order->save();

            return response()->json([
                'success' => true,
                'message' => 'Order accepted successfully.'
            ]);
        }


    public function markOutForDelivery($id)
    {
        $order = Order::findOrFail($id);

        if ($order->assignedDistributor && $order->assignedDistributor->distributor_id == auth()->id()) {
            $order->status = 'out_for_delivery';
            $order->save();

            return response()->json(['success' => true, 'message' => 'Order marked as Out for Delivery.']);
        }

        return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
    }

    public function rejectOrder($id)
    {
        $order = Order::findOrFail($id);

        if ($order->assignedDistributor && $order->assignedDistributor->distributor_id == auth()->id()) {
            $order->status = 'cancelled';
            $order->save();

            return response()->json(['success' => true, 'message' => 'Order rejected successfully.']);
        }

        return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
    }

}
