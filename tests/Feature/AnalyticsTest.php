<?php

beforeEach(function () {
    $this->withoutVite();
    config(['services.google_analytics.measurement_id' => 'G-TEST123']);
});

test('the analytics tag loads in production once a measurement id is set', function () {
    $this->app['env'] = 'production';

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('https://www.googletagmanager.com/gtag/js?id=G-TEST123', false)
        ->assertSee("gtag('config', 'G-TEST123')", false);
});

test('the analytics tag stays off outside production and without a measurement id', function () {
    $this->get(route('home'))->assertOk()->assertDontSee('googletagmanager.com', false);

    $this->app['env'] = 'production';
    config(['services.google_analytics.measurement_id' => null]);

    $this->get(route('home'))->assertOk()->assertDontSee('googletagmanager.com', false);
});

test('a sent enquiry is reported to analytics as a lead with its service', function () {
    $this->post(route('contact.store'), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'service' => 'CMS Website Development',
        'message' => 'We need a catalogue website our team can update.',
    ])->assertRedirect();

    $this->app['env'] = 'production';

    $this->get(route('contact'))
        ->assertOk()
        ->assertSee("gtag('event', 'generate_lead', { form_name: 'contact', service: 'CMS Website Development' })", false);

    $this->get(route('contact'))->assertOk()->assertDontSee('generate_lead', false);
});
