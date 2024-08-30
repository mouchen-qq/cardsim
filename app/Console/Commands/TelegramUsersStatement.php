<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;

class TelegramUsersStatement extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users Statement daily send to telegram';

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
        users_statement();
    }
}
