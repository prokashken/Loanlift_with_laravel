<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RunQueueOnce extends Command
{
   protected $signature = 'queue:run-once';
   protected $description = 'Restart and run the queue once to avoid long-running processes on shared hosting';

   public function handle(): void
   {
       $this->call('queue:restart');
       $this->call('queue:work', [
           '--stop-when-empty' => true,
           '--tries' => 3,
       ]);
   }
}
