@extends('layouts.app')
@section('title', 'Trainee | รายการ')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-1">Trainee</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item active">รายการ Trainee</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('trainee.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> เพิ่มข้อมูล
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0">รายการ Trainee</h5>
        </div>
        <div class="card-body">
            <div class="py-5 text-center" id="showLoading" style="display:none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div id="showTable" style="display:none;"></div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        let traineeTable;

        $(document).ready(function() {
            getTable();
        });

        function getTable() {
            $("#showTable").hide();
            $("#showLoading").show();

            $.ajax({
                type: "get",
                url: "{{ route('trainee.table') }}",
                data: {},
                dataType: "html",
                success: function(response) {
                    $("#showTable").html(response);

                    if (traineeTable) {
                        traineeTable.destroy();
                    }

                    traineeTable = new DataTable('#showTable table', {
                        pageLength: 25,
                        ordering: true,
                        autoWidth: false,
                    });

                    $("#showLoading").hide();
                    $("#showTable").show();
                },
                error: function() {
                    $("#showLoading").hide();
                    Swal.fire({
                        icon: "error",
                        title: "ข้อผิดพลาด!",
                        text: "ไม่สามารถโหลดข้อมูลได้",
                    });
                }
            });
        }

        function deleteTrainee(id) {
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
                        type: "POST",
                        url: "{{ route('trainee.delete') }}",
                        data: {
                            id: id,
                            _token: '{{ csrf_token() }}'
                        },
                        dataType: "json",
                        success: function() {
                            Swal.fire({
                                icon: "success",
                                title: "ดำเนินการสำเร็จ",
                                text: "ลบข้อมูลเรียบร้อย",
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                getTable();
                            });
                        },
                        error: function(xhr) {
                            let errorMessage = xhr.responseJSON?.message ||
                                "เกิดข้อผิดพลาด ไม่สามารถลบข้อมูลได้";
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
