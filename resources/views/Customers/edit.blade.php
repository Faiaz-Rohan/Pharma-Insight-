<x-app-layout>

    @include('layouts.sidebar')

    <style>
        .main-content {
            
            padding: 30px;
            background: #f8fafc;
            min-height: 100vh;
        }

        .card {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
            max-width: 1000px;
            margin: auto;
        }

        .card h2 {
            margin-bottom: 25px;
            color: #0f172a;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
        }

        .form-control {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 15px;
            outline: none;
        }

        .form-control:focus {
            border-color: #2563eb;
        }

        textarea.form-control {
            min-height: 120px;
            resize: none;
        }

        .full-width {
            grid-column: 1 / 3;
        }

        .button-group {
            margin-top: 25px;
            align-items: center
        }

        .btn-back {
            background: #64748b;
            color: #fff;
            padding: 12px 25px;
            border-radius: 10px;
            text-decoration: none;
            margin-right: 10px;
        }

        .btn-save {
            background: #2563eb;
            color: #fff;
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
        }

        @media(max-width:768px) {

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: 1;
            }

            .main-content {
                margin-left: 0;
            }

        }
    </style>

    <div class="main-content">

        <div class="card">

            <h2>

                <i class="bi bi-pencil-square"></i>

                Edit Customer

            </h2>

            <form action="{{ route('customers.update', $customer->id) }}" method="POST">

                @csrf

                @method('PUT')

                <div class="form-grid">

                    <div class="form-group">

                        <label>Customer Code</label>

                        <input type="text" name="customer_code" class="form-control"
                            value="{{ old('customer_code', $customer->customer_code) }}" readonly>

                    </div>

                    <div class="form-group">

                        <label>Customer Name</label>

                        <input type="text" name="customer_name" class="form-control"
                            value="{{ old('customer_name', $customer->customer_name) }}" required>

                    </div>

                    <div class="form-group">

                        <label>Customer Type</label>

                        <select name="customer_type" class="form-control" required>

                            <option value="Pharmacy" {{ old('customer_type', $customer->customer_type) == 'Pharmacy' ? 'selected' : '' }}>
                                Pharmacy
                            </option>

                            <option value="Hospital" {{ old('customer_type', $customer->customer_type) == 'Hospital' ? 'selected' : '' }}>
                                Hospital
                            </option>

                            <option value="Clinic" {{ old('customer_type', $customer->customer_type) == 'Clinic' ? 'selected' : '' }}>
                                Clinic
                            </option>

                            <option value="Distributor" {{ old('customer_type', $customer->customer_type) == 'Distributor' ? 'selected' : '' }}>
                                Distributor
                            </option>

                            <option value="Doctor Chamber" {{ old('customer_type', $customer->customer_type) == 'Doctor Chamber' ? 'selected' : '' }}>
                                Doctor Chamber
                            </option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label>Phone Number</label>

                        <input type="text" name="phone_number" class="form-control"
                            value="{{ old('phone_number', $customer->phone_number) }}" required>

                    </div>

                    <div class="form-group">

                        <label>Email</label>

                        <input type="email" name="email" class="form-control"
                            value="{{ old('email', $customer->email) }}">

                    </div>

                    <div class="form-group">

                        <label>City</label>

                        <input type="text" name="city" class="form-control" value="{{ old('city', $customer->city) }}">

                    </div>

                    <div class="form-group full-width">

                        <label>Address</label>

                        <textarea name="address" class="form-control">{{ old('address', $customer->address) }}</textarea>

                    </div>

                    <div class="form-group">

                        <label>Status</label>

                        <select name="status" class="form-control">

                            <option value="1" {{ old('status', $customer->status) == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ old('status', $customer->status) == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>
                </div>
        </div>

        <div class="button-group">

            <a href="{{ route('customers.index') }}" class="btn-back">

                <i class="bi bi-arrow-left"></i>

                Back

            </a>

            <button type="submit" class="btn-save">

                <i class="bi bi-check-circle"></i>

                Update Customer

            </button>

        </div>

        </form>

        @if ($errors->any())

                    <div style="
            margin-top:20px;
            padding:15px;
            background:#fee2e2;
            color:#b91c1c;
            border-radius:10px;
            ">

                        <b>Please fix the following errors:</b>

                        <ul style="margin-top:10px;">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

        @endif

    </div>

    </div>

</x-app-layout>