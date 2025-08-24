<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Medicine;
use App\Models\MedicineDetail;
use App\Models\MedicineBenefit;
use Yajra\DataTables\Facades\DataTables;
class MedicineController extends Controller
{
    //


    public function index()
    {
        return view('admin.medicines.index');
    }

        public function data()
    {
        $data = Medicine::query();

        return DataTables::of($data)
            ->addColumn('image', function ($row) {
                return asset('storage/' . $row->image);
            })
            ->addColumn('action', function ($row) {
                return '<a href="' . route('admin.medicines.edit', $row->id) . '" class="btn btn-sm btn-primary">Edit</a>';
            })
            ->rawColumns(['image', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('admin.medicines.create');
    }



    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'company' => 'required|string',
            'price' => 'required|numeric',
            'mrp' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'composition' => 'required|string',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('medicines', 'public');
        }

        $details = MedicineDetail::create([
            'dosage' => $request->dosage,
            'composition' => $request->composition,
            'manufacturer' => $request->manufacturer,
            'expiry' => $request->expiry,
            'storage' => $request->storage,
            'prescription' => $request->prescription ?? false,
            'side_effects' => $request->side_effects,
        ]);
        $medicine = Medicine::create([
            'name' => $request->name,
            'company' => $request->company,
            'price' => $request->price,
            'mrp' => $request->mrp,
            'image' => $imagePath,
            'description' => $request->description,
            'category' => $request->category,
            'discount' => $request->discount,
            'rating' => $request->rating,
            'type' => $request->type,
            'details_id' => $details->id,
        ]);

        if ($request->has('benefits')) {
            foreach ($request->benefits as $benefit) {
                if (!empty($benefit)) {
                    MedicineBenefit::create([
                        'medicine_id' => $medicine->id,
                        'benefit' => $benefit,
                    ]);
                }
            }
        }

        return redirect()->route('admin.medicines.index')->with('success', 'Medicine added successfully!');
    }

}
