@extends('layouts.app')
@section('title', 'Trainee | รายละเอียด')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-1">รายละเอียด Trainee</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('trainee.index') }}">รายการ</a></li>
                    <li class="breadcrumb-item active">รายละเอียด</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('trainee.edit', $trainee->id) }}" class="btn btn-warning">แก้ไข</a>
            <a href="{{ route('trainee.index') }}" class="btn btn-secondary">กลับ</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0">{{ $trainee->firstname }} {{ $trainee->lastname }}</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label text-muted mb-1">ชื่อ</label>
                    <p class="mb-0 fw-semibold">{{ $trainee->firstname ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted mb-1">นามสกุล</label>
                    <p class="mb-0 fw-semibold">{{ $trainee->lastname ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted mb-1">ชื่อเล่น</label>
                    <p class="mb-0 fw-semibold">{{ $trainee->nickname ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted mb-1">อายุ</label>
                    <p class="mb-0 fw-semibold">{{ $trainee->age ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted mb-1">เบอร์โทร</label>
                    <p class="mb-0 fw-semibold">{{ $trainee->tel ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted mb-1">อีเมล</label>
                    <p class="mb-0 fw-semibold">{{ $trainee->email ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted mb-1">วันที่สร้าง</label>
                    <p class="mb-0 fw-semibold">{{ $trainee->created_at ? $trainee->created_at->format('Y-m-d H:i:s') : '-' }}</p>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted mb-1">วันที่อัปเดต</label>
                    <p class="mb-0 fw-semibold">{{ $trainee->updated_at ? $trainee->updated_at->format('Y-m-d H:i:s') : '-' }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
