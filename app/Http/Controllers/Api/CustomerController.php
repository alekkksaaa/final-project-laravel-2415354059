<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 0);
        if ($perPage > 0) {
            $data = Customer::paginate($perPage);
        } else {
            $data = Customer::all();
        }

        return response()->json($data, 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|string|unique:customers,customer_id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'status' => 'sometimes|boolean',
        ]);

        $customer = Customer::create($validated);

        return response()->json($customer, 201);
    }

    public function show($id): JsonResponse
    {
        $customer = Customer::find($id);
        if (! $customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        return response()->json($customer, 200);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $customer = Customer::find($id);
        if (! $customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        $validated = $request->validate([
            'customer_id' => 'required|string|unique:customers,customer_id,' . $customer->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'status' => 'sometimes|boolean',
        ]);

        $customer->fill($validated);
        $customer->save();

        return response()->json($customer, 200);
    }

    public function destroy($id): JsonResponse
    {
        $customer = Customer::find($id);
        if (! $customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        $customer->delete();

        return response()->json(null, 204);
    }
}