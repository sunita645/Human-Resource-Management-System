@extends('backend.layouts.app')
@section('content')

<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <h1>My Interview Information</h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            @include('_message')

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Interview Details</h3>
                </div>

                <div class="card-body p-0">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="70">ID</th>
                                <th>Name</th>
                                <th>Salary</th>
                                <th>Status</th>
                                <th>Interview Location</th>
                                <th>Interview Time</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>{{ $getRecord->id }}</td>
                                <td>{{ $getRecord->name }}</td>
                                <td>{{ $getRecord->salary ?? 'N/A' }}</td>

                                <td>
                                    @if($getRecord->interview == 0)
                                        <span class="badge badge-danger">Cancelled</span>
                                    @elseif($getRecord->interview == 1)
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($getRecord->interview == 2)
                                        <span class="badge badge-success">Completed</span>
                                    @else
                                        <span class="badge badge-secondary">Not Set</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $getRecord->interview_location ?? 'Not Assigned' }}
                                </td>

                                <td>
                                    @if($getRecord->interview_time)
                                        {{ \Carbon\Carbon::parse($getRecord->interview_time)->format('d M Y, h:i A') }}
                                    @else
                                        Not Scheduled
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </section>

</div>

@endsection
