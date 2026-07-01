<?php

namespace App\Http\Controllers;

use App\Models\Trainee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class TraineeController extends Controller
{
    public function index()
    {
        return view('trainee.index');
    }

    public function table()
    {
        $trainees = Trainee::orderBy('created_at', 'desc')->get();

        return view('trainee.partials.table', compact('trainees'));
    }

    public function create()
    {
        return view('trainee.create');
    }

    public function store(Request $request)
    {
        Log::info('ข้อมูลที่ส่งเข้ามาสำหรับสร้าง Trainee: ', $request->all());

        DB::beginTransaction();
        try {
            $data = $request->validate([
                'firstname' => 'required|string|max:255',
                'lastname' => 'required|string|max:255',
                'nickname' => 'nullable|string|max:255',
                'age' => 'nullable|integer|min:1|max:150',
                'tel' => 'nullable|string|max:20',
                'email' => 'required|email|unique:trainees,email',
            ], [
                'firstname.required' => 'กรุณากรอกชื่อ',
                'lastname.required' => 'กรุณากรอกนามสกุล',
                'email.required' => 'กรุณากรอกอีเมล',
                'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
                'email.unique' => 'อีเมลนี้มีอยู่ในระบบแล้ว',
                'age.integer' => 'อายุต้องเป็นตัวเลข',
            ]);

            Log::info('ผ่าน Validation สำหรับสร้าง Trainee');

            $trainee = Trainee::create($data);

            DB::commit();
            Log::info('บันทึก Trainee สำเร็จ: ', ['trainee_id' => $trainee->id]);

            return response()->json([
                'status' => 'success',
                'message' => 'บันทึกข้อมูลเรียบร้อยแล้ว',
                'trainee_id' => $trainee->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('เกิดข้อผิดพลาดในการสร้าง Trainee: ', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $trainee = Trainee::findOrFail($id);

        return view('trainee.show', compact('trainee'));
    }

    public function edit($id)
    {
        $trainee = Trainee::findOrFail($id);

        return view('trainee.edit', compact('trainee'));
    }

    public function update(Request $request)
    {
        Log::info('ข้อมูลที่ส่งเข้ามาสำหรับอัพเดท Trainee: ', $request->all());

        DB::beginTransaction();
        try {
            $data = $request->validate([
                'id' => 'required|exists:trainees,id',
                'firstname' => 'required|string|max:255',
                'lastname' => 'required|string|max:255',
                'nickname' => 'nullable|string|max:255',
                'age' => 'nullable|integer|min:1|max:150',
                'tel' => 'nullable|string|max:20',
                'email' => [
                    'required',
                    'email',
                    Rule::unique('trainees', 'email')->ignore($request->id),
                ],
            ], [
                'firstname.required' => 'กรุณากรอกชื่อ',
                'lastname.required' => 'กรุณากรอกนามสกุล',
                'email.required' => 'กรุณากรอกอีเมล',
                'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
                'email.unique' => 'อีเมลนี้มีอยู่ในระบบแล้ว',
                'age.integer' => 'อายุต้องเป็นตัวเลข',
            ]);

            Log::info('ผ่าน Validation สำหรับอัพเดท Trainee');

            $trainee = Trainee::findOrFail($data['id']);
            $trainee->update([
                'firstname' => $data['firstname'],
                'lastname' => $data['lastname'],
                'nickname' => $data['nickname'] ?? null,
                'age' => $data['age'] ?? null,
                'tel' => $data['tel'] ?? null,
                'email' => $data['email'],
            ]);

            DB::commit();
            Log::info('อัพเดท Trainee สำเร็จ: ', ['trainee_id' => $trainee->id]);

            return response()->json([
                'status' => 'success',
                'message' => 'บันทึกข้อมูลเรียบร้อยแล้ว',
                'trainee_id' => $trainee->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('เกิดข้อผิดพลาดในการอัพเดท Trainee: ', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function delete(Request $request)
    {
        Log::info('ข้อมูลที่ส่งเข้ามาสำหรับลบ Trainee: ', $request->all());

        DB::beginTransaction();
        try {
            $data = $request->validate([
                'id' => 'required|exists:trainees,id',
            ], [
                'id.required' => 'ไม่พบข้อมูลที่ต้องการลบ',
                'id.exists' => 'ไม่พบข้อมูลที่ต้องการลบในระบบ',
            ]);

            Log::info('ผ่าน Validation สำหรับลบ Trainee');

            $trainee = Trainee::findOrFail($data['id']);
            $trainee->delete();

            DB::commit();
            Log::info('ลบ Trainee สำเร็จ: ', ['trainee_id' => $data['id']]);

            return response()->json([
                'status' => 'success',
                'message' => 'ลบข้อมูลเรียบร้อยแล้ว',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('เกิดข้อผิดพลาดในการลบ Trainee: ', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
