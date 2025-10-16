protected function schedule(Schedule $schedule) {
    $schedule->command('send:due-reminders')->dailyAt('08:00');
}
