<?php
namespace Tests\Feature;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebCrudTest extends TestCase
{
    use RefreshDatabase;
    public function test_student_crud_validation_and_missing_record(): void
    {
        $this->get('/students')->assertOk()->assertSee('No students found');
        $this->get('/students/create')->assertOk();
        $this->post('/students',[])->assertSessionHasErrors(['name','email','phone']);
        $data=['name'=>'Asha','email'=>'asha@example.com','phone'=>'123'];
        $this->post('/students',$data)->assertRedirect('/students');
        $student=Student::firstOrFail();
        $this->post('/students',$data)->assertSessionHasErrors('email');
        $this->get('/students/'.$student->id)->assertOk()->assertSee('Asha');
        $this->get('/students/'.$student->id.'/edit')->assertOk();
        $this->put('/students/'.$student->id,array_replace($data,['name'=>'Asha P']))->assertRedirect();
        $this->assertDatabaseHas('students',['name'=>'Asha P']);
        $this->delete('/students/'.$student->id)->assertRedirect('/students');
        $this->get('/students/'.$student->id)->assertNotFound();
    }
    public function test_course_crud_and_validation(): void
    {
        $this->get('/courses')->assertOk()->assertSee('No courses found');
        $this->get('/courses/create')->assertOk();
        $this->post('/courses',[])->assertSessionHasErrors(['name','duration','fee','difficulty']);
        $data=['name'=>'Laravel','duration'=>5,'fee'=>2000,'difficulty'=>'Easy','is_active'=>1];
        $this->post('/courses',$data)->assertRedirect('/courses');
        $course=Course::firstOrFail();
        $this->get('/courses/'.$course->id)->assertOk()->assertSee('Laravel');
        $this->get('/courses/'.$course->id.'/edit')->assertOk();
        $this->put('/courses/'.$course->id,array_replace($data,['name'=>'Laravel 2']))->assertRedirect();
        $this->assertDatabaseHas('courses',['name'=>'Laravel 2']);
        $this->delete('/courses/'.$course->id)->assertRedirect('/courses');
        $this->get('/courses/'.$course->id)->assertNotFound();
    }
}
