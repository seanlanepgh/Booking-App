@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    {{-- Dashboard Header --}}
    <h1 class="text-2xl font-bold mb-4">Dashboard</h1>
    <button id="logoutBtn" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
        Logout
    </button>

    {{-- Create Booking Form --}}
    <h1 class="text-2xl font-bold mb-4 mt-6">Create Booking</h1>

    <form id="bookingForm" class="space-y-4">
        @csrf
        {{-- Title --}}
        <div>
            <label class="block font-semibold mb-1">Title</label>
            <input type="text" id="title" name="title" class="border p-2 rounded w-full" required>
        </div>

        {{-- Description --}}
        <div>
            <label class="block font-semibold mb-1">Description</label>
            <textarea id="description" name="description" class="border p-2 rounded w-full" rows="3"></textarea>
        </div>

        {{-- Start Time --}}
        <div>
            <label class="block font-semibold mb-1">Start Time</label>
            <input type="datetime-local" id="start_time" name="start_time" class="border p-2 rounded w-full" required>
        </div>

        {{-- End Time --}}
        <div>
            <label class="block font-semibold mb-1">End Time</label>
            <input type="datetime-local" id="end_time" name="end_time" class="border p-2 rounded w-full" required>
        </div>

        {{-- Client Selection --}}
        <div>
            <label class="block font-semibold mb-1">Client</label>
            <select id="client_id" name="client_id" class="border p-2 rounded w-full" required>
                <option value="">Select Client</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}">{{ $client->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Submit Button --}}
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Create Booking
        </button>
    </form>

    {{-- Weekly Bookings --}}
    <h1 class="text-2xl font-bold mb-4 mt-6">Weekly Bookings</h1>
    <div class="mb-4">
        <label for="week" class="block mb-2 font-semibold">Select Week:</label>
        <input type="date" id="week" class="border p-2 rounded" value="{{ date('Y-m-d') }}">
        <button id="loadBookings" class="bg-blue-600 text-white px-4 py-2 rounded ml-2 hover:bg-blue-700">Load Bookings</button>
    </div>

    <div id="bookingsContainer">
        <p class="text-gray-600">Select a date and click "Load Bookings" to view bookings for that week.</p>
        <div id="tableContainer"></div>
    </div>

</div>

{{-- JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ----------------------------
    // Function: Create Bookings Table
    // ----------------------------
    function createBookingsTable(data) {
        const container = document.getElementById('tableContainer');

        // Clear previous table
        container.innerHTML = '';
        if (!data || data.length === 0) {
            container.innerHTML = `<p class="text-center text-gray-500">No bookings for this week.</p>`;
            return;
        }

        const table = document.createElement('table');
        table.className = 'w-full border-collapse';

        const thead = document.createElement('thead');
        const tbody = document.createElement('tbody');

        thead.innerHTML = `
            <tr class="bg-gray-200">
                <th class="border px-2 py-1">ID</th>
                <th class="border px-2 py-1">Title</th>
                <th class="border px-2 py-1">Description</th>
                <th class="border px-2 py-1">Start Time</th>
                <th class="border px-2 py-1">End Time</th>
                <th class="border px-2 py-1">User</th>
                <th class="border px-2 py-1">Client</th>
            </tr>
        `;

        data.forEach(booking => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="border px-2 py-1">${booking.id}</td>
                <td class="border px-2 py-1">${booking.title}</td>
                <td class="border px-2 py-1">${booking.description}</td>
                <td class="border px-2 py-1">${new Date(booking.start_time).toLocaleString()}</td>
                <td class="border px-2 py-1">${new Date(booking.end_time).toLocaleString()}</td>
                <td class="border px-2 py-1">${booking.user?.name || '-'}</td>
                <td class="border px-2 py-1">${booking.client?.name || '-'}</td>
            `;
            tbody.appendChild(row);
        });

        table.appendChild(thead);
        table.appendChild(tbody);
        container.appendChild(table);
    }

    // ----------------------------
    // Booking Form Submission
    // ----------------------------
    document.getElementById('bookingForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const bookingData = {
            title: document.getElementById('title').value,
            description: document.getElementById('description').value ?? '',
            start_time: document.getElementById('start_time').value,
            end_time: document.getElementById('end_time').value,
            client_id: document.getElementById('client_id').value
        };

        try {
            const response = await fetch('/api/bookings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + localStorage.getItem('token')
                },
                body: JSON.stringify(bookingData)
            });

            const data = await response.json();

            if (!response.ok) {
                alert(data.message || 'Failed to create booking.');
                console.error('API error:', data);
                return;
            }

            alert('Booking created successfully!');
            bookingForm.reset();

        } catch (error) {
            console.error('Network/JS error:', error);
            alert('Something went wrong while creating booking.');
        }
    });

    // ----------------------------
    // Load Weekly Bookings
    // ----------------------------
    document.getElementById('loadBookings').addEventListener('click', async function() {
        const weekDate = document.getElementById('week').value;

        if (!weekDate) {
            alert('Please select a date.');
            return;
        }

        try {
            const res = await fetch(`/api/bookings?week=${weekDate}`, {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + localStorage.getItem('token'),
                    'Accept': 'application/json'
                }
            });

            if (!res.ok) {
                const text = await res.text();
                console.error('API error:', text);
                alert('Error loading bookings.');
                return;
            }

            const data = await res.json();
            createBookingsTable(data);

        } catch (error) {
            console.error('Network/JS error:', error);
            alert('Something went wrong while loading bookings.');
        }
    });

    // ----------------------------
    // Logout Button
    // ----------------------------
    document.getElementById('logoutBtn').addEventListener('click', async function() {
        const token = localStorage.getItem('token');

        try {
            await fetch('/api/logout', {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            });

            localStorage.removeItem('token');
            window.location.href = '/';
        } catch (error) {
            console.error(error);
            alert('Logout failed');
        }
    });

});
</script>
@endsection