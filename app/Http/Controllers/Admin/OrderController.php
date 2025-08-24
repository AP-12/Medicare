<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\OrderDistributorAssignment;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
        public function index()
    {
        return view('admin.orders.index');
    }

public function data()
{
    $orders = Order::with(['user', 'items.medicine', 'address', 'distributor', 'assignedDistributor.distributor'])
                   ->select('orders.*');

    return DataTables::of($orders)
        ->addColumn('order_display', function ($o) {
            return "<strong>#ORD-" . str_pad($o->id, 5, '0', STR_PAD_LEFT) . "</strong>";
        })
        ->addColumn('customer_name', fn($o) => optional($o->user)->name)
        ->addColumn('address', fn($o) => optional($o->address)->address_line_1)
        ->addColumn('total_quantity', fn($o) => $o->items->sum('quantity'))
        ->addColumn('total_price', fn($o) => $o->items->sum('subtotal'))
       ->addColumn('payment_method', fn($o) => $o->payment_method)
            ->filterColumn('payment_method', function ($query, $keyword) {
                $query->where('payment_method', 'like', "%{$keyword}%");
            })
        ->addColumn('status', fn($o) => $o->status)
        ->addColumn('status_color', function ($o) {
            return match($o->status) {
                'pending' => 'warning',
                'in_progress' => 'info',
                'out_for_delivery' => 'primary',
                'completed' => 'success',
                'cancelled' => 'danger',
                default => 'secondary',
            };
        })
        ->filterColumn('status', function ($query, $keyword) {
            // Allow both "in progress" and "in_progress" to match
            $formattedKeyword = str_replace(' ', '_', strtolower($keyword));
            $query->where('status', 'like', "%{$formattedKeyword}%");
        })

        ->addColumn('distributor_options', function ($o) {
            if ($o->assignedDistributor && $o->assignedDistributor->distributor) {
                return $o->assignedDistributor->distributor->name ?? 'N/A';
            } else {
                $distributors = User::whereHas('roles', function ($q) {
                    $q->where('role_id', 2);
                })->get();

                $html = '<option value="">-- Select --</option>';
                foreach ($distributors as $d) {
                    $html .= "<option value='{$d->id}'>{$d->name}</option>";
                }

                return $html;
            }
        })
        ->addColumn('action', function ($row) {
            $deleteUrl = route('admin.orders.destroy', $row->id);
            return '
                <div class="d-flex gap-2">
                    <form action="' . $deleteUrl . '" method="POST" class="d-inline">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm(\'Are you sure?\')">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            ';
        })
        ->addColumn('medicine_details', function ($o) {
            return $o->items->map(function ($item) {
                return $item->medicine->name . ' (Qty: ' . $item->quantity . ')';
            })->implode("\n");
        })
        ->addColumn('medicine_names', function ($o) {
            $count = $o->items->count();
            return '<a href="#" class="text-success view-medicines" data-medicines="' . htmlspecialchars($o->medicine_details) . '">
                <i class="fas fa-eye me-1"></i>View (' . $count . ')
            </a>';
        })

        // ✅ FIX: Add filterColumn to enable searching on related fields
        ->filterColumn('customer_name', function ($query, $keyword) {
            $query->whereHas('user', function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%");
            });
        })
        ->filterColumn('address', function ($query, $keyword) {
            $query->whereHas('address', function ($q) use ($keyword) {
                $q->where('address_line_1', 'like', "%{$keyword}%");
            });
        })

        ->rawColumns(['order_display', 'distributor_options', 'action', 'medicine_names', 'medicine_details'])
        ->make(true);
}
    
        public function assignDistributor(Request $request, $orderId)
    {
        $request->validate([
            'distributor_id' => 'required|exists:users,id',
        ]);

        // Save or update the assignment
        $assignment = OrderDistributorAssignment::updateOrCreate(
            ['order_id' => $orderId],
            [
                'distributor_id' => $request->distributor_id,
                'assigned_by' => null,
            ]
        );

        return response()->json(['message' => 'Distributor assigned successfully.']);
    }
      public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
    }



}
