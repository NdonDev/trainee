@extends('layouts.app')
@section('title', 'Trainee | แก้ไขข้อมูล')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-1">แก้ไขข้อมูล Trainee</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('trainee.index') }}">รายการ</a></li>
                    <li class="breadcrumb-item active">แก้ไขข้อมูล</li>
                </ol>
            </nav>
        </div>
    </div>

    <form id="formTrainee" method="post">
        @csrf
        <input type="hidden" name="id" value="{{ $trainee->id }}">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">รายละเอียด Trainee</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="firstname" class="form-label">ชื่อ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="firstname" id="firstname" value="{{ $trainee->firstname }}" placeholder="กรอกชื่อ">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="lastname" class="form-label">นามสกุล <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="lastname" id="lastname" value="{{ $trainee->lastname }}" placeholder="กรอกนามสกุล">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nickname" class="form-label">ชื่อเล่น</label>
                        <input type="text" class="form-control" name="nickname" id="nickname" value="{{ $trainee->nickname }}" placeholder="กรอกชื่อเล่น">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="age" class="form-label">อายุ</label>
                        <input type="number" class="form-control" name="age" id="age" value="{{ $trainee->age }}" placeholder="กรอกอายุ" min="1" max="150">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tel" class="form-label">เบอร์โทร</label>
                        <input type="text" class="form-control" name="tel" id="tel" value="{{ $trainee->tel }}" placeholder="กรอกเบอร์โทร">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">อีเมล <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" id="email" value="{{ $trainee->email }}" placeholder="กรอกอีเมล">
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <button type="button" class="btn btn-primary" onclick="save();">บันทึก</button>
                <a href="{{ route('trainee.show', $trainee->id) }}" class="btn btn-secondary">ยกเลิก</a>
            </div>
        </div>
    </form>
@endsection

@section('script')
    <script>
        function save() {
            Swal.fire({
                title: "",
                text: "กรุณายืนยันการทำรายการ",
                icon: "warning",
                showCancelButton: true,
                customClass: {
                    confirmButton: "btn btn-primary w-xs me-2 mt-2",
                    cancelButton: "btn btn-danger w-xs mt-2"
                },
                confirmButtonText: "ยืนยัน",
                cancelButtonText: "ยกเลิก",
                buttonsStyling: false,
            }).then(function(result) {
                if (result.value) {
                    Swal.fire({
                        title: 'กำลังบันทึกข้อมูล',
                        html: 'กรุณารอสักครู่',
                        allowEscapeKey: false,
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        type: "post",
                        url: "{{ route('trainee.update') }}",
                        data: $('#formTrainee').serialize(),
                        dataType: "json",
                        success: function(response) {
                            Swal.fire({
                                icon: "success",
                                title: "ดำเนินการสำเร็จ",
                                text: "บันทึกข้อมูลเรียบร้อย",
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                window.location.href = "{{ route('trainee.show', ':id') }}".replace(':id', response.trainee_id);
                            });
                        },
                        error: function(xhr) {
                            let errorMessage = xhr.responseJSON?.message ||
                                "เกิดข้อผิดพลาด ไม่สามารถบันทึกข้อมูลได้";
                            Swal.fire({
                                icon: "error",
                                title: "ข้อผิดพลาด!",
                                text: errorMessage,
                            });
                        }
                    });
                }
            });
        }
    </script>
@endsection
