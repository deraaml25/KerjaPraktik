@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-lg border-border focus:border-primary focus:ring focus:ring-primary/20 transition-all text-sm text-ink shadow-sm']) }}>
