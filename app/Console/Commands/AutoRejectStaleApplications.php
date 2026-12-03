<?php
declare(strict_types=1);
namespace App\Console\Commands;
use App\Models\Application;
use Illuminate\Console\Command;
class AutoRejectStaleApplications extends Command
{
    protected $signature = 'applications:auto-reject';
    protected $description = 'Spam Shield: auto-reject pending >14 days with no company reply';
    public function handle(): int
    {
        $count = Application::where('status','pending')->where('created_at','<', now()->subDays(14))->update(['status'=>'rejected','responded_at'=>now()]);
        $this->info("Auto-rejected {$count} stale applications");
        return 0;
    }
}
