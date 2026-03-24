<?php

namespace App\Http\Controllers;

use App\Actions\Customers\ArchiveCustomerAction;
use App\Actions\Customers\CreateCustomerAction;
use App\Actions\Customers\UpdateCustomerAction;
use App\Http\Requests\ImportCustomersRequest;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use App\Support\Customers\CustomerImportService;
use App\Support\Customers\CustomerLimitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request, CustomerLimitService $limits): View
    {
        $business = $request->user()->business;
        $filter = $request->string('filter', 'all')->toString();
        $search = $request->string('search')->toString();

        $customers = $business->customers()
            ->search($search)
            ->filter($filter)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', [
            'business' => $business,
            'customers' => $customers,
            'search' => $search,
            'filter' => $filter,
            'usage' => $limits->used($business),
            'limit' => $limits->limit($business),
        ]);
    }

    public function create(Request $request): View
    {
        return view('customers.create', [
            'business' => $request->user()->business,
        ]);
    }

    public function store(StoreCustomerRequest $request, CreateCustomerAction $action): RedirectResponse
    {
        $action->handle($request->user()->business, $request->validated());

        return redirect()->route('customers.index')->with('status', 'customer-created');
    }

    public function edit(Request $request, Customer $customer): View
    {
        $this->authorizeOwnership($request, $customer);

        return view('customers.edit', [
            'business' => $request->user()->business,
            'customer' => $customer,
        ]);
    }

    public function update(UpdateCustomerRequest $request, Customer $customer, UpdateCustomerAction $action): RedirectResponse
    {
        $this->authorizeOwnership($request, $customer);

        $action->handle($customer, $request->validated());

        return redirect()->route('customers.index')->with('status', 'customer-updated');
    }

    public function destroy(Request $request, Customer $customer, ArchiveCustomerAction $action): RedirectResponse
    {
        $this->authorizeOwnership($request, $customer);

        $action->handle($customer);

        return redirect()->route('customers.index')->with('status', 'customer-archived');
    }

    public function importForm(Request $request): View
    {
        return view('customers.import', [
            'business' => $request->user()->business,
            'summary' => session('importSummary'),
        ]);
    }

    public function import(ImportCustomersRequest $request, CustomerImportService $importer): RedirectResponse
    {
        $summary = $importer->import($request->user()->business, $request->file('csv'));

        return redirect()->route('customers.import.form')->with('importSummary', $summary->toArray());
    }

    protected function authorizeOwnership(Request $request, Customer $customer): void
    {
        abort_unless($customer->business_id === $request->user()->business->id, 403);
    }
}
