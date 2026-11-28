<div>
    @if ($sent)
        <div class="rounded-2xl border border-line bg-paper p-8 text-center" role="status">
            <p class="text-2xl font-bold text-fg">Terima kasih!</p>
            <p class="mt-2 text-sm text-mute">Pendaftaran Anda telah kami terima dan akan diproses oleh pengurus. Kami akan menghubungi Anda melalui email atau telepon.</p>
        </div>
    @else
        <form wire:submit="submit" class="grid gap-5 sm:grid-cols-2" novalidate>
            {{-- Honeypot --}}
            <div class="hidden" aria-hidden="true">
                <label>Website <input type="text" wire:model="website" tabindex="-1" autocomplete="off"></label>
            </div>

            <div class="sm:col-span-2">
                <label class="label" for="full_name">Nama lengkap *</label>
                <input id="full_name" class="input" type="text" wire:model="full_name" autocomplete="name">
                @error('full_name')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="email">Email *</label>
                <input id="email" class="input" type="email" wire:model="email" autocomplete="email">
                @error('email')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="phone">No. telepon / WhatsApp *</label>
                <input id="phone" class="input" type="tel" wire:model="phone" autocomplete="tel">
                @error('phone')<p class="err">Nomor tidak valid.</p>@enderror
            </div>
            <div>
                <label class="label" for="province">Provinsi *</label>
                <input id="province" class="input" type="text" wire:model="province">
                @error('province')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="regency">Kabupaten/Kota *</label>
                <input id="regency" class="input" type="text" wire:model="regency">
                @error('regency')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="district">Kecamatan</label>
                <input id="district" class="input" type="text" wire:model="district">
            </div>
            <div>
                <label class="label" for="village">Desa/Kelurahan</label>
                <input id="village" class="input" type="text" wire:model="village">
            </div>
            <div>
                <label class="label" for="occupation">Pekerjaan</label>
                <input id="occupation" class="input" type="text" wire:model="occupation" placeholder="mis. Petani, Peternak, Pelaku UMKM">
            </div>
            <div>
                <label class="label" for="farm_type">Bidang usaha tani</label>
                <input id="farm_type" class="input" type="text" wire:model="farm_type" placeholder="mis. Padi, Hortikultura, Perikanan">
            </div>
            <div class="sm:col-span-2">
                <label class="label" for="motivation">Alasan bergabung</label>
                <textarea id="motivation" rows="3" class="input" wire:model="motivation"></textarea>
                @error('motivation')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="flex items-start gap-3 text-sm">
                    <input type="checkbox" wire:model="consent" class="mt-1 h-4 w-4 rounded border-line text-leaf focus:ring-leaf accent-[#1D4C3C]">
                    <span>Saya menyetujui AD/ART GAPATRA dan penggunaan data saya untuk keperluan administrasi keanggotaan.</span>
                </label>
                @error('consent')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled">
                    <span wire:loading.remove>Kirim Pendaftaran</span><span wire:loading>Mengirim…</span>
                </button>
            </div>
        </form>
    @endif
</div>
