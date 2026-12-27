<?php
namespace Tests\Feature;
use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class SearchWorkshopTest extends TestCase
{
    use RefreshDatabase;
    public function test_course_search_is_scoped_to_owner_or_admin(): void
    {
        $a=User::factory()->create();$b=User::factory()->create();$admin=User::factory()->create(['role'=>'admin']);
        foreach ([$a,$b] as $owner) $owner->courses()->create(['name'=>'Laravel '.$owner->id,'duration'=>3,'fee'=>100,'difficulty'=>'Easy']);
        $this->actingAs($a)->getJson('/courses/search?search=Laravel')->assertOk()->assertJsonCount(1)->assertJsonPath('0.user_id',$a->id);
        $this->getJson('/courses/search?search=Nonexistent')->assertOk()->assertExactJson([]);
        $this->actingAs($admin)->getJson('/courses/search?search=Laravel')->assertOk()->assertJsonCount(2);
    }
    public function test_student_pagination_and_search(): void
    {
        $this->actingAs(User::factory()->create());
        for($i=1;$i<=23;$i++) Student::create(['name'=>'Student '.$i,'email'=>"student$i@example.com",'phone'=>'123']);
        $this->get('/students')->assertOk()->assertDontSee('student23@example.com');
        $this->getJson('/students/data')->assertOk()->assertJsonCount(10,'students')->assertJsonPath('last_page',3);
        $this->getJson('/students/data?page=2')->assertOk()->assertJsonPath('current_page',2)->assertJsonCount(10,'students');
        $this->getJson('/students/data?page=3')->assertOk()->assertJsonCount(3,'students');
        $this->getJson('/students/data?search=student23%40example.com')->assertOk()->assertJsonCount(1,'students')->assertJsonPath('current_page',1);
        $this->getJson('/students/data?search=notfound')->assertOk()->assertJsonCount(0,'students')->assertJsonPath('last_page',1);
        $this->getJson('/students/data?page=0')->assertUnprocessable();
    }
}
