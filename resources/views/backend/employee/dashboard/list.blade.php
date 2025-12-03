@extends('backend.layouts.app')

@section('content')

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Employee Dashboard</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row">

                <!-- Scheduled Interviews -->
                <div class="col-md-4">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $scheduledInterviewCount }}</h3>
                            <p>Scheduled Interviews</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Attendance -->
                <div class="col-md-4">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $totalAttendance }}</h3>
                            <p>Total Attendance</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-check"></i>
                        </div>
                    </div>
                </div>

                <!-- Leaves Taken -->
                <div class="col-md-4">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $leaveCount }}</h3>
                            <p>Leaves Taken</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-plane"></i>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

</div>

@endsection
