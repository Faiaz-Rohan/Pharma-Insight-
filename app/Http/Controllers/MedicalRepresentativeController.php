<?php

namespace App\Http\Controllers;
use App\Traits\HasPagination;
use Illuminate\Http\Request;
use App\Models\MedicalRepresentative;
use App\Models\Territory;

class MedicalRepresentativeController extends Controller
{
    use HasPagination;
    public function index(Request $request)
    {
        $mrs = MedicalRepresentative::query();

        if($request->search)
        {
            $mrs->where('name','like','%'.$request->search.'%')
                ->orWhere('employee_code','like','%'.$request->search.'%')
                ->orWhere('phone','like','%'.$request->search.'%');
        }

        $mrs =$this->paginateData(
              $mrs-> latest(),
              $request
        );

        return view(
            'medical_representatives.index',
            compact('mrs')
        );
    }

    public function create()
    {
        $territories = Territory::all();

        return view(
            'medical_representatives.create',
            compact('territories')
        );
    }

    public function store(Request $request)
    {
        MedicalRepresentative::create([

            'territory_id'  => $request->territory_id,
            'employee_code' => $request->employee_code,
            'name'          => $request->name,
            'phone'         => $request->phone,
            'email'         => $request->email,
            'target_amount' => $request->target_amount,
            'joining_date'  => $request->joining_date,
            'status'        => 1,

        ]);

        return redirect()
            ->route('medical-representatives.index');
    }

    public function edit(MedicalRepresentative $medicalRepresentative)
    {
        $territories = Territory::all();

        return view(
            'medical_representatives.edit',
            compact(
                'medicalRepresentative',
                'territories'
            )
        );
    }

    public function update(
        Request $request,
        MedicalRepresentative $medicalRepresentative
    )
    {
        $medicalRepresentative->update([

            'territory_id'  => $request->territory_id,
            'employee_code' => $request->employee_code,
            'name'          => $request->name,
            'phone'         => $request->phone,
            'email'         => $request->email,
            'target_amount' => $request->target_amount,
            'joining_date'  => $request->joining_date,

        ]);

        return redirect()
            ->route('medical-representatives.index');
    }

    public function destroy(
        MedicalRepresentative $medicalRepresentative
    )
    {
        $medicalRepresentative->delete();

        return redirect()
            ->route('medical-representatives.index');
    }
}
