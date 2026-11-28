<?php

namespace App\Livewire;

use App\Models\MemberRegistration;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class MemberRegistrationForm extends Component
{
    public string $full_name = '';

    public string $email = '';

    public string $phone = '';

    public string $province = '';

    public string $regency = '';

    public string $district = '';

    public string $village = '';

    public string $occupation = '';

    public string $farm_type = '';

    public string $motivation = '';

    public bool $consent = false;

    /** Honeypot: harus tetap kosong. */
    public string $website = '';

    public bool $sent = false;

    protected function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'province' => ['required', 'string', 'max:80'],
            'regency' => ['required', 'string', 'max:80'],
            'district' => ['nullable', 'string', 'max:80'],
            'village' => ['nullable', 'string', 'max:80'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'farm_type' => ['nullable', 'string', 'max:100'],
            'motivation' => ['nullable', 'string', 'max:1000'],
            'consent' => ['accepted'],
        ];
    }

    protected function messages(): array
    {
        return ['consent.accepted' => 'Anda harus menyetujui penggunaan data untuk keperluan keanggotaan.'];
    }

    public function submit(): void
    {
        if ($this->website !== '') {
            $this->sent = true; // bot: pura-pura sukses, jangan simpan

            return;
        }

        $key = 'daftar:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('full_name', 'Terlalu banyak percobaan. Coba lagi beberapa menit lagi.');

            return;
        }

        $data = $this->validate();
        unset($data['consent']);

        MemberRegistration::create($data + ['status' => 'pending', 'consent_at' => now()]);
        RateLimiter::hit($key, 900);

        $this->reset();
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.member-registration-form');
    }
}
