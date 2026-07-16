<?php

namespace App\Http\Controllers\Industri;

use App\Helpers\FileUploadHelper;
use App\Http\Controllers\Controller;
use App\Models\Industri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OnboardingController extends Controller
{
    public function index()
    {
        $industri = auth()->user()->industri;
        $progress = $industri->getOnboardingProgress();

        // If already complete, redirect to dashboard
        if ($progress['is_complete'] && $industri->onboarding_completed) {
            return redirect()->route('industri.dashboard');
        }

        return view('industri.onboarding', compact('industri', 'progress'));
    }

    public function updateTask(Request $request, $taskId)
    {
        $industri = auth()->user()->industri;

        $rules = [
            'nib' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'npwp' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,svg', 'max:2048'],
            'company_profile' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'pic' => ['nullable', 'string', 'max:255'],
            'pic_name' => ['nullable', 'string', 'max:255'],
            'no_telp' => ['nullable', 'string', 'max:20'],
            'company' => ['nullable', 'string'],
            'alamat' => ['nullable', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'bidang_usaha' => ['nullable', 'string', 'in:Teknologi,Manufaktur,Pendidikan,Kesehatan,Perbankan,Lainnya'],
        ];

        $request->validate($rules[$taskId] ?? ['nullable']);

        try {
            DB::beginTransaction();

            $updateData = [];

            switch ($taskId) {
                case 'nib':
                case 'npwp':
                case 'photo':
                case 'logo':
                case 'company_profile':
                    if ($request->hasFile($taskId)) {
                        $fieldMap = [
                            'nib' => 'nib_file',
                            'npwp' => 'npwp_file',
                            'photo' => 'photo_file',
                            'logo' => 'logo_file',
                            'company_profile' => 'company_profile',
                        ];
                        $field = $fieldMap[$taskId];
                        $directory = 'industri/' . $industri->user_id;
                        
                        // Delete old file
                        FileUploadHelper::delete($industri->$field);
                        
                        // Upload new file
                        $updateData[$field] = FileUploadHelper::upload(
                            $request->file($taskId), $directory, $taskId
                        );
                    }
                    break;

                case 'pic':
                    $updateData['pic_name'] = $request->pic_name;
                    $updateData['no_telp'] = $request->no_telp;
                    break;

                case 'company':
                    $updateData['alamat'] = $request->alamat;
                    $updateData['deskripsi'] = $request->deskripsi;
                    $updateData['bidang_usaha'] = $request->bidang_usaha;
                    break;
            }

            if (!empty($updateData)) {
                $industri->update($updateData);
            }

            // Check if all tasks are complete
            $progress = $industri->fresh()->getOnboardingProgress();
            if ($progress['is_complete']) {
                $industri->update(['onboarding_completed' => true]);
                DB::commit();
                return redirect()->route('industri.onboarding')
                    ->with('success', 'Selamat! Semua task telah selesai. Anda sekarang bisa mengakses dashboard.');
            }

            DB::commit();

            return redirect()->route('industri.onboarding')
                ->with('success', 'Task berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('industri.onboarding')
                ->with('error', 'Gagal memperbarui task: ' . $e->getMessage());
        }
    }

    public function skipTask($taskId)
    {
        $industri = auth()->user()->industri;
        $tasks = $industri->getOnboardingTasks();
        
        $task = collect($tasks)->firstWhere('id', $taskId);
        
        if (!$task || empty($task['optional'])) {
            return redirect()->route('industri.onboarding')
                ->with('error', 'Task ini tidak bisa dilewati.');
        }

        // Mark as skipped in onboarding_data
        $data = $industri->onboarding_data ?? [];
        $data['skipped'][] = $taskId;
        $industri->update(['onboarding_data' => $data]);

        return redirect()->route('industri.onboarding')
            ->with('success', 'Task dilewati.');
    }
}
