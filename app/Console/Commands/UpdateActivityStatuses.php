<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('activities:update-statuses')]
#[Description('Update statuses and finalize/expire activities according to deadlines')]
class UpdateActivityStatuses extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        \App\Services\ActivityFinalizationService::updateStatuses();
        $this->info('Activity statuses updated successfully.');
    }
}
