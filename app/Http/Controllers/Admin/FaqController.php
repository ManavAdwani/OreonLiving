<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Product;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $query = Faq::with('product');

        if ($request->filled('product_id')) {
            if ($request->query('product_id') === 'general') {
                $query->whereNull('product_id');
            } else {
                $query->where('product_id', $request->query('product_id'));
            }
        }

        $faqs = $query->orderBy('product_id')->orderBy('sort_order')->paginate(20)->withQueryString();
        $products = Product::orderBy('name')->get(['id', 'name']);

        return view('admin.faqs.index', compact('faqs', 'products'));
    }

    public function create(): View
    {
        $products = Product::orderBy('name')->get(['id', 'name']);

        return view('admin.faqs.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'category' => 'required|string|max:100',
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'sort_order' => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        $faq = Faq::create([
            'product_id' => $validated['product_id'] ?: null,
            'category' => $validated['category'],
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'status' => $request->boolean('status', true),
        ]);

        AuditLogService::log(
            action: 'faq_created',
            entityType: 'Faq',
            entityId: $faq->id,
            entityName: $faq->question,
            description: "Created FAQ: {$faq->question}"
        );

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ created.');
    }

    public function edit(Faq $faq): View
    {
        $products = Product::orderBy('name')->get(['id', 'name']);

        return view('admin.faqs.edit', compact('faq', 'products'));
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'category' => 'required|string|max:100',
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'sort_order' => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        $faq->update([
            'product_id' => $validated['product_id'] ?: null,
            'category' => $validated['category'],
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'status' => $request->boolean('status'),
        ]);

        AuditLogService::log(
            action: 'faq_updated',
            entityType: 'Faq',
            entityId: $faq->id,
            entityName: $faq->question,
            description: "Updated FAQ: {$faq->question}"
        );

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ deleted.');
    }
}
