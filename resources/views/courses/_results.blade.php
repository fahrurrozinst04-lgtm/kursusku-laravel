<div id="course-results">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <small class="text-muted">
            Menampilkan {{ $courses->firstItem() ?? 0 }}–{{ $courses->lastItem() ?? 0 }}
            dari {{ $courses->total() }} kursus
        </small>
        @if ($courses->hasPages())
            <small class="text-muted">
                Halaman {{ $courses->currentPage() }} dari {{ $courses->lastPage() }}
            </small>
        @endif
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Biaya</th>
                            <th>Kuota</th>
                            <th>Mulai</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($courses as $course)
                        @php
                            $badgeClass = match ($course->status) {
                                'open' => 'text-bg-success',
                                'closed' => 'text-bg-secondary',
                                'draft' => 'text-bg-warning',
                                default => 'text-bg-light',
                            };
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $course->code }}</td>
                            <td>{{ $course->name }}</td>
                            <td>Rp {{ number_format($course->fee, 0, ',', '.') }}</td>
                            <td>{{ $course->quota }}</td>
                            <td>{{ $course->start_date?->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge {{ $badgeClass }}">
                                    {{ ucfirst($course->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-flex gap-1 justify-content-end flex-wrap">
                                    <a href="{{ route('courses.show', $course) }}"
                                       class="btn btn-sm btn-outline-primary">Detail</a>
                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="btn btn-sm btn-outline-secondary">Edit</a>
                                    @can('admin')
                                        <form method="POST"
                                              action="{{ route('courses.destroy', $course) }}"
                                              onsubmit="return confirm('Hapus kursus {{ $course->code }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Tidak ada kursus yang sesuai pencarian/filter.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($courses->hasPages())
        <div class="mt-3">
            {{ $courses->links() }}
        </div>
    @endif
</div>
