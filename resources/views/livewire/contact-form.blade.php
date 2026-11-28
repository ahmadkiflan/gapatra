<div>
    @if ($sent)
        <div class="rounded-2xl border border-line bg-paper p-8 text-center" role="status">
            <p class="text-2xl font-bold text-fg">Pesan terkirim</p>
            <p class="mt-2 text-sm text-mute">Terima kasih. Pengurus akan menanggapi secepatnya.</p>
        </div>
    @else
        <form wire:submit="submit" class="space-y-5" novalidate>
            <div class="hidden" aria-hidden="true">
                <label>Website <input type="text" wire:model="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="label" for="c_name">Nama *</label>
                    <input id="c_name" class="input" type="text" wire:model="name" autocomplete="name">
                    @error('name')<p class="err">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label" for="c_email">Email *</label>
                    <input id="c_email" class="input" type="email" wire:model="email" autocomplete="email">
                    @error('email')<p class="err">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label class="label" for="c_subject">Subjek *</label>
                <input id="c_subject" class="input" type="text" wire:model="subject">
                @error('subject')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="c_message">Pesan *</label>
                <textarea id="c_message" rows="5" class="input" wire:model="message"></textarea>
                @error('message')<p class="err">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-primary w-full" wire:loading.attr="disabled">
                <span wire:loading.remove>Kirim Pesan</span><span wire:loading>Mengirim…</span>
            </button>
        </form>
    @endif
</div>
