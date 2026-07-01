<table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th style="width: 5%">ลำดับ</th>
            <th>ชื่อ</th>
            <th>นามสกุล</th>
            <th>ชื่อเล่น</th>
            <th>อายุ</th>
            <th>เบอร์โทร</th>
            <th>อีเมล</th>
            <th>วันเวลาที่สร้าง</th>
            <th style="width: 12%">ดำเนินการ</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($trainees as $index => $trainee)
            <tr>
                <td>{{ number_format($index + 1) }}</td>
                <td>{{ $trainee->firstname ?? '-' }}</td>
                <td>{{ $trainee->lastname ?? '-' }}</td>
                <td>{{ $trainee->nickname ?? '-' }}</td>
                <td>{{ $trainee->age ?? '-' }}</td>
                <td>{{ $trainee->tel ?? '-' }}</td>
                <td>{{ $trainee->email ?? '-' }}</td>
                <td>{{ $trainee->created_at ? $trainee->created_at->format('Y-m-d H:i:s') : '-' }}</td>
                <td>
                    <a href="{{ route('trainee.show', $trainee->id) }}" class="btn btn-info btn-sm mb-1 w-100">ดูรายละเอียด</a>
                    <a href="{{ route('trainee.edit', $trainee->id) }}" class="btn btn-warning btn-sm mb-1 w-100">แก้ไข</a>
                    <button type="button" onclick="deleteTrainee('{{ $trainee->id }}');" class="btn btn-danger btn-sm mb-1 w-100">ลบ</button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center text-muted py-4">ยังไม่มีข้อมูล Trainee</td>
            </tr>
        @endforelse
    </tbody>
</table>
