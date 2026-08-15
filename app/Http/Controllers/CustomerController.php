<?php

namespace App\Http\Controllers;
use App\Models\CustomerType;
use App\Models\customer;
use Illuminate\Http\Request;
use App\Traits\HasPagination;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
  
use HasPagination;
    public function index(Request $request)
    {
      $customers = Customer::with('customerType');

    if ($request->search) {

        $customers->where(function ($query) use ($request) {

            $query->where('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('customer_code', 'like', '%' . $request->search . '%')
                  ->orWhere('phone_number', 'like', '%' . $request->search . '%');

        });

    }

     $customers = $this->paginateData(
        
         $customers->latest(),
         $request
     );

    
    

    

    return view('customers.index',compact('customers'));
    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      $customercode = 'CUS-'.str_pad(Customer::count()+1,4,'0',STR_PAD_LEFT);

$customerTypes = CustomerType::where('active',1)->get();

return view(
    'customers.create',
    compact(
        'customercode',
        'customerTypes'
    )
);

    }
    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'customer_code' => [
            'required',
            'max:50',
            'unique:customers,customer_code',
        ],

        'customer_name' => [
            'required',
            'string',
            'max:255',
        ],

        'customer_type_id' => [
            'required',
            'exists:customer_type,customer_type_id',
        ],

        'phone_number' => [
            'required',
            'string',
            'max:20',
        ],

        'email' => [
            'nullable',
            'email',
            'max:255',
        ],

        'city' => [
            'nullable',
            'string',
            'max:255',
        ],

        'address' => [
            'nullable',
            'string',
        ],

        'status' => [
            'required',
            'boolean',
        ],
    ]);

    Customer::create($validated);

    return redirect()
        ->route('customers.index')
        ->with('success', 'Customer added successfully.');
}

    /**
     * Display the specified resource.
     */
    public function show(customer $customer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(customer $customer)
    {
        return view(
            'customers.edit',
            compact('customer')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, customer $customer)
    {
        $request->validate([
            'customer_code'=> 'required|unique:customers,customer_code,'.$customer->id,
            'customer_name' =>'required|max:255',
            'customer_type'=>'required',
            'phone_number'=>'required|max:20',
            'email'=>'nullable|email',
            'city'=>'nullable|max:255',
            'address'=>'nullable',
            'status'=>'required'
            ]

        );
        $customer->update([
            'customer_code'=>$request->customer_code,
            'customer_name'=>$request->customer_name,
            'customer_type'=> $request->customer_type,
            'phone_number'=>$request->phone_number,
            'email'=>$request->eamil,
             'city'=>$request->city,
             'address'=>$request->address,
             'status'=>$request->status
        ]

        );
        return redirect()
        ->route('customers.index')
        ->with('success','Customer Updated Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(customer $customer)
    {
        //
    }
   

}
