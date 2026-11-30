
@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Laporan Enrollment KursusKu</h2>
            <p class="text-muted mb-0">
                Daftar peserta yang telah melakukan pendaftaran kursus.
            </p>
        </div>

        <a href="{{ route('enrollments.create') }}"
           class="btn btn-primary">
            + Pendaftaran Baru
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Participant</th>
                            <th>Course</th>
                            <th>Start Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($enrollments as $enrollment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $enrollment->participant->name }}
                                </td>

                                <td>
                                    {{ $enrollment->course->name }}
                                </td>

                                <td>
                                    {{ $enrollment->course->start_date
                                        ? $enrollment->course->start_date->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td>
                                    @if ($enrollment->status === 'confirmed')
                                        <span class="badge bg-success">
                                            Confirmed
                                        </span>
                                    @elseif ($enrollment->status === 'pending')
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Cancelled
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    Belum ada enrollment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 text-muted">
                Total pendaftaran: {{ $enrollments->count() }}
            </div>

        </div>
    </div>

</div>
@endsection
