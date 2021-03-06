<?php

namespace App\Console\Commands;

use App\Models\AuthLogIn;
use App\Models\User;
use Illuminate\Console\Command;

class WalletCommon extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'wallet:common';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Common events for wallets and users';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $this->doInactiveUsers();

        return 0;
    }


    private function doInactiveUsers()
    {
        User::query()->update(["is_active" => false]);
    }

}
