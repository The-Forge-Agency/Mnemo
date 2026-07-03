@props(['compact' => false])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <span class="flex {{ $compact ? 'size-[30px] rounded-lg' : 'size-[34px] rounded-[9px]' }} items-center justify-center bg-ink">
        <x-logo-mark class="{{ $compact ? 'size-[19px]' : 'size-[22px]' }}" />
    </span>
    <span class="font-display {{ $compact ? 'text-lg' : 'text-[21px]' }} font-semibold tracking-tight text-ink">Mne<span class="text-accent">mo</span></span>
</span>
