<?php

test('the home page redirects to sign-in', function () {
    $response = $this->get('/');

    $response->assertRedirectToRoute('login');
});
