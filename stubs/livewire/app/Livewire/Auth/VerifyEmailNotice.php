<?php

namespace App\Livewire\Auth;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.guest')]
#[Title('Verify email')]
class VerifyEmailNotice extends Component
{
    public function resend(): void
    {
        if (auth()->user()->hasVerifiedEmail()) {
            $this->redirectRoute('dashboard');

            return;
        }

        auth()->user()->sendEmailVerificationNotification();

        session()->flash('status', 'verification-link-sent');
    }

    public function render()
    {
        return view('livewire.auth.verify-email');
    }
}
