@extends('layouts.app1')
@section('content')
    <script src="https://use.fontawesome.com/d5c7b56460.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"
        integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <style>
        .xyz {
            font-size: 0.95rem;
        }

        .user-btn {
            font-size: 12px;
            /* equivalent to text-xs */
            padding-left: 0.5rem;
            /* equivalent to px-2 */
            padding-right: 0.5rem;
            /* equivalent to px-2 */
            padding-top: 0.25rem;
            /* equivalent to py-1 */
            padding-bottom: 0.25rem;
            /* equivalent to py-1 */
            font-weight: 600;
            /* equivalent to font-semibold */
            line-height: 1.25;
            /* equivalent to leading-tight */
            border-radius: 9999px;
            /* equivalent to rounded-full */
            background-color: rgba(187, 245, 148, 0.5);
            ;
            color: rgb(50, 146, 6);
            /* solid orange color */
            transition: background-color 0.3s ease;
            /* for smooth hover effect */
        }

        .user-btn:hover {
            background-color: rgba(81, 255, 0, 0.5);
            /* 50% transparent orange background on hover */
            color: rgb(44, 131, 3);
        }

        .user-btn:focus {
            outline: none;
            /* equivalent to focus:outline-none */
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.5);
            /* focus shadow effect */
        }

        /* For view Button */
        .view-user-btn {
            font-size: 12px;
            padding-left: 0.5rem;
            padding-right: 0.5rem;
            padding-top: 0.25rem;
            padding-bottom: 0.25rem;
            font-weight: 600;
            line-height: 1.25;
            border-radius: 9999px;
            background-color: rgba(187, 245, 148, 0.5);
            color: rgb(50, 146, 6);
            transition: background-color 0.3s ease;
        }

        .view-user-btn:hover {
            background-color: rgba(81, 255, 0, 0.5);
            color: rgb(44, 131, 3);
        }

        .view-user-btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.5);
        }

        /* For edit Button */
        .edit-user-btn {
            font-size: 12px;
            padding-left: 0.5rem;
            padding-right: 0.5rem;
            padding-top: 0.25rem;
            padding-bottom: 0.25rem;
            font-weight: 600;
            line-height: 1.25;
            border-radius: 9999px;
            background-color: rgba(187, 245, 148, 0.5);
            color: rgb(50, 146, 6);
            transition: background-color 0.3s ease;
        }

        .edit-user-btn:hover {
            background-color: rgba(81, 255, 0, 0.5);
            color: rgb(44, 131, 3);
        }

        .edit-user-btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.5);
        }

        /* For Disabled Button */
        .user-btn-disabled {
            font-size: 12px;
            padding-left: 0.5rem;
            padding-right: 0.5rem;
            padding-top: 0.25rem;
            padding-bottom: 0.25rem;
            font-weight: 600;
            line-height: 1.25;
            border-radius: 9999px;
            background-color: rgb(195, 213, 250);
            color:#6861ce;
            transition: background-color 0.3s ease;
        }

        .user-btn-disabled:hover {
            background-color: rgba(81, 78, 248, 0.5);
            color: #6861ce;
        }

        .user-btn-disabled:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.5);
        }

        /* For view modal */

        /* Modal container */
        #userModal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: none;
            background-color: rgba(0, 0, 0, 0.75);
            z-index: 50;
            overflow: hidden;
        }

        /* Centering modal content */
        #userModal .modal-content-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 1rem;
        }

        /* Modal panel */
        #userModal .modal-panel {
            display: inline-block;
            background-color: #fff;
            border-radius: 0.375rem;
            /* Rounded corners */
            overflow: hidden;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1), 0 4px 6px rgba(0, 0, 0, 0.1);
            /* Shadow */
            transform: translateY(0);
            transition: all 0.3s ease;
            max-width: 600px;
            width: 100%;
            max-height: 80vh;
            /* Limit height */
            overflow-y: auto;
            /* Scroll within modal */
            padding: 1.5rem;
        }

        /* Close button */
        #userModal .close-button {
            color: #aaa;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        #userModal .close-button:hover {
            color: #333;
        }

        /* Heading */
        #userModal h3 {
            font-size: 1.125rem;
            font-weight: 500;
            color: #333;
            margin-bottom: 1rem;
        }

        /* User details */
        #userModal #userDetails {
            text-align: left;
            color: #555;
        }

        /* Close button at the bottom */
        #userModal .close-button-bottom {
            margin-top: 1rem;
            padding: 0.5rem 1rem;
            background-color: #666;
            color: #fff;
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        #userModal .close-button-bottom:hover {
            background-color: #555;
        }

        /* Media queries for responsiveness */
        @media (min-width: 640px) {
            #userModal .modal-content-wrapper {
                padding: 3rem;
            }

            #userModal .modal-panel {
                text-align: left;
            }
        }

        /*For Edit Model*/

        /* Modal Styles */
        .modal1 {
            display: none;
            position: fixed;
            z-index: 50;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.75);
        }

        .modal-content1 {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
        }

        .modal-overlay1 {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-panel1 {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            /* Adjust the maximum height */
            margin: 20px;
            padding: 20px;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        /* Modal Header and Body */
        .modal-header1 {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-body1 {
            margin-top: 20px;
            color: #4a4a4a;
            max-height: calc(90vh - 120px);
            /* Adjust for header and footer height */
            overflow-y: auto;
            /* Allow vertical scrolling */
        }

        /* Close button styles */
        .close-btn1 {
            background: none;
            border: none;
            color: #aaa;
            cursor: pointer;
        }

        .close-btn1:hover {
            color: #000;
        }

        .close-icon1 {
            height: 24px;
            width: 24px;
        }

        .bg-gradient-primary{
            background-color: #1572e8;
            border-radius: 10px;
        }
    </style>
    @include('sweetalert::alert')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12" style="padding: 40px;">
                <div class="card my-4">
                    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                        <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3" >
                            <h6 class="text-white font-bold font-capitalize ps-3">Regional Associate</h6>

                            <div class="d-flex text-center mx-3 flex justify-between">
                                <h4 class="text-white mt-3">
                                    A list of all the regional associate.
                                </h4>
                                <div>
                                    <a href="{{ route('add-regional-head') }}">
                                        <button
                                            class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-green-600 border border-transparent rounded-lg active:bg-green-600 hover:bg-green-700 focus:outline-none focus:shadow-outline-green"
                                            style="background-color: #130c77">
                                            Add Regional Associate
                                        </button>
                                    </a>
                                    <select onchange="applyFilter(this.value)"
                                        class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-green-600 border border-transparent rounded-lg active:bg-green-600 hover:bg-green-700 focus:outline-none focus:shadow-outline-green"
                                        style="background-color: #130c77">
                                        <option value="{{ route('users.index', ['filter' => 'active']) }}"
                                            {{ $filter === 'active' ? 'selected' : '' }}>Enabled</option>
                                        <option value="{{ route('users.index', ['filter' => 'deleted']) }}"
                                            {{ $filter === 'deleted' ? 'selected' : '' }}>Disabled</option>
                                        <option value="{{ route('users.index') }}" {{ !$filter ? 'selected' : '' }}>All
                                        </option>
                                    </select>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-0 pb-2">
                        <div class="table-responsive p-0">
                            <!-- Search Box -->
                            <div class="p-3">
                                <input type="text" id="searchInput" class="form-control w-25" placeholder=" Search..."
                                    style="border: 1px solid grey">
                            </div>

                            <table class="table align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Sr
                                            no.</th>
                                        <th
                                            class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                            Name</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Email</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Mobile No.</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Referral Code</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Referral By</th>
                                        <th
                                            class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="usersTable">
                                    @foreach ($users as $user)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="xyz">{{ $user->name }}</td>
                                            <td class="xyz">{{ $user->email }}</td>
                                            <td class="text-center xyz">{{ $user->mobile }}</td>
                                            <td class="text-center xyz">{{ $user->referral_code }}</td>
                                            <td class="text-center">
                                                <p class="referredby" style="font-weight: 500;">
                                                    {{ $user->referredBy ? $user->referredBy->name : '' }}</p>
                                            </td>
                                            <td class="px-4 py-3 text-xs d-flex justify-between">
                                                <a href="#" data-id="{{ $user->id }}"
                                                    class="view-user-btn">View<span class="sr-only">View</span></a>
                                                <a href="#" data-id="{{ $user->id }}" id="addProductBtn"
                                                    class="user-btn">Members<span class="sr-only"></span></a>
                                                @if (Auth::user()->id == 1)
                                                    <a href="#" data-id="{{ $user->id }}"
                                                        class="edit-user-btn">Edit<span class="sr-only"></span></a>
                                                    @if ($user->activity == 0)
                                                        <form method="POST" id="disable-form-{{ $user->id }}"
                                                            action="{{ route('regional-head.destroy', ['id' => $user->id]) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" class="user-btn-disabled"
                                                                onclick="confirmDisable({{ $user->id }});">Disable<span
                                                                    class="sr-only"></span></button>
                                                        </form>
                                                    @else
                                                        <form method="POST" id="enable-form-{{ $user->id }}"
                                                            action="{{ route('regional-head.destroy', ['id' => $user->id]) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button"
                                                                class="text-xs px-2 py-1 font-semibold leading-tight text-white bg-blue-600 rounded-full focus:outline-none focus:shadow-outline-blue"
                                                                onclick="confirmEnable({{ $user->id }});">Enable<span
                                                                    class="sr-only"></span></button>
                                                        </form>
                                                    @endif
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function confirmDisable(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You want to disable this district head!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, disable it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('disable-form-' + id).submit();
                }
            })
        }

        function confirmEnable(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You want to enable this user!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, enable it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('enable-form-' + id).submit();
                }
            })
        }
    </script>

    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ session('success') }}',
            });
        @endif
    </script>

    <div id="userModal" class="modal hidden">
        <div class="modal-content-wrapper">
            <div class="modal-background"></div>
            <!-- Modal Panel -->
            <div class="modal-panel">
                <div class="modal-header">
                    <h3>User Details</h3>
                    <button id="closeModalTop" class="close-button">
                        <span class="sr-only">Close</span>
                        <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="userDetails">
                        <!-- User details will be populated here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="closeModalBottom" class="close-button-bottom">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal For Member --}}

    <div id="addProductModal"
        class="fixed inset-0 z-50 overflow-auto bg-gray-800 bg-opacity-75 flex justify-center items-center hidden">
        <!-- Modal content -->
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900" id="modal-title">
                        Members
                    </h3>
                    <button id="closeModalBtn" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                        <span class="sr-only">Close</span>
                        &times;
                    </button>
                </div>
                <div class="mt-4">
                    <table id="modalTable" class="w-full whitespace-no-wrap">
                        <thead>
                            <tr
                                class="text-xs font-semibold tracking-wide text-center text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                                <th class="px-4 py-3">Sr No.</th>
                                <th class="px-4 py-3">Name</th>
                                {{-- <th class="px-4 py-3">Email</th> --}}
                                <th class="px-4 py-3">Mobile No.</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800" id="modalTableBody">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <!-- Edit User Modal -->
    <div id="editUserModal" class="modal1">
        <div class="modal-content1">
            <div class="modal-overlay1"></div>
            <!-- Modal Panel -->
            <div class="modal-panel1">
                <div class="modal-header1">
                    <h3>Edit User</h3>
                    <button id="closeEditModal" class="close-btn1">
                        <span class="sr-only">Close</span>
                        <svg class="close-icon1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body1">
                    <div id="editUserForm">
                        <!-- Edit user form will be populated here -->
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <script>
        $(document).ready(function() {
            // Handle view button click
            $('.view-user-btn').on('click', function(e) {
                e.preventDefault();
                var userId = $(this).data('id');
                $.ajax({
                    url: '/district-heads/' + userId,
                    method: 'GET',
                    success: function(response) {
                        $('#userDetails').html(response);
                        $('#userModal').removeClass('hidden').show();
                    }
                });
            });

            // Handle close button click at the top
            $('#closeModalTop').on('click', function() {
                $('#userModal').addClass('hidden').hide();
            });

            // Handle close button click at the bottom
            $('#closeModalBottom').on('click', function() {
                $('#userModal').addClass('hidden').hide();
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('#addProductBtn').forEach(button => {
                button.addEventListener('click', function(event) {
                    event.preventDefault();
                    const userId = this.dataset.id;

                    // Fetch members data
                    fetch(`/district-members/${userId}`)
                        .then(response => response.json())
                        .then(data => {
                            const tableBody = document.getElementById('modalTableBody');
                            tableBody.innerHTML = ''; // Clear existing content

                            data.members.forEach((member, index) => {
                                const row = document.createElement('tr');
                                row.classList.add('text-gray-700', 'dark:text-gray-400',
                                    'text-center');
                                row.innerHTML = `
                                    <td class="px-4 py-3">${index + 1}</td>
                                    <td class="px-4 py-3"><p class="font-semibold">${member.name}</p></td>
                                    <td class="px-4 py-3 text-sm">${member.mobile}</td>
                                `;
                                tableBody.appendChild(row);
                            });

                            document.getElementById('addProductModal').classList.remove(
                                'hidden');
                        })
                        .catch(error => console.error('Error:', error));
                });
            });

            document.getElementById('closeModalBtn').addEventListener('click', function() {
                document.getElementById('addProductModal').classList.add('hidden');
            });

            window.addEventListener('click', function(event) {
                const modal = document.getElementById('addProductModal');
                if (event.target === modal) {
                    modal.classList.add('hidden');
                }
            });
        });
    </script>




    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            // Handle edit button click
            $('.edit-user-btn').on('click', function(e) {
                e.preventDefault();
                var userId = $(this).data('id');
                $.ajax({
                    url: '/district-head-edit/' + userId,
                    method: 'GET',
                    success: function(response) {
                        $('#editUserForm').html(response);
                        $('#editUserModal').removeClass('hidden').show();
                    }
                });
            });

            // Handle close button click
            $('#closeEditModal').on('click', function() {
                $('#editUserModal').addClass('hidden').hide();
            });

            // Close the modal when clicking outside of it
            $(window).on('click', function(event) {
                if ($(event.target).is('#editUserModal')) {
                    $('#editUserModal').addClass('hidden').hide();
                }
            });
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const dateRangeForm = document.getElementById('dateRangeForm');
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');

            // Function to submit the form when both start and end dates are selected
            function submitFormIfDatesSelected() {
                if (startDateInput.value && endDateInput.value) {
                    dateRangeForm.submit();
                }
            }

            // Function to set the values of date input fields based on query parameters or data
            function setLastSelectedDates(start, end) {
                startDateInput.value = start;
                endDateInput.value = end;
            }

            // Check if query parameters are present in the URL
            const urlParams = new URLSearchParams(window.location.search);
            const startDateParam = urlParams.get('start_date');
            const endDateParam = urlParams.get('end_date');

            // If query parameters exist, set the values of date input fields
            if (startDateParam && endDateParam) {
                setLastSelectedDates(startDateParam, endDateParam);
            }

            startDateInput.addEventListener('change', function() {
                // Automatically submit the form if both start and end dates are selected
                submitFormIfDatesSelected();
            });

            endDateInput.addEventListener('change', function() {
                // Automatically submit the form if both start and end dates are selected
                submitFormIfDatesSelected();
            });
        });
    </script>

    <script>
        // Get the select element
        const filterSelect = document.getElementById('filterSelect');

        // Function to update the selected option
        function applyFilter(value) {
            // Change the window location
            window.location.href = value;

            // Set the selected option based on the new URL
            const options = filterSelect.options;
            for (let i = 0; i < options.length; i++) {
                if (options[i].value === value) {
                    options[i].selected = true;
                    break;
                }
            }
        }
    </script>
    <script>
        // JavaScript to filter table rows based on search query
        document.getElementById('searchInput').addEventListener('keyup', function() {
            var searchQuery = this.value.toLowerCase();
            var rows = document.querySelectorAll('#usersTable tr');

            rows.forEach(function(row) {
                var cells = row.querySelectorAll('td');
                var match = false;

                cells.forEach(function(cell) {
                    if (cell.textContent.toLowerCase().includes(searchQuery)) {
                        match = true;
                    }
                });

                if (match) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
@endsection
