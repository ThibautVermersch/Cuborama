{{-- Usage : <x-form.submit>Enregistrer</x-form.submit> --}}
<button type="submit" {{ $attributes->merge(['class' => 'btn']) }}>
    {{ $slot->isEmpty() ? 'Valider' : $slot }}
</button>
