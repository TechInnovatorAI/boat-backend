<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserSubscriptions;

class SubscriptionExpirationCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscription:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expired subscriptions daily';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
			$activeUserSubscriptions = UserSubscriptions::where('status', 1)->get();

			$activeUserSubscriptions->each(function (UserSubscriptions $model) {
				$endsAtNumber = (int)$model->ends_at;
				$currentTime = floor(microtime(true) * 1000);

				if ($currentTime >= $endsAtNumber) {
					$model->status = 0;
					$model->save();
				}
			});

			return Command::SUCCESS;
    }
}
