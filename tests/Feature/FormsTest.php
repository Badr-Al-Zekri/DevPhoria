<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormsTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_form_posts_and_saves(): void
    {
        $this->get('/contact')->assertOk()->assertSee('name="message"', false)->assertSee('name="_token"', false);
        $this->post('/contact', ['name' => 'A', 'email' => 'a@test.invalid', 'message' => 'Hi'])->assertSessionHas('success');
        $this->assertDatabaseCount('contacts', 1);
    }

    public function test_contact_is_rate_limited(): void
    {
        $data = ['name' => 'A', 'email' => 'a@test.invalid', 'message' => 'Hi'];
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', $data);
        }
        $this->post('/contact', $data)->assertStatus(429);
    }

    public function test_payment_pages_are_gone_and_services_lead_to_contact(): void
    {
        $this->get('/payment')->assertNotFound();
        $this->post('/payment/process')->assertNotFound();
        $this->get('/services')->assertOk()->assertSee('/contact?subject=Web+Design', false)->assertDontSee('/payment', false);
        $this->get('/contact?subject=Web+Design')->assertOk()->assertSee('value="Web Design"', false);
        $this->get('/contact?subject[]=a')->assertOk();
    }

    public function test_search_handles_empty_and_array_queries(): void
    {
        $this->get('/search')->assertOk()->assertDontSee('was found');
        $this->get('/search?query=')->assertOk()->assertDontSee('was found');
        $this->get('/search?query[]=a')->assertOk()->assertDontSee('was found');
        $this->get('/search?query=extends')->assertOk()->assertDontSee('was found');
    }
}
