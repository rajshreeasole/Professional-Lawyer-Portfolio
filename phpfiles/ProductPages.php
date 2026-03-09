@extends('layouts.app1')
@section('style')
    <script src="https://use.fontawesome.com/d5c7b56460.js"></script>

    <style>
        /* Container styles */
        .container {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        @media (min-width: 640px) {
            .container-sm {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }

        @media (min-width: 1024px) {
            .container-lg {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }

        /* Flexbox styles */

        .items-center {
            align-items: center;
        }

        .justify-between {
            justify-content: space-between;
        }

        .mt-4 {
            margin-top: 1rem;
        }

        /* Text styles */
        .text-2xl {
            font-size: 1.5rem;
            font-weight: 600;
            color: #4a5568;
            /* Tailwind's gray-700 */
        }

        .dark-text-gray-200 {
            color: #e2e8f0;
            /* Tailwind's gray-200 */
        }

        /* Button styles */
        .d-flex {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1rem;
            /* Adjust margin as needed */
        }

        /* Heading styles */
        .heading {
            font-size: 2rem;
            /* Equivalent to text-2xl */
            color: black;
            /* Equivalent to dark:text-gray-200 */
        }

        /* Button styles */
        .btn {
            padding: 0.5rem 1rem;
            /* Adjust padding as needed */
            font-size: 0.875rem;
            /* Equivalent to text-sm */
            font-weight: 500;
            /* Equivalent to font-medium */
            color: #ffffff;
            /* White text */
            background-color: #6b21a8;
            /* Equivalent to bg-purple-600 */
            border: none;
            /* Equivalent to border border-transparent */
            border-radius: 0.375rem;
            /* Equivalent to rounded-lg */
            transition: background-color 0.15s;
            /* Equivalent to transition-colors duration-150 */
            outline: none;
            /* Equivalent to focus:outline-none */
        }

        .btn:hover {
            background-color: #581c87;
            /* Equivalent to hover:bg-purple-700 */
        }

        .btn:active {
            background-color: #6b21a8;
            /* Equivalent to active:bg-purple-600 */
        }

        .btn:focus {
            box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.5);
            /* Equivalent to focus:shadow-outline-purple */
        }


        /* Modal */
        .custom-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .custom-modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 600px;
            position: relative;
            top: 50px;
        }

        .custom-modal-title {
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        .custom-close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .custom-close-btn:hover {
            color: #ff0000;
        }

        .custom-icon {
            width: 24px;
            height: 24px;
        }

        .custom-error {
            color: red;
        }

        .custom-flex-gap {
            display: flex;
            gap: 60px;
        }

        .custom-margin-top {
            margin-top: 20px;
        }

        .custom-overflow-x {
            overflow-x: auto;
        }

        .custom-flex-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 0 85px;
            /* gap: 55px; */
            width: 100%;
        }

        .custom-flex-item {
            flex: 0 0 21%;
            text-align: center;
            gap: 20px;
        }

        .custom-button-container {
            text-align: center;
            margin-top: 20px;
        }

        .custom-label span {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .custom-form-input,
        .custom-input-border {
            width: 115%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            transition: border-color 0.3s ease;
        }

        .custom-form-input1,
        .custom-input-border {
            width: 160%;
            height: 45px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            transition: border-color 0.3s ease;
        }


        .custom-form-input:focus,
        .custom-input-border:focus {
            border-color: #1572e8;
            background-color: rgba(255, 165, 0, 0.2);
            outline: none;
        }

        .custom-form-input1:focus,
        .custom-input-border:focus {
            border-color: orange;
            background-color: rgba(255, 165, 0, 0.2);
            outline: none;
        }

        .custom-btn {
            background-color: #6861ce;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .custom-btn:hover {
            background-color: #5853a7;
        }

        .custom-subtitle {
            font-size: 1.1em;
            margin-bottom: 10px;
            font-weight: bold;
        }

        /* Table styles */
        .table-container {
            width: 100%;
            overflow-x: auto;
            padding: 1.5rem;
            background-color: #ffffff;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 0.875rem;
            text-align: center;

        }

        .table thead {
            background-color: #f1f5f9;
            /* Tailwind's gray-50 */
            color: #4a5568;
            /* Tailwind's gray-700 */
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .table tbody tr {
            border-top: 1px solid #e2e8f0;
            /* Tailwind's gray-800 */
        }


        td.details-control:before {
            font-family: 'FontAwesome';
            content: '\f105';
            display: block;
            text-align: center;
            font-size: 20px;
        }

        tr.shown td.details-control:before {
            font-family: 'FontAwesome';
            content: '\f107';
            display: block;
            text-align: center;
            font-size: 20px;
        }

        /* Table styles */
        table {
            width: 100% !important;
        }

        /* Padding for table length control */
        #myTable_length {
            padding-left: 20px !important;
        }

        /* Align text to center for odd and even rows */
        .odd,
        .even {
            text-align: center !important;
        }

        /* Responsive styles for date range form */
        @media (max-width: 768px) {
            #dateRangeForm {
                display: flex;
                flex-direction: column;
            }

            .custom-form-input1 {
                width: 130px;
            }

            #dateRangeForm label {
                margin-bottom: 0.5rem;
            }

            #dateRangeForm input {
                margin-bottom: 1rem;
            }
        }
    </style>
@endsection
@section('content')
    <div class="container container-sm container-lg">
        <div class="d-flex justify-content-between align-items-center mx-2">
            <h2 class="heading">Products</h2>
            <button id="openModalBtn" class="btn btn-primary"
                style="background-color: #6861ce; color: white; padding:15px;">Add
                Product</button>
        </div>
        @include('sweetalert::alert')
        <div id="addProductModal" class="custom-modal">
            <div class="custom-modal-content">
                <button id="closeModalBtn" class="custom-close-btn">
                    <svg class="custom-icon" viewBox="0 0 24 24">
                        <path
                            d="M6.293 7.707a1 1 0 011.414 0L12 10.586l4.293-4.293a1 1 0 111.414 1.414L13.414 12l4.293 4.293a1 1 0 01-1.414 1.414L12 13.414l-4.293 4.293a1 1 0 01-1.414-1.414L10.586 12 6.293 7.707z">
                        </path>
                    </svg>
                </button>
                <h1 class="custom-modal-title">Add Product</h1>
                <form method="post" action="{{ route('products.store') }}" enctype="multipart/form-data" id="productForm">
                    @csrf
                    <div class="custom-flex-gap">
                        <div class="custom-form-group">
                            <label class="custom-label">
                                <span>Product Name</span>
                                <input id="name" name="name" type="text" class="custom-form-input" required>
                            </label>
                            @error('name')
                                <span class="custom-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="custom-form-group">
                            <label class="custom-label">
                                <span>Amount</span>
                                <input id="amount" name="amount" type="number" class="custom-form-input" required>
                            </label>
                            @error('amount')
                                <span class="custom-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="custom-flex-gap custom-margin-top">
                        <div class="custom-form-group">
                            <label class="custom-label">
                                <span>Product Image</span>
                                <input id="file" name="file" type="file" class="custom-form-input" required>
                            </label>
                            @error('file')
                                <span class="custom-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="custom-form-group">
                            <label class="custom-label">
                                <span>Description</span>
                                <textarea id="description" name="description" class="custom-form-input1" cols="10" rows="1" required></textarea>
                            </label>
                            @error('description')
                                <span class="custom-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="custom-flex-gap custom-margin-top">
                        <div class="custom-form-group">
                            <label class="custom-label">
                                <span>GST Amount</span>
                                <input id="gst_amount" name="gst_amount" type="number" class="custom-form-input" required>
                            </label>
                            @error('gst_amount')
                                <span class="custom-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="custom-flex-gap custom-margin-top">
                        <div class="custom-form-group">
                            <select name="product_company_user_id" id="product_company_user_id">
                                <option value="">Select a Product Company</option>
                                @foreach($productCompanyUsers as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                            
                            @error('product_company_user_id')
                                <span class="custom-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    @if(auth()->user()->registered_as === 'superadmin')
                    <div class="custom-overflow-x custom-margin-top">
                        <h6 class="custom-subtitle">Level Commissions</h6>
                        <div class="custom-flex-wrap">
                            @for ($i = 1; $i <= 5; $i++)
                                @php
                                    $role = '';
                                    switch ($i) {
                                        case 1:
                                            $role = 'Admin';
                                            break;
                                        case 2:
                                            $role = 'Regional Head';
                                            break;
                                        case 3:
                                            $role = 'District Associate';
                                            break;
                                        case 4:
                                            $role = 'Taluka Associate';
                                            break;
                                        case 5:
                                            $role = 'Village Associate';
                                            break;
                                    }
                                @endphp
                                <div class="custom-flex-item d-flex">
                                    <label for="level{{ $i }}" class="custom-label">{{ $role }}</label>
                                    <input type="number" name="comission{{ $i }}"
                                        id="comission{{ $i }}" class="custom-input-border" required>
                                </div>
                            @endfor

                        </div>
                    </div>
                    @endif
                    
                    <div class="custom-button-container">
                        <button type="submit" class="custom-btn">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            document.getElementById('openModalBtn').addEventListener('click', function() {
                document.getElementById('addProductModal').style.display = 'block';
            });

            document.getElementById('closeModalBtn').addEventListener('click', function() {
                document.getElementById('addProductModal').style.display = 'none';
            });

            window.onclick = function(event) {
                const modal = document.getElementById('addProductModal');
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            }

            document.getElementById('productForm').addEventListener('submit', function(e) {
                let amount = parseFloat(document.getElementById('amount').value);
                let totalCommission = 0;
                for (let i = 1; i <= 5; i++) {
                    totalCommission += parseFloat(document.getElementById('comission' + i).value) || 0;
                }
                if (totalCommission > amount) {
                    e.preventDefault();
                    alert('The total commission must not be greater than the amount.');
                }
            });
        </script>


        <div class="flex-1 mx-auto my-8 overflow-y-auto  rounded-lg shadow-xl" style="padding: 30px;">
            <div class="table-container">
                <h1 class="text-xl font-semibold text-gray-700 dark:text-gray-700">Products</h1>
                <h6 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-400">A list of all the products.</h6>
                <div class="flex mb-4 flex-col mb-4 md:flex-row md:items-center" id="dateRangeForm">
                    <label for="start_date" class="mr-2 text-gray-700">Start Date:</label>
                    <input type="date" id="start_date" name="start_date"
                        class="border border-gray-300 rounded-md px-2 py-1" placeholder="Start Date">
                    <label for="end_date" class="mx-2 text-gray-700">End Date:</label>
                    <input type="date" id="end_date" name="end_date" class="border border-gray-300 rounded-md px-2 py-1"
                        placeholder="End Date">
                </div>
                <div class="inline-block w-full py-2 align-middle">
                    <table class="table" id="myTable">
                        <thead>
                            <tr
                                class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                                <th scope="col"
                                    class="text-center py-3.5 pl-4 pr-3 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    Sr. No</th>
                                <th scope="col"
                                    class="py-3.5 pl-4 pr-3 text-center text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    Name</th>
                                <th scope="col"
                                    class="py-3.5 pl-4 pr-3 text-center text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    Product Image</th>
                                <th scope="col"
                                    class="py-3.5 pl-4 pr-3 text-center text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    Amount</th>
                                <th scope="col"
                                    class="py-3.5 pl-4 pr-3 text-center text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    GST Amount</th>
                                <th scope="col"
                                    class="py-3.5 pl-4 pr-3 text-center text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    Description</th>
                                <th scope="col"
                                    class="py-3.5 pl-4 pr-3 text-center text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            <!-- More people... -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        .modal {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            z-index: 50;
            overflow: auto;
            background-color: rgba(31, 41, 55, 0.75);
            /* bg-gray-800 bg-opacity-75 */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: white;
            border-radius: 0.5rem;
            /* rounded-lg */
            overflow: hidden;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1), 0 4px 6px rgba(0, 0, 0, 0.05);
            /* shadow-xl */
            transform: translateY(0);
            transition: transform 0.3s ease-in-out;
            /* transition-all */
            max-width: 32rem;
            /* sm:max-w-lg */
            width: 100%;
            /* sm:w-full */
        }

        .modal-body {
            background-color: white;
            padding: 1.5rem;
            /* p-6 */
        }

        .modal-image {
            width: 100%;
            /* w-full */
            height: auto;
            /* h-auto */
        }

        .close-button {
            margin-top: 1rem;
            /* mt-4 */
            padding: 0.5rem 1rem;
            /* px-4 py-2 */
            font-size: 0.875rem;
            /* text-sm */
            font-weight: 500;
            /* font-medium */
            line-height: 1.25;
            /* leading-5 */
            color: white;
            /* text-white */
            background-color: #6861ce;
            /* bg-purple-600 */
            border: none;
            border-radius: 0.5rem;
            /* rounded-lg */
            transition: background-color 0.15s ease-in-out;
            /* transition-colors duration-150 */
        }

        .close-button:active {
            background-color: #5650a8;
            /* active:bg-purple-600 */
        }

        .close-button:hover {
            background-color: #474191;
            /* hover:bg-purple-700 */
        }

        .close-button:focus {
            outline: none;
            /* focus:outline-none */
            box-shadow: 0 0 0 3px rgba(47, 0, 255, 0.308);
            /* focus:shadow-outline-purple */
        }

        /* Hide the modal by default */
        .hidden {
            display: none;
        }
    </style>

    <div id="imageModal" class="modal hidden">
        <div class="modal-content">
            <div class="modal-body">
                <img id="modalImage" src="" alt="Product Image" class="modal-image">
                <button id="closeImageModal" class="close-button">Close</button>
            </div>
        </div>
    </div>


    <div id="imageModal"
        class="fixed inset-0 z-50 overflow-auto bg-gray-800 bg-opacity-75 flex justify-center items-center hidden">
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
            <div class="bg-white p-6">
                <img id="modalImage" src="" alt="Product Image" class="w-full h-auto">
                <button id="closeImageModal"
                    class="mt-4 px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">Close</button>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        var SITEURL = '{{ route('products.index') }}';

        function format(d) {
            if (d.comissions.length > 0) {
                var output = '';
                output += '<table cellpadding="5" cellspacing="0" border="0" style="padding-left:50px; width:100%">' +
                    '<tr>' +
                    '<td style="text-align:center">Level</td>' +
                    '<td style="text-align:center">Comission</td>' +
                    '</tr>';
                d.comissions.forEach(element => {
                    output += '<tr>' +
                        '<td style="text-align:center">' + element.level + '</td>' +
                        '<td style="text-align:center">' + element.comission + '</td>' +
                        '</tr>';
                });
                output += '</table>';

                return output;
            } else {
                return '';
            }
        }

        $(function() {
            var table = $('#myTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: function(data, callback, settings) {
                    data.start_date = $('#start_date').val();
                    data.end_date = $('#end_date').val();

                    $.ajax({
                        url: "{{ route('products.index') }}",
                        method: 'GET',
                        data: data,
                        success: function(response) {
                            callback({
                                draw: response.draw,
                                recordsTotal: response.recordsTotal,
                                recordsFiltered: response.recordsFiltered,
                                data: response.data
                            });
                        }
                    });
                },
                dom: 'Blfrtip', // Add the buttons and entries options to the DOM
                lengthMenu: [10, 20, 50, 100], // Define entries per page options
                buttons: [],
                columns: [{
                        "className": 'details-control',
                        "orderable": false,
                        "data": null,
                        "defaultContent": ''
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'file',
                        name: 'file',
                        render: function(data, type, full, meta) {
                            // If the data is null or empty, return a placeholder or empty string
                            if (!data || data === '') {
                                return ''; // Or return an image placeholder URL
                            }
                            // Otherwise, return the image tag with the full path
                            return '<img src="' + data + '" alt="' + full.name +
                                '" class="w-56 img-thumbnail" style="cursor:pointer;" onclick="showImageModal(\'' +
                                data + '\');">';
                        }
                    },
                    {
                        data: 'amount',
                        name: 'amount'
                    },
                    {
                        data: 'gst_amount',
                        name: 'gst_amount'
                    },
                    {
                        data: 'description',
                        name: 'description',
                        render: function(data, type, full, meta) {
                            if (data.length > 35) {
                                return '<div style="white-space: pre-wrap; word-wrap: break-word; max-width: 150px;">' +
                                    data + '</div>';
                            } else {
                                return data;
                            }
                        }
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ]
            });

            // Track currently expanded row
            var expandedRow = null;

            // Listen to changes in start and end dates and reload DataTable
            $('#start_date, #end_date').on('change', function() {
                table.ajax.reload();
            });

            // Event handling for expanding and collapsing rows
            $('#myTable tbody').on('click', 'td.details-control', function() {
                var tr = $(this).closest('tr');
                var row = table.row(tr);

                if (row.child.isShown()) {
                    // This row is already open - close it
                    row.child.hide();
                    tr.removeClass('shown');
                    expandedRow = null;
                } else {
                    // Close any previously opened row
                    if (expandedRow) {
                        expandedRow.child.hide();
                        expandedRow.node().classList.remove('shown');
                    }

                    // Open this row
                    row.child(format(row.data())).show();
                    tr.addClass('shown');
                    expandedRow = row;
                }
            });
        });

        function showImageModal(src) {
            var modal = document.getElementById('imageModal');
            var modalImage = document.getElementById('modalImage');
            modalImage.src = src;
            modal.classList.remove('hidden');
        }

        // Function to close the modal
        document.getElementById('closeImageModal').addEventListener('click', function() {
            document.getElementById('imageModal').classList.add('hidden');
        });

        // Close the modal when clicking outside of it
        window.addEventListener('click', function(event) {
            var modal = document.getElementById('imageModal');
            if (event.target === modal) {
                modal.classList.add('hidden');
            }
        });
    </script>

    <script>
        document.getElementById('addProductBtn').addEventListener('click', function() {
            document.getElementById('addProductModal').classList.remove('hidden');
        });

        document.getElementById('closeModalBtn').addEventListener('click', function() {
            document.getElementById('addProductModal').classList.add('hidden');
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = document.getElementById('addProductModal');
            var closeButton = document.getElementById('closeModalBtn');

            // Function to close the modal
            function closeModal() {
                modal.style.display = 'hidden';
            }

            // Event listener for the close button
            closeButton.addEventListener('click', function() {
                closeModal();
            });

            // Event listener to close the modal when clicking outside of it
            window.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeModal();
                }
            });
        });
    </script>
@endsection


