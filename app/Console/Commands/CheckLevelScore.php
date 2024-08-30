<?php
namespace App\Console\Commands;

use App\Models\User;
use App\Models\Orders;
use App\Models\Levels;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\apis\apiproviders\apiproviders;

class CheckLevelScore extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users level scrore monthly upgrade';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $allusers = User::where('role_as','customer')
                    ->orWhere('role_as','distributor')
                    ->get();

        foreach ($allusers as $user) {
            $score = $user->level_score ?? 0;
            $curentlevel = $user->level_id ?? 0;
            $currenctLevelData = Levels::where('id',$curentlevel)->first();
            if ($currenctLevelData) {
                if ($score < $currenctLevelData->low_target || $currenctLevelData->low_target == 0) {
                    $user->update([
                        'level_score' => 0
                    ]);
                }
            }
        } 
    }
}
