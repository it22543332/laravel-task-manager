<?php
namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TaskDueReminderMail extends Mailable {
    use Queueable, SerializesModels;
    public $task;
    public function __construct($task){ $this->task = $task; }
    public function build(){ return $this->subject("Task due soon: {$this->task->title}")->view('emails.task_due'); }
}
