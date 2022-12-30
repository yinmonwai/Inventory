<?php

namespace App\Http\Livewire;

use App\Models\User;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class DatabaseDownload extends Component
{
    use AuthorizesRequests;
    
    function downloadDatabase()
    {
        $this->authorize('downloadDatabase', User::class);
        try {
            Artisan::call('backup:run --only-db --disable-notifications');
            $output = Artisan::output();
            
            $path = Storage::disk('local')->path(config('app.name')) . '/*';

            $latest_ctime = 0;
            $latest_filename = '';
            foreach (glob($path) as $file) {
                if (is_file($file) && filectime($file) > $latest_ctime) {
                    $latest_ctime = filectime($file);
                    $latest_filename = $file;
                }
            }
            Log::info($output);
            Log::info('downloaded ' . $latest_filename);
            return response()->download($latest_filename);
        } catch (Exception) {
        }
    }
}
