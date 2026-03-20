<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Listing;
use Carbon\Carbon;

class ExpireListings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'listings:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire free listings that have passed their expiration date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Finding expired listings...');
        
        $count = Listing::where('expires_at', '<=', Carbon::now())
            ->where('status', 'active')
            ->update(['status' => 'expired']);
            
        $this->info("Expired {$count} listings.");
    }
}
