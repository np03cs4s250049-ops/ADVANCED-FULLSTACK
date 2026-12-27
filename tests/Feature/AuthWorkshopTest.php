<?php
namespace Tests\Feature;
use App\Models\User;
use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthWorkshopTest extends TestCase
{
    use RefreshDatabase;
    public function test_registration_login_logout_and_password_security(): void
    {
        $this->get('/courses')->assertRedirect('/login');
        $this->get('/students/create')->assertRedirect('/login');
        $this->post('/register',[])->assertSessionHasErrors(['name','email','password']);
        $this->post('/register',['name'=>'A','email'=>'invalid','password'=>'password','password_confirmation'=>'wrong'])->assertSessionHasErrors(['email','password']);
        $this->post('/register',['name'=>'Asha','email'=>'asha@example.com','password'=>'TestPass123','password_confirmation'=>'TestPass123','role'=>'admin'])->assertRedirect('/courses');
        $user=User::whereEmail('asha@example.com')->firstOrFail();
        $this->assertSame('user',$user->role);
        $this->assertTrue(Hash::check('TestPass123',$user->password));
        $this->assertNotSame('TestPass123',$user->password);
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/students')->assertRedirect('/login');
        $this->post('/register',['name'=>'Asha','email'=>'asha@example.com','password'=>'TestPass123','password_confirmation'=>'TestPass123'])->assertSessionHasErrors('email');
        $this->post('/login',['email'=>'asha@example.com','password'=>'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $sessionId=session()->getId();
        $this->post('/login',['email'=>'asha@example.com','password'=>'TestPass123'])->assertRedirect();
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($sessionId,session()->getId());
    }
    public function test_ownership_and_admin_access(): void
    {
        $owner=User::factory()->create();
        $other=User::factory()->create();
        $admin=User::factory()->create(['role'=>'admin']);
        $data=['name'=>'Laravel','duration'=>5,'fee'=>500,'difficulty'=>'Easy','is_active'=>1];
        $this->actingAs($owner)->post('/courses',$data+['user_id'=>$other->id])->assertRedirect('/courses');
        $course=Course::firstOrFail();
        $this->assertEquals($owner->id,$course->user_id);
        $this->actingAs($other)->get('/courses')->assertDontSee('Laravel');
        foreach (['','/edit'] as $suffix) {
            $this->get('/courses/'.$course->id.$suffix)->assertForbidden();
        }
        $this->put('/courses/'.$course->id,$data)->assertForbidden();
        $this->delete('/courses/'.$course->id)->assertForbidden();
        $this->actingAs($owner)->get('/courses/'.$course->id.'/edit')->assertOk();
        $this->actingAs($admin)->get('/courses')->assertSee('Laravel');
        $this->get('/courses/'.$course->id)->assertOk();
        $this->put('/courses/'.$course->id,$data)->assertRedirect();
        $this->delete('/courses/'.$course->id)->assertRedirect('/courses');
        $this->assertDatabaseMissing('courses',['id'=>$course->id]);
        $this->actingAs($owner)->post('/students',['name'=>'Mina','email'=>'mina@example.com','phone'=>'123456'])->assertRedirect('/students');
        $this->actingAs($other)->get('/students')->assertOk();
    }
}
