{{--
    Voile et script de la traversée d'un portail (à inclure après la section de la salle).
    Usage : @include('salles.partials.traversee')
--}}
{{-- Voile de la traversée du portail --}}
<div class="aether-transition" aria-hidden="true"></div>

<script>
    (() => {
        document.querySelectorAll('[data-portail]').forEach((portail) => {
            portail.addEventListener('click', (e) => {
                if (e.ctrlKey || e.metaKey || e.shiftKey
                    || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                e.preventDefault();
                portail.classList.add('aether-portail--traverse');   // seul ce portail est aspiré
                document.body.classList.add('aether-traversee');
                setTimeout(() => { window.location.href = portail.href; }, 1300);
            });
        });

        window.addEventListener('pageshow', () => document.body.classList.remove('aether-traversee'));
    })();
</script>
