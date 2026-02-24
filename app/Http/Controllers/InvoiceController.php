<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Mpdf\Mpdf;

class InvoiceController extends Controller
{

    public function index(Request $request)
    {

        $user = $request->user();
        $query = Invoice::with('createdUser');

        if ($user->role === 'User') {
            $query->where('created_by', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $perPage = $request->input('per_page', 10); // default 10
        $invoices = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $invoices,
            'message' => 'Invoice list'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_name' => 'required|string|max:150',
            'customer_email' => 'required|email',
            'invoice_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:Paid,Unpaid'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $invoice = Invoice::create([
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'invoice_date' => $request->invoice_date,
            'total_amount' => $request->total_amount,
            'status' => $request->status,
            'created_by' => $request->user()->id
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $invoice,
            'message' => 'Invoice created successfully'
        ], 201);
    }

    public function show(Request $request, int $id)
    {
        $invoice = Invoice::with('createdUser')->findOrFail($id);
        if (!$invoice) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invoice not found'
            ], 404);
        }

        $user = $request->user();

        if ($user->role === 'User' && $invoice->created_by !== $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized access for this invoice'
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'data' => $invoice,
            'message' => 'Invoice details'
        ]);
    }

    public function update(Request $request, int $id)
    {
        $invoice = Invoice::findOrFail($id);
        if (!$invoice) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invoice not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'customer_name' => 'sometimes|string|max:150',
            'customer_email' => 'sometimes|email',
            'invoice_date' => 'sometimes|date',
            'total_amount' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:Paid,Unpaid'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $invoice->update($validator->validated());

        return response()->json([
            'status' => 'success',
            'data' => $invoice,
            'message' => 'Invoice updated successfully'
        ]);
    }

    public function destroy(int $id)
    {
        $invoice = Invoice::findOrFail($id);
        if (!$invoice) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invoice not found'
            ], 404);
        }
        $invoice->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Invoice deleted successfully'
        ]);
    }

    public function download(Request $request, int $id)
    {
        $invoice = Invoice::findOrFail($id);
        if (!$invoice) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invoice not found'
            ], 404);
        }
        $user = $request->user();

        if ($user->role === 'User' && $invoice->created_by !== $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized access for this invoice'
            ], 403);
        }

        $mpdf = new Mpdf();

        $html = view('invoice_pdf', compact('invoice'))->render();

        $mpdf->WriteHTML($html);

        return response($mpdf->Output('', 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="invoice_' . $invoice->id . '.pdf"');
    }
}
