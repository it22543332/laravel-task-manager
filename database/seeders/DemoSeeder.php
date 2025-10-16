<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Task;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder {
  public function run() {
    $admin = User::firstOrCreate(['email'=>'admin@example.com'], [
      'name'=>'Admin','password'=>Hash::make('password'),'role'=>'admin'
    ]);
    $user = User::firstOrCreate(['email'=>'demo@example.com'], [
      'name'=>'Demo User','password'=>Hash::make('password'),'role'=>'user'
    ]);

    $categories = ['Work','Personal','Development'];
    foreach($categories as $name){
      Category::firstOrCreate(['name'=>$name], ['description'=>$name.' tasks','created_by'=>$admin->id]);
    }

    $cat = Category::first();
    Task::firstOrCreate(['title'=>'Demo Task'], [
      'description'=>'This is a demo task',
      'category_id'=>$cat->id,
      'user_id'=>$user->id,
      'assignment_date'=>now(),
      'deadline'=>now()->addDays(5),
      'status'=>'pending',
      'progress'=>20
    ]);
  }
}
