<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SendDueReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-due-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle() {
    $tomorrow = now()->addDay()->toDateString();
    $tasks = \App\Models\Task::with('user')->whereDate('deadline',$tomorrow)->get();
    foreach($tasks as $task){
        \Mail::to($task->user->email)->send(new \App\Mail\TaskDueReminderMail($task));
    }
    $this->info('Reminders sent: '.$tasks->count());
}

}
