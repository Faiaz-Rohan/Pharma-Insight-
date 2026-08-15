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
            color: #334155;
            font-weight: 600;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            outline: none;
        }

        .form-control:focus {

            border-color: #2563eb;

        }

        .full-width {

            grid-column: 1 / 3;

        }

        .button-group {

            margin-top: 30px;

        }

        .btn-back {

            background: #64748b;

            color: white;

            padding: 12px 24px;

            text-decoration: none;

            border-radius: 10px;

            margin-right: 10px;

        }

        .btn-save {

            background: #2563eb;

            color: white;

            border: none;

            padding: 12px 24px;

            border-radius: 10px;

            cursor: pointer;

        }
    </style>

    <div class="main-content">

        <div class="card">

            <h2>

                <i class="bi bi-person-plus-fill"></i>

                Add New Customer

            </h2>

            <form action="{{ route('customers.store') }}" method="POST">

                @csrf
                <div class="form-grid">

                    <div class="form-group">

                        <label for="customer_code">Customer Code</label>
                        <input type="text" name="customer_code" class="form-control" value="{{ $customercode }}"
                            readonly>

                    </div>

                    <div class="form-group">

                        <label>

                            Customer Name

                        </label>

                        <input type="text" name="customer_name" class="form-control" placeholder="Enter Customer Name"
                            required>

                    </div>

                    <div class="form-group">

                        <label>

                            Customer Type

                        </label>
                        <select name="customer_type_id" class="form-control" required>

                            <option value="">
                                Select Customer Type
                            </option>

                            @foreach($customerTypes as $type)
                                <option value="{{ $type->customer_type_id }}">

                                   {{ $type->customer_type_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="form-group">

                        <label>

                            Phone Number

                        </label>

                        <input type="text" name="phone_number" class="form-control" placeholder="01XXXXXXXXX" required>

                    </div>

                    <div class="form-group">

                        <label>

                            Email

                        </label>

                        <input type="email" name="email" class="form-control" placeholder="customer@email.com">

                    </div>

                    <div class="form-group">

                        <label>

                            City

                        </label>

                        <input type="text" name="city" class="form-control" placeholder="Dhaka">

                    </div>
                    <div class="form-group full-width">

                        <label>

                            Address

                        </label>

                        <textarea name="address" class="form-control" rows="4"
                            placeholder="Enter Full Address"></textarea>

                    </div>

                    <div class="form-group">

                        <label>

                            Status

                        </label>

                        <select name="status" class="form-control">

                            <option value="1">

                                Active

                            </option>

                            <option value="0">

                                Inactive

                            </option>

                        </select>

                    </div>

                </div>
                <div class="button-group">

                    <a href="{{ route('customers.index') }}" class="btn-back">

                        <i class="bi bi-arrow-left"></i>

                        Back

                    </a>

                    <button type="submit" class="btn-save">

                        <i class="bi bi-floppy-fill"></i>

                        Save Customer

                    </button>

                </div>

            </form>

        </div>

    </div>


</x-app-layout>