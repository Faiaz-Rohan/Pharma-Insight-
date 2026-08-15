<x-app-layout>

@include('layouts.sidebar')

<div style="

padding:30px;
background:#f8fafc;
min-height:100vh;
">

    <div style="
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,.08);
    ">

        <h2 style="
        font-size:28px;
        color:#0f172a;
        margin-bottom:20px;
        ">
            ✏️ Edit Medical Representative
        </h2>

        <form action="{{ route('medical-representatives.update', $medicalRepresentative->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div style="margin-bottom:15px;">
                <label>Employee Code</label>

                <input type="text"
                       name="employee_code"
                       value="{{ old('employee_code', $medicalRepresentative->employee_code) }}"
                       required
                       style="
                       width:100%;
                       padding:12px;
                       border:1px solid #cbd5e1;
                       border-radius:10px;
                       ">
            </div>

            <div style="margin-bottom:15px;">
                <label>Name</label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $medicalRepresentative->name) }}"
                       required
                       style="
                       width:100%;
                       padding:12px;
                       border:1px solid #cbd5e1;
                       border-radius:10px;
                       ">
            </div>

            <div style="margin-bottom:15px;">
                <label>Phone</label>

                <input type="text"
                       name="phone"
                       value="{{ old('phone', $medicalRepresentative->phone) }}"
                       required
                       style="
                       width:100%;
                       padding:12px;
                       border:1px solid #cbd5e1;
                       border-radius:10px;
                       ">
            </div>

            <div style="margin-bottom:15px;">
                <label>Email</label>

                <input type="email"
                       name="email"
                       value="{{ old('email', $medicalRepresentative->email) }}"
                       style="
                       width:100%;
                       padding:12px;
                       border:1px solid #cbd5e1;
                       border-radius:10px;
                       ">
            </div>

            <div style="margin-bottom:15px;">
                <label>Territory</label>

                <select name="territory_id"
                        required
                        style="
                        width:100%;
                        padding:12px;
                        border:1px solid #cbd5e1;
                        border-radius:10px;
                        ">

                    <option value="">
                        Select Territory
                    </option>

                    @foreach($territories as $territory)

                        <option value="{{ $territory->id }}"
                                {{ old('territory_id', $medicalRepresentative->territory_id) == $territory->id ? 'selected' : '' }}>
                            {{ $territory->territory_name }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div style="margin-bottom:15px;">
                <label>Target Amount</label>

                <input type="number"
                       name="target_amount"
                       value="{{ old('target_amount', $medicalRepresentative->target_amount) }}"
                       required
                       style="
                       width:100%;
                       padding:12px;
                       border:1px solid #cbd5e1;
                       border-radius:10px;
                       ">
            </div>

            <div style="margin-bottom:20px;">
                <label>Joining Date</label>

                <input type="date"
                       name="joining_date"
                       value="{{ old('joining_date', $medicalRepresentative->joining_date) }}"
                       required
                       style="
                       width:100%;
                       padding:12px;
                       border:1px solid #cbd5e1;
                       border-radius:10px;
                       ">
            </div>

            <button type="submit"
                    style="
                    background:#2563eb;
                    color:white;
                    border:none;
                    padding:12px 25px;
                    border-radius:10px;
                    cursor:pointer;
                    font-weight:600;
                    ">
                Update Medical Representative
            </button>

        </form>

    </div>

</div>

</x-app-layout>
