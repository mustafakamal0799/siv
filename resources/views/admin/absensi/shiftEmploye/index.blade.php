@extends('template.layout')

@section('title', 'Jadwal Shift Karyawan')

@section('content')
<div class="container-fluid px-4">
    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <i class="bi bi-calendar-week me-2 text-primary"></i>
                Jadwal Shift Karyawan
            </h4>
            <small class="text-muted">
                <i class="bi bi-people me-1"></i> 
                Atur jadwal shift untuk setiap karyawan
            </small>
        </div>
        <div class="d-flex gap-2">
            {{-- Tombol Navigasi Bulan --}}
            <div class="btn-group shadow-sm" role="group">
                <a href="{{ route('shift-employees.index', array_merge(request()->all(), ['month' => $prevMonth, 'year' => $prevYear])) }}" 
                   class="btn btn-outline-primary">
                    <i class="bi bi-chevron-left"></i>
                </a>
                <button class="btn btn-primary" disabled>
                    {{ $monthName }} {{ $year }}
                </button>
                <a href="{{ route('shift-employees.index', array_merge(request()->all(), ['month' => $nextMonth, 'year' => $nextYear])) }}" 
                   class="btn btn-outline-primary">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>
            <a href="{{ route('shift-employees.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="bi bi-calendar-month me-1"></i> Bulan Ini
            </a>
            <button type="button" class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#generateModal">
                <i class="bi bi-plus-lg me-2"></i> Generate Jadwal
            </button>
        </div>
    </div>

    {{-- FILTER KARYAWAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-funnel me-1"></i> Filter Karyawan
                    </label>
                    <select id="filterKaryawan" class="form-select">
                        <option value="all">Semua Karyawan</option>
                        @foreach($users as $user)
                            <option value="user-{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted">
                        <i class="bi bi-toggle-on me-1"></i> Status Karyawan
                    </label>
                    <select id="filterStatus" class="form-select">
                        <option value="all">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Tidak Aktif</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- LEGEND / KETERANGAN --}}
    <div class="d-flex flex-wrap gap-3 mb-3">
        <small class="text-muted d-flex align-items-center">
            <span class="badge bg-primary bg-opacity-25 text-primary me-1 p-2" style="width: 30px;">&nbsp;</span>
            <span>Ada Jadwal</span>
        </small>
        <small class="text-muted d-flex align-items-center">
            <span class="badge bg-light border me-1 p-2" style="width: 30px;">&nbsp;</span>
            <span>Libur / Tidak Ada Jadwal</span>
        </small>
        <small class="text-muted d-flex align-items-center">
            <i class="bi bi-person-check text-success me-1"></i>
            <span>Karyawan Aktif</span>
        </small>
        <small class="text-muted d-flex align-items-center">
            <i class="bi bi-person-x text-danger me-1"></i>
            <span>Karyawan Tidak Aktif</span>
        </small>
    </div>

    {{-- KALENDER GRID --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0" style="min-width: 800px;">
                    {{-- HEADER HARI --}}
                    <thead class="table-light">
                        <tr class="text-center">
                            <th class="p-3" style="width: 120px;">Karyawan</th>
                            <th class="p-3" style="width: 80px;">Status</th>
                            @foreach($daysInMonth as $day)
                                <th class="p-3 {{ $day['isWeekend'] ? 'bg-secondary bg-opacity-10' : '' }}" style="min-width: 85px;">
                                    {{ $day['date']->translatedFormat('D') }}
                                    <br>
                                    <span class="fw-bold">{{ $day['date']->format('d') }}</span>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody id="kalenderBody">
                        @foreach($users as $user)
                            <tr id="user-{{ $user->id }}" class="user-row" data-user-status="{{ $user->is_active ?? 'active' }}">
                                <td class="bg-light fw-semibold align-middle" style="position: sticky; left: 0; background-color: #f8f9fa;">
                                    <div class="d-flex flex-column">
                                        <span>{{ $user->name }}</span>
                                        <small class="text-muted">{{ $user->email ?? '' }}</small>
                                    </div>
                                </td>
                                <td class="align-middle text-center">
                                    @if(($user->is_active ?? 'active') == 'active')
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                            <i class="bi bi-person-check me-1"></i> Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2">
                                            <i class="bi bi-person-x me-1"></i> Nonaktif
                                        </span>
                                    @endif
                                </td>
                                @foreach($daysInMonth as $day)
                                    @php
                                        $tanggal = $day['date']->format('Y-m-d');
                                        $shiftData = $shiftsByDate[$user->id][$tanggal] ?? null;
                                        
                                        if ($shiftData) {
                                            $shift = $shiftData['shift'];
                                            $bgClass = 'bg-primary bg-opacity-10';
                                            $textClass = 'text-primary';
                                            $icon = 'bi-clock-history';
                                            $shiftName = $shift->name ?? '';
                                            $timeIn = $shift->time_in ? \Carbon\Carbon::parse($shift->time_in)->format('H:i') : '';
                                            $timeOut = $shift->time_out ? \Carbon\Carbon::parse($shift->time_out)->format('H:i') : '';
                                        } else {
                                            $bgClass = 'bg-light';
                                            $textClass = 'text-muted';
                                            $icon = 'bi-dash-circle';
                                            $shiftName = '-';
                                            $timeIn = '';
                                            $timeOut = '';
                                            $shift = null;
                                        }
                                    @endphp
                                    <td class="align-middle text-center shift-cell {{ $bgClass }}" 
                                        style="cursor: pointer;"
                                        data-user-id="{{ $user->id }}"
                                        data-user-name="{{ $user->name }}"
                                        data-user-status="{{ $user->is_active ?? 'active' }}"
                                        data-date="{{ $tanggal }}"
                                        data-date-formatted="{{ $day['date']->translatedFormat('l, d F Y') }}"
                                        data-shift-id="{{ $shift->id ?? '' }}"
                                        data-shift-name="{{ $shiftName }}"
                                        data-time-in="{{ $timeIn }}"
                                        data-time-out="{{ $timeOut }}"
                                        data-shift-employee-id="{{ $shiftData['id'] ?? '' }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editShiftModal">
                                        <div class="py-2">
                                            @if($shiftData)
                                                <i class="bi {{ $icon }} {{ $textClass }} fs-5"></i>
                                                <div class="fw-bold small mt-1">{{ $shiftName }}</div>
                                                <div class="small {{ $textClass }}">{{ $timeIn }}-{{ $timeOut }}</div>
                                            @else
                                                <i class="bi {{ $icon }} {{ $textClass }} fs-4"></i>
                                                <div class="small mt-1">Libur</div>
                                            @endif
                                        </div>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL GENERATE JADWAL --}}
<div class="modal fade" id="generateModal" tabindex="-1" aria-labelledby="generateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="generateModalLabel">
                    <i class="bi bi-calendar-plus me-2"></i>
                    Generate Jadwal Shift
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('shift-employees.bulkStore') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-person me-1 text-primary"></i> Karyawan
                        </label>
                        <select name="user_id" class="form-select" required>
                            <option value="">Pilih Karyawan</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-clock me-1 text-primary"></i> Shift
                        </label>
                        <select name="shift_id" class="form-select" required>
                            <option value="">Pilih Shift</option>
                            @foreach($shifts as $s)
                                <option value="{{ $s->id }}">
                                    {{ $s->name }} 
                                    ({{ \Carbon\Carbon::parse($s->time_in)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($s->time_out)->format('H:i') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-calendar-plus me-1 text-primary"></i> Tanggal Mulai
                            </label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-calendar-minus me-1 text-primary"></i> Tanggal Selesai
                            </label>
                            <input type="date" name="end_date" class="form-control" required>
                        </div>
                    </div>
                    <div class="mt-3 alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <small>Jadwal akan digenerate otomatis untuk setiap hari dalam rentang tanggal yang dipilih.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Generate Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL EDIT SHIFT (Klik pada cell) --}}
<div class="modal fade" id="editShiftModal" tabindex="-1" aria-labelledby="editShiftModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold" id="editShiftModalLabel">
                    <i class="bi bi-pencil-square me-2"></i>
                    Atur Jadwal Shift
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editShiftForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-person me-1"></i> Karyawan
                        </label>
                        <input type="text" id="editUserName" class="form-control" readonly disabled>
                        <input type="hidden" id="editUserId" name="user_id">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-calendar3 me-1"></i> Tanggal
                        </label>
                        <input type="text" id="editDate" class="form-control" readonly disabled>
                        <input type="hidden" id="editDateValue" name="tanggal">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-clock me-1"></i> Pilih Shift
                        </label>
                        <select name="shift_id" id="editShiftId" class="form-select">
                            <option value="">Libur / Tidak Ada Shift</option>
                            @foreach($shifts as $s)
                                <option value="{{ $s->id }}">
                                    {{ $s->name }} 
                                    ({{ \Carbon\Carbon::parse($s->time_in)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($s->time_out)->format('H:i') }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Kosongkan jika karyawan libur</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Tutup
                    </button>
                    <button type="button" id="deleteShiftBtn" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Hapus Jadwal
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Filter Karyawan & Status
    const filterKaryawan = document.getElementById('filterKaryawan');
    const filterStatus = document.getElementById('filterStatus');
    const userRows = document.querySelectorAll('.user-row');

    function applyFilters() {
        const selectedUser = filterKaryawan.value;
        const selectedStatus = filterStatus.value;
        
        userRows.forEach(row => {
            const userStatus = row.getAttribute('data-user-status');
            
            // Filter karyawan
            const matchUser = (selectedUser === 'all' || row.id === selectedUser);
            
            // Filter status karyawan
            let matchStatus = true;
            if (selectedStatus !== 'all') {
                if (selectedStatus === 'active') {
                    matchStatus = (userStatus === 'active');
                } else if (selectedStatus === 'inactive') {
                    matchStatus = (userStatus !== 'active');
                }
            }
            
            row.style.display = (matchUser && matchStatus) ? '' : 'none';
        });
    }
    
    filterKaryawan.addEventListener('change', applyFilters);
    filterStatus.addEventListener('change', applyFilters);
    
    // Modal Edit Shift
    const editShiftModal = document.getElementById('editShiftModal');
    const editShiftForm = document.getElementById('editShiftForm');
    const editUserName = document.getElementById('editUserName');
    const editUserId = document.getElementById('editUserId');
    const editDate = document.getElementById('editDate');
    const editDateValue = document.getElementById('editDateValue');
    const editShiftId = document.getElementById('editShiftId');
    const deleteShiftBtn = document.getElementById('deleteShiftBtn');
    
    let currentShiftEmployeeId = null;
    let currentDeleteUrl = null;
    
    editShiftModal.addEventListener('show.bs.modal', function(event) {
        const cell = event.relatedTarget;
        const userId = cell.getAttribute('data-user-id');
        const userName = cell.getAttribute('data-user-name');
        const date = cell.getAttribute('data-date');
        const dateFormatted = cell.getAttribute('data-date-formatted');
        const shiftId = cell.getAttribute('data-shift-id');
        const shiftEmployeeId = cell.getAttribute('data-shift-employee-id');
        
        currentShiftEmployeeId = shiftEmployeeId;
        
        editUserName.value = userName;
        editUserId.value = userId;
        editDate.value = dateFormatted;
        editDateValue.value = date;
        
        if (shiftId && shiftId !== '') {
            editShiftId.value = shiftId;
        } else {
            editShiftId.value = '';
        }
        
        if (shiftEmployeeId && shiftEmployeeId !== '') {
            editShiftForm.action = "{{ url('shift-employees') }}/" + shiftEmployeeId;
            editShiftForm.method = "POST";
            
            let methodInput = editShiftForm.querySelector('input[name="_method"]');
            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                editShiftForm.appendChild(methodInput);
            }
            methodInput.value = 'PUT';
            
            deleteShiftBtn.style.display = 'block';
            currentDeleteUrl = "{{ url('shift-employees') }}/" + shiftEmployeeId;
        } else {
            editShiftForm.action = "{{ route('shift-employees.store') }}";
            editShiftForm.method = "POST";
            
            const methodInput = editShiftForm.querySelector('input[name="_method"]');
            if (methodInput) methodInput.remove();
            
            deleteShiftBtn.style.display = 'none';
        }
    });
    
    // Hapus Shift
    deleteShiftBtn.addEventListener('click', function() {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Jadwal shift akan dihapus (karyawan libur pada hari ini)",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(currentDeleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                }).then(response => response.json())
                  .then(data => {
                      if (data.success) {
                          Swal.fire('Terhapus!', 'Jadwal shift berhasil dihapus', 'success');
                          location.reload();
                      } else {
                          Swal.fire('Gagal!', 'Gagal menghapus jadwal', 'error');
                      }
                  });
            }
        });
    });
    
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif
    
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            timer: 3000,
            showConfirmButton: false
        });
    @endif
</script>
@endsection