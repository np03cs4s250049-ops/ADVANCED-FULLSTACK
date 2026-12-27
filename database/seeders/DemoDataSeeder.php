<?php
namespace Database\Seeders;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    // Optional fictional records for testing search and pagination locally.
    public function run(): void
    {
        $admin = User::where('email','admin@example.com')->firstOrFail();
        for ($i=1; $i<=23; $i++) {
            Student::firstOrCreate(['email'=>"demo.student$i@example.com"],[
                'name'=>"Demo Student $i", 'phone'=>sprintf('555%04d',$i),
            ]);
        }
        foreach ([
            ['Laravel Essentials',4,1200,'Easy'],
            ['Advanced Laravel',8,2500,'Hard'],
            ['Database Design',5,1800,'Medium'],
        ] as [$name,$duration,$fee,$difficulty]) {
            $admin->courses()->firstOrCreate(['name'=>$name],compact('duration','fee','difficulty')+['is_active'=>true]);
        }
    }
}
