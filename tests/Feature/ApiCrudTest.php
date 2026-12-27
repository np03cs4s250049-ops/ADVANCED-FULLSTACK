<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class ApiCrudTest extends TestCase
{
    use RefreshDatabase;
    public function test_student_and_course_api_crud(): void
    {
        $examples = [
            'students' => ['name'=>'Asha','email'=>'asha@example.com','phone'=>'12345','date_of_birth'=>'2000-01-01'],
            'courses' => ['name'=>'Laravel','duration'=>4,'fee'=>2000,'difficulty'=>'Easy','is_active'=>true],
        ];
        foreach ($examples as $resource=>$data) {
            $base="/api/$resource";
            $this->getJson($base)->assertOk()->assertJsonCount(0,'data');
            $this->postJson($base,[])->assertUnprocessable()->assertJsonValidationErrors('name');
            $id=$this->postJson($base,$data)->assertCreated()->json('data.id');
            $this->getJson($base)->assertOk()->assertJsonCount(1,'data');
            $this->getJson("$base/$id")->assertOk()->assertJsonPath('data.name',$data['name']);
            $this->putJson("$base/$id",array_replace($data,['name'=>'Updated']))->assertOk()->assertJsonPath('data.name','Updated');
            $this->deleteJson("$base/$id")->assertNoContent();
            $this->getJson("$base/$id")->assertNotFound();
        }
    }
}
