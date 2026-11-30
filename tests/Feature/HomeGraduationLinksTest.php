<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomeGraduationLinksTest extends TestCase
{
    public function test_guest_is_sent_to_login_with_the_requested_section_preserved()
    {
        foreach (['appointment', 'referral'] as $section) {
            $destination = route('azmedia.graduation.index', ['section' => $section]);
            $this->get($destination)->assertRedirect(route('azmedia.intern.login', ['redirect' => $destination]));
        }
    }
}
