@extends('backend.layouts.app')

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1>My Attendance</h1>
            <!-- Mark Attendance Button on the right -->
            <div>
                <button id="mark-attendance" class="btn btn-primary">Mark Attendance</button>
                <div id="attendance-status" class="mt-1"></div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Attendance Records</h3>
                </div>

                <div class="card-body p-0">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Employee Name</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($attendances as $attendance)
                                <tr>
                                    <td>{{ Auth::user()->name }}</td>
                                    <td>{{ date('d-m-Y', strtotime($attendance->attendance_date)) }}</td>
                                    <td>
                                        @if($attendance->status == 'Present')
                                            <span class="badge bg-success">Present</span>
                                        @elseif($attendance->status == 'Absent')
                                            <span class="badge bg-danger">Absent</span>
                                        @elseif($attendance->status == 'Leave')
                                            <span class="badge bg-warning text-dark">Leave</span>
                                        @endif
                                    </td>
                                    <td>{{ $attendance->check_in ?? '-' }}</td>
                                    <td>{{ $attendance->check_out ?? '-' }}</td>
                                    <td>{{ $attendance->remarks ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No attendance records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer text-right">
                    <small>Total Records: {{ $attendances->count() }}</small>
                </div>

            </div>
        </div>
    </section>

</div>

<!-- JS for AJAX Mark Attendance -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Check if attendance is already marked for today
    $.get('{{ route("attendance.check") }}', function(data) {
        if(data.marked) {
            $('#attendance-status').html('<p class="text-success">Attendance already marked for today ✅</p>');
            $('#mark-attendance').prop('disabled', true);
        }
    });

    // Mark attendance on button click
    $('#mark-attendance').click(function() {
        $.post('{{ route("attendance.mark") }}', {
            _token: '{{ csrf_token() }}'
        }, function(response) {
            $('#attendance-status').html('<p class="text-success">' + response.message + ' ✅</p>');
            $('#mark-attendance').prop('disabled', true);
            // Reload page to show new record
            location.reload();
        }).fail(function(xhr) {
            $('#attendance-status').html('<p class="text-danger">' + xhr.responseJSON.message + '</p>');
        });
    });
});
</script>

@endsection
